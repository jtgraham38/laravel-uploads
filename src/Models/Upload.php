<?php

declare(strict_types=1);

namespace jtgraham38\laravel\uploads\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $filename
 * @property string $mime_type
 * @property string $disk
 * @property string $location
 * @property int $size
 * @property string $hash
 * @property string|null $alt_text
 */
class Upload extends Model
{
    protected $fillable = ['filename', 'mime_type', 'location', 'size', 'hash', 'alt_text', 'disk'];
}
