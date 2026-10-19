<?php

namespace App\Comic\Access;

use Database\Factories\ComicApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'church_name',
    'message',
    'status',
])]
class ComicApplication extends Model
{
    /** @use HasFactory<ComicApplicationFactory> */
    use HasFactory;

    protected static function newFactory(): ComicApplicationFactory
    {
        return ComicApplicationFactory::new();
    }

    protected $attributes = [
        'status' => 'pending',
    ];
}
