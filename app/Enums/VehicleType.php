<?php

namespace App\Enums;

enum VehicleType: string
{
    case BAU_TRUCK = 'bau_truck';
    case BAU_TOCO = 'bau_toco';
    case CARRETA = 'carreta';
    case CONTAINER_20 = 'container_20';
    case CONTAINER_40 = 'container_40';
    case VAN = 'van';
    case OUTRO = 'outro';
}
