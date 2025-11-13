<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'description',
        'image'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    protected $appends = ['image_url'];

    protected function imageUrl(): Attribute {
        return Attribute::make(
            get: fn () => $this->image
                            ? Storage::url($this->image)
                            : null
        );
    }

    protected $hidden = [
        'image',
    ];
}
