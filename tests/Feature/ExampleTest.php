<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use jtgraham38\laravel\uploads\Models\Upload;
use jtgraham38\laravel\uploads\Services\UploadService;

/**
 * Build a request shaped like a host-app controller would send to the service.
 *
 * @param  array<string, mixed>  $overrides
 */
function makeUploadRequest(array $overrides = [], ?UploadedFile $file = null): Request
{
    $file ??= UploadedFile::fake()->create('report.pdf', 120, 'application/pdf');

    // Include the metadata columns the uploads table stores.
    $payload = array_merge([
        'filename' => 'report.pdf',
        'mime_type' => 'application/pdf',
        'location' => 'docs/report.pdf',
        'size' => 120 * 1024,
        'hash' => 'abc123',
        'alt_text' => 'Quarterly report',
    ], $overrides);

    return Request::create('/uploads', 'POST', $payload, [], ['file' => $file]);
}

it('merges the package config', function () {
    expect(config('uploads.model'))->toBe(Upload::class)
        ->and(config('uploads.service'))->toBe(UploadService::class)
        ->and(config('uploads.disk'))->toBe('public')
        ->and(config('uploads.validator.rules.file'))->toBe('required|file|max:5120');
});

it('lets the host app override package config', function () {
    // Host apps override merged package values through the uploads config key.
    config(['uploads.disk' => 'local']);

    expect(config('uploads.disk'))->toBe('local');
});

it('publishes config and migrations', function () {
    // Publish the combined package tag, which includes config and migrations.
    $this->artisan('vendor:publish', ['--tag' => 'laravel-uploads', '--force' => true])
        ->assertSuccessful();

    expect(config_path('uploads.php'))->toBeFile();

    // publishesMigrations keeps the original filename unless date updating is enabled.
    $publishedMigrations = glob(database_path('migrations/*_create_uploads_table.php'));

    expect($publishedMigrations)->not->toBeEmpty();

    // Remove published files so later tests keep using the package copies.
    unlink(config_path('uploads.php'));

    foreach ($publishedMigrations ?: [] as $migration) {
        unlink($migration);
    }
});

it('publishes config and migrations with individual tags', function () {
    // Publish each resource with the tag documented in the README.
    $this->artisan('vendor:publish', ['--tag' => 'laravel-uploads-config', '--force' => true])
        ->assertSuccessful();
    $this->artisan('vendor:publish', ['--tag' => 'laravel-uploads-migrations', '--force' => true])
        ->assertSuccessful();

    expect(config_path('uploads.php'))->toBeFile();

    $publishedMigrations = glob(database_path('migrations/*_create_uploads_table.php'));

    expect($publishedMigrations)->not->toBeEmpty();

    unlink(config_path('uploads.php'));

    foreach ($publishedMigrations ?: [] as $migration) {
        unlink($migration);
    }
});

it('accepts the default validator rules for a valid upload request', function () {
    $request = makeUploadRequest();

    // Host controllers can pass the package rules straight into the validator.
    $validator = Validator::make($request->all(), config('uploads.validator.rules'));

    expect($validator->passes())->toBeTrue();
});

it('rejects an upload request that fails the default validator rules', function () {
    $request = makeUploadRequest(['filename' => '']);

    $validator = Validator::make($request->all(), config('uploads.validator.rules'));

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('filename'))->toBeTrue();
});

it('rejects a file larger than the default max size', function () {
    // Laravel file max is measured in kilobytes, so 5121 KB is over the 5 MB default.
    $file = UploadedFile::fake()->create('huge.pdf', 5121, 'application/pdf');
    $request = makeUploadRequest(['size' => 5121 * 1024], $file);

    $validator = Validator::make($request->all(), config('uploads.validator.rules'));

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('file'))->toBeTrue();
});

it('stores a file on the configured disk and creates an upload row', function () {
    Storage::fake('public');

    $upload = app(UploadService::class)->upload(makeUploadRequest());

    expect($upload)->toBeInstanceOf(Upload::class)
        ->and($upload->filename)->toBe('report.pdf')
        ->and($upload->disk)->toBe('public')
        ->and($upload->location)->toBe('docs/report.pdf');

    $this->assertDatabaseHas('uploads', [
        'id' => $upload->id,
        'filename' => 'report.pdf',
        'disk' => 'public',
        'location' => 'docs/report.pdf',
    ]);

    Storage::disk('public')->assertExists('docs/report.pdf');
});

it('stores a file on a disk passed to the service', function () {
    Storage::fake('local');

    $upload = app(UploadService::class)->upload(makeUploadRequest(), 'local');

    expect($upload->disk)->toBe('local');

    Storage::disk('local')->assertExists('docs/report.pdf');
    Storage::disk('public')->assertMissing('docs/report.pdf');
});

it('deletes the database row and the stored file', function () {
    Storage::fake('public');

    $service = app(UploadService::class);
    $upload = $service->upload(makeUploadRequest());

    expect($service->delete($upload))->toBeTrue();

    $this->assertDatabaseMissing('uploads', ['id' => $upload->id]);
    Storage::disk('public')->assertMissing('docs/report.pdf');
});

it('lets a host app service inherit from the package service', function () {
    Storage::fake('public');

    // Host apps can extend the package service and override behavior as needed.
    $service = new class extends UploadService
    {
        public function upload(Request $request, ?string $disk = null): Upload
        {
            $request->merge(['alt_text' => 'Inherited upload']);

            return parent::upload($request, $disk);
        }
    };

    $upload = $service->upload(makeUploadRequest());

    expect($upload->alt_text)->toBe('Inherited upload');
});
