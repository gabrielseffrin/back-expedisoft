<?php

namespace App\Enums;

enum BoxRotation: string
{
    case LWH = 'LWH';
    case LHW = 'LHW';
    case WLH = 'WLH';
    case WHL = 'WHL';
    case HLW = 'HLW';
    case HWL = 'HWL';
}
