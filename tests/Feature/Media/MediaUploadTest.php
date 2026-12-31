<?php

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Models\AuditLog;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Identity\Enums\Role;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => Storage::fake('public'));

function mediaUser(Role $role): User
{
    return User::factory()->create()->assignRole($role->value);
}

/** A real PNG of the given size, with a fake EXIF-like text chunk to prove it is stripped. */
function pngUpload(int $width = 40, int $height = 30, string $name = 'photo.png'): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    imagefill($image, 0, 0, imagecolorallocate($image, 58, 79, 191));
    ob_start();
    imagepng($image);
    $png = (string) ob_get_clean();
    // Insert a tEXt chunk after IHDR (8-byte signature + 25-byte IHDR chunk).
    $text = "Comment\0GPS 21.0285,105.8542";
    $chunk = pack('N', strlen($text)).'tEXt'.$text.pack('N', crc32('tEXt'.$text));
    $png = substr($png, 0, 33).$chunk.substr($png, 33);

    return UploadedFile::fake()->createWithContent($name, $png);
}

/** A minimal MPEG-1 Layer III frame stream that finfo recognises as audio/mpeg. */
function mp3Upload(string $name = 'yomi.mp3'): UploadedFile
{
    $frame = "\xFF\xFB\x90\x64".str_repeat("\x00", 413);

    return UploadedFile::fake()->createWithContent($name, 'ID3'."\x04\x00\x00\x00\x00\x00\x00".str_repeat($frame, 20));
}

it('re-encodes images to WebP, drops metadata, and logs the upload', function () {
    $editor = mediaUser(Role::Editor);

    $this->actingAs($editor)
        ->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'Quả táo', 'source' => 'Tự vẽ'])
        ->assertCreated()
        ->assertJsonPath('data.kind', 'image')
        ->assertJsonPath('data.mime_type', 'image/webp')
        ->assertJsonPath('data.width', 40);

    $asset = MediaAsset::sole();
    expect($asset->path)->toEndWith('.webp')
        ->and($asset->uploaded_by)->toBe($editor->id)
        ->and($asset->source)->toBe('Tự vẽ');

    $stored = Storage::disk('public')->get($asset->path);
    expect(substr($stored, 0, 4))->toBe('RIFF')
        ->and($stored)->not->toContain('GPS')
        ->and(hash('sha256', $stored))->toBe($asset->checksum_sha256);

    expect(AuditLog::query()->where('action', 'media.uploaded')->count())->toBe(1);
});

it('scales large images down to the maximum side', function () {
    $this->actingAs(mediaUser(Role::Editor))
        ->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(3200, 800), 'alt_vi' => 'Ảnh rộng'])
        ->assertCreated()
        ->assertJsonPath('data.width', 1600)
        ->assertJsonPath('data.height', 400);
});

it('stores the same file once', function () {
    $editor = mediaUser(Role::Editor);
    $file = pngUpload();

    $this->actingAs($editor)->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => $file, 'alt_vi' => 'A'])->assertCreated();
    $this->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'B'])->assertOk();

    expect(MediaAsset::count())->toBe(1)
        ->and(Storage::disk('public')->allFiles())->toHaveCount(1);
});

it('accepts real MP3 audio and names it by content', function () {
    $this->actingAs(mediaUser(Role::Editor))
        ->postJson(route('admin.media.store'), ['kind' => 'audio', 'file' => mp3Upload()])
        ->assertCreated()
        ->assertJsonPath('data.mime_type', 'audio/mpeg');

    expect(MediaAsset::sole()->path)->toMatch('#^media/audio/[0-9a-f]{2}/[0-9a-f]{64}\.mp3$#');
});

it('rejects files that only pretend to be images or audio', function (string $kind, UploadedFile $file) {
    $this->actingAs(mediaUser(Role::Editor))
        ->postJson(route('admin.media.store'), ['kind' => $kind, 'file' => $file, 'alt_vi' => 'x'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('file');

    expect(MediaAsset::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'php named .png' => fn () => ['image', UploadedFile::fake()->createWithContent('shell.png', '<?php system($_GET["c"]); ?>')],
    'svg with script' => fn () => ['image', UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')],
    'html named .mp3' => fn () => ['audio', UploadedFile::fake()->createWithContent('x.mp3', '<html><script>alert(1)</script></html>')],
    'image sent as audio' => fn () => ['audio', pngUpload(name: 'x.mp3')],
]);

it('requires a description for images', function () {
    $this->actingAs(mediaUser(Role::Editor))
        ->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload()])
        ->assertJsonValidationErrors('alt_vi');
});

it('keeps students and guests away from media', function () {
    $this->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'x'])->assertUnauthorized();

    $this->actingAs(mediaUser(Role::Student))
        ->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'x'])
        ->assertForbidden();
    $this->get(route('admin.media.index'))->assertForbidden();
    $this->getJson(route('admin.media.search', ['kind' => 'image']))->assertForbidden();
});

it('lists and searches the library', function () {
    $editor = mediaUser(Role::Editor);
    $this->actingAs($editor)->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'Quả táo']);
    $this->postJson(route('admin.media.store'), ['kind' => 'audio', 'file' => mp3Upload()]);

    $this->getJson(route('admin.media.search', ['kind' => 'image', 'q' => 'táo']))
        ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.alt_vi', 'Quả táo');
    $this->getJson(route('admin.media.search', ['kind' => 'image', 'q' => '100%']))->assertJsonCount(0, 'data');

    $this->get(route('admin.media.index', ['kind' => 'audio']))
        ->assertInertia(fn (Assert $page) => $page->component('admin/Media')->has('assets', 1));
});

it('only lets a word use media of the right kind', function () {
    $editor = mediaUser(Role::Editor);
    $this->actingAs($editor)->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'Táo']);
    $image = MediaAsset::sole();
    $word = Vocabulary::factory()->forLesson(Lesson::factory()->create())->create();
    $payload = ContentType::Vocabulary->snapshotter()->snapshot($word);

    $this->put(route('admin.content.update', ['vocabulary', $word->id]), [...$payload, 'audio_asset_id' => $image->id])
        ->assertSessionHasErrors('audio_asset_id');
    $this->put(route('admin.content.update', ['vocabulary', $word->id]), [...$payload, 'image_asset_id' => $image->id])
        ->assertSessionHasNoErrors();
});

it('shows a word\'s image and audio on its public page', function () {
    $editor = mediaUser(Role::Editor);
    $this->actingAs($editor)->postJson(route('admin.media.store'), ['kind' => 'image', 'file' => pngUpload(), 'alt_vi' => 'Táo']);
    $this->postJson(route('admin.media.store'), ['kind' => 'audio', 'file' => mp3Upload()]);
    $image = MediaAsset::query()->where('kind', 'image')->sole();
    $audio = MediaAsset::query()->where('kind', 'audio')->sole();
    $word = Vocabulary::factory()->forLesson(Lesson::factory()->create())->create(['image_asset_id' => $image->id, 'audio_asset_id' => $audio->id]);

    $this->get(route('vocabulary.show', $word->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('word.image.alt_vi', 'Táo')
            ->where('word.image.url', Storage::disk('public')->url($image->path))
            ->where('word.audio.url', Storage::disk('public')->url($audio->path)));
});
