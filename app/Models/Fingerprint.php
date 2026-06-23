<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fingerprint extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'hash',
        'position',
        'k_gram',
        'window_size',
        'gram',
    ];

    protected function casts(): array
    {
        return [
            'hash' => 'integer',
            'position' => 'integer',
            'k_gram' => 'integer',
            'window_size' => 'integer',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
