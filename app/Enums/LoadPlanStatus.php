<?php

namespace App\Enums;

enum LoadPlanStatus: string
{
    case PROCESSING = 'processing';
    case GENERATED = 'generated';
    case ADJUSTED = 'adjusted';
    case APPROVED = 'approved';
    case FAILED = 'failed';
    case SUPERSEDED = 'superseded';
}
