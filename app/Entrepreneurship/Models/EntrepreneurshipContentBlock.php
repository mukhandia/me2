<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['block_key', 'body'])]
class EntrepreneurshipContentBlock extends Model
{
    protected $table = 'entrepreneurship_content_blocks';
}
