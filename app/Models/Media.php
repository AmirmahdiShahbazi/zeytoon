<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['disk', 'folder', 'path', 'original_name', 'mime_type', 'size'];

    protected $casts = ['size' => 'integer'];
}