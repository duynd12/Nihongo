<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Media\Enums\MediaKind;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Media\Upload\MediaRejected;
use App\Domain\Media\Upload\MediaUploader;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadMediaRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class MediaController extends Controller
{
    public function index(Request $request): Response
    {
        $assets = $this->query($request)->with('uploader:id,name')->paginate(24)->withQueryString();

        return Inertia::render('admin/Media', [
            'assets' => collect($assets->items())->map(fn (MediaAsset $asset) => $this->row($asset))->all(),
            'meta' => ['current_page' => $assets->currentPage(), 'last_page' => $assets->lastPage(), 'total' => $assets->total()],
            'filters' => ['kind' => $request->string('kind')->toString(), 'q' => $request->string('q')->toString()],
            'limits' => ['image_kb' => UploadMediaRequest::MAX_IMAGE_KB, 'audio_kb' => UploadMediaRequest::MAX_AUDIO_KB],
        ]);
    }

    /** JSON list for the picker inside the content editors. */
    public function search(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->query($request)->limit(24)->get()->map(fn (MediaAsset $asset) => $this->row($asset))->all(),
        ]);
    }

    public function store(UploadMediaRequest $request, MediaUploader $uploader): JsonResponse|RedirectResponse
    {
        $kind = $request->kind();
        assert($kind !== null);

        try {
            $asset = $uploader->store($request->file('file'), $kind, $request->meta(), $request->user());
        } catch (MediaRejected $e) {
            throw ValidationException::withMessages(['file' => $e->getMessage()]);
        }

        if ($request->wantsJson()) {
            return response()->json(['data' => $this->row($asset)], $asset->wasRecentlyCreated ? 201 : 200);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $asset->wasRecentlyCreated ? 'Đã tải lên.' : 'Tệp này đã có trong thư viện.',
        ]);

        return back();
    }

    /** @return Builder<MediaAsset> */
    private function query(Request $request): Builder
    {
        $kind = MediaKind::tryFrom($request->string('kind')->toString());
        $search = $request->string('q')->trim()->limit(100, '')->toString();

        $id = $request->integer('id');

        return MediaAsset::query()
            ->when($id > 0, fn (Builder $q) => $q->whereKey($id))
            ->when($kind !== null, fn (Builder $q) => $q->where('kind', $kind))
            ->when($search !== '', fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('alt_vi', 'like', '%'.addcslashes($search, '%_\\').'%')
                ->orWhere('source', 'like', '%'.addcslashes($search, '%_\\').'%')))
            ->latest('id');
    }

    /** @return array<string, mixed> */
    private function row(MediaAsset $asset): array
    {
        return [
            ...$asset->toPublicArray(),
            'size_bytes' => $asset->size_bytes,
            'source' => $asset->source,
            'license' => $asset->license,
            'uploader' => $asset->relationLoaded('uploader') ? $asset->uploader?->name : null,
            'created_at' => $asset->created_at->toIso8601String(),
        ];
    }
}
