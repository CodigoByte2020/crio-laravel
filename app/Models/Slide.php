<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    const SECTION_OPTIONS = [
        'main_banner' => 'Banner principal',
        'secondary_banner' => 'Banner secundario',
    ];

    protected $fillable = [
        'original_image',
        'order',
        'link',
        'section',
    ];
}
