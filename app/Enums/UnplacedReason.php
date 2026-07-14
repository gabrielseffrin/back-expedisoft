<?php

namespace App\Enums;

enum UnplacedReason: string
{
    case NO_SPACE = 'no_space';
    case OVERWEIGHT = 'overweight';
    case TOO_LARGE = 'too_large';
    case CONSTRAINT = 'constraint';
}
