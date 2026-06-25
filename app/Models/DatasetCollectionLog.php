<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatasetCollectionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'external_id',
        'title',
        'authors',
        'year',
        'abstract',
        'pdf_url',
        'local_path',
        'status',
        'error_message',
    ];
}
