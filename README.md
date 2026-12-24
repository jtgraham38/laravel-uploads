<div align="center">
    <h1>Laravel Uploads</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/jtgraham38/laravel-uploads"><img src="https://img.shields.io/packagist/v/jtgraham38/laravel-uploads.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/jtgraham38/laravel-uploads"><img src="https://img.shields.io/packagist/php-v/jtgraham38/laravel-uploads.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/jtgraham38/laravel-uploads"><img src="https://badge.laravel.cloud/badge/jtgraham38/laravel-uploads?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/jtgraham38/laravel-uploads/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/jtgraham38/laravel-uploads/tests.yml?branch=main&label=Tests&style=flat-square"></a>
    <a href="https://packagist.org/packages/jtgraham38/laravel-uploads"><img src="https://img.shields.io/packagist/dt/jtgraham38/laravel-uploads.svg?style=flat-square" alt="Total Downloads"></a>
</p>

A customizable, reusable file upload handler for Laravel.

## Installation

You can install the package via Composer:

```bash
composer require jtgraham38/laravel-uploads
```

You may publish all of the package's resources at once:

```bash
php artisan vendor:publish --tag="laravel-uploads"
```

Or, you may publish each resource individually:

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="laravel-uploads-config"
```

### Publishing and Running the Migrations

```bash
php artisan vendor:publish --tag="laravel-uploads-migrations"
php artisan migrate
```

## Usage

Publish and run the migration, then store files through `UploadService`. The package does not register HTTP routes; call the service from your own controllers.

```bash
php artisan vendor:publish --tag="laravel-uploads-migrations"
php artisan migrate
```

Publish the config when you want to change the default disk or validation rules:

```bash
php artisan vendor:publish --tag="laravel-uploads-config"
```

`uploads.disk` is the filesystem disk name from `config/filesystems.php`. The default is `FILESYSTEM_DISK`, or `public` when that env value is unset. `UPLOADS_MAX_FILE_SIZE` is the default max file size in kilobytes (`5120` = 5 MB).

Validate the request with the package rules, then upload:

```php
use Illuminate\Http\Request;
use jtgraham38\laravel\uploads\Services\UploadService;

public function store(Request $request, UploadService $uploads)
{
    $request->validate(config('uploads.validator.rules'));

    $upload = $uploads->upload($request);

    return response()->json($upload, 201);
}
```

The request must include `file`, `filename`, `mime_type`, `location`, `size`, and `hash`. `alt_text` is optional. Pass a disk name to override the config default for that upload:

```php
$upload = $uploads->upload($request, 's3');
```

Delete the row and the stored file with the same model instance:

```php
$uploads->delete($upload);
```

To change service behavior, extend `UploadService` in the app and override the methods you need:

```php
namespace App\Services;

use Illuminate\Http\Request;
use jtgraham38\laravel\uploads\Models\Upload;
use jtgraham38\laravel\uploads\Services\UploadService as PackageUploadService;

class UploadService extends PackageUploadService
{
    public function upload(Request $request, ?string $disk = null): Upload
    {
        return parent::upload($request, $disk);
    }
}
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Laravel Uploads! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Jacob Graham](https://github.com/jtgraham38)
- [All Contributors](../../contributors)

## License

Laravel Uploads is open-sourced software licensed under the [MIT license](LICENSE.md).
