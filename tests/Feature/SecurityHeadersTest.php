<?php

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;

it('sends baseline security headers on web responses', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeaderMissing('Strict-Transport-Security');
});

it('adds HSTS only over HTTPS', function () {
    $this->get('https://localhost/')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});

it('allows only nonced scripts, with a new nonce for every response', function () {
    $scriptSrc = function (): string {
        $response = $this->get('/');
        preg_match('/script-src ([^;]+)/', (string) $response->headers->get('Content-Security-Policy'), $match);
        preg_match("/'nonce-([^']+)'/", $match[1], $nonce);
        $response->assertSee('<script nonce="'.$nonce[1].'">', false);
        expect($match[1])->not->toContain('unsafe-inline')->not->toContain('unsafe-eval');

        // Every executable inline script carries the nonce; data blocks (JSON) do not run.
        preg_match_all('/<script(?![^>]*(?:type="application\/|nonce=))[^>]*>/', $response->getContent(), $bare);
        expect($bare[0])->toBe([]);

        return $nonce[1];
    };

    expect($scriptSrc())->not->toBe($scriptSrc());
});

it('never allows the Vite dev server in production', function () {
    Vite::shouldReceive('isRunningHot')->andReturnTrue();
    Vite::makePartial();
    app()->detectEnvironment(fn () => 'production');

    expect($this->get('/robots.txt')->headers->get('Content-Security-Policy'))->not->toContain(':5173');
});

it('shows Vietnamese error pages without leaking details', function (int $status, string $title) {
    config(['app.debug' => false]);
    Route::get('/_test/error', fn () => abort($status, 'secret detail'));

    $this->get('/_test/error')
        ->assertStatus($status)
        ->assertSee($title)
        ->assertDontSee('secret detail')
        ->assertHeader('Content-Security-Policy');
})->with([
    [403, 'Bạn không có quyền xem trang này'],
    [404, 'Không tìm thấy trang'],
    [418, 'Không mở được trang này'],
    [429, 'Bạn thao tác hơi nhanh'],
    [500, 'Hệ thống gặp sự cố'],
    [502, 'Hệ thống gặp sự cố'],
    [503, 'Đang bảo trì'],
]);

it('sends an expired Inertia form back instead of showing an error page', function () {
    Route::post('/_test/expired', fn () => throw new TokenMismatchException)->middleware('web');

    $this->from('/login')->post('/_test/expired', [], ['X-Inertia' => 'true'])->assertRedirect('/login');
    $this->post('/_test/expired')->assertStatus(419)->assertSee('Phiên làm việc đã hết hạn');
});

it('reports unhealthy when Redis is down', function () {
    $this->get('/up')->assertOk();

    Redis::shouldReceive('connection')->andThrow(new RuntimeException('down'));
    $this->get('/up')->assertServerError();
});
