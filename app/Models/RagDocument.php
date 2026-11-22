<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RagDocument extends Model
{
    protected $fillable = [
        'source_key',
        'title',
        'source_type',
        'content_hash',
    ];

    public function chunks(): HasMany
    {
        return $this->hasMany(RagChunk::class);
    }
}
