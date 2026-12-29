<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeChunk extends Model
{
    protected $fillable = [
        'source_type',
        'source_id',
        'title',
        'content',
        'embedding',
    ];

    protected $casts = [
        'source_id' => 'integer',
        'embedding' => 'array',
    ];
}
