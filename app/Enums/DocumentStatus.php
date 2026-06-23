<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Uploaded = 'uploaded';
    case PendingAnalysis = 'pending_analysis';
    case Analyzed = 'analyzed';
    case Failed = 'failed';
}
