<?php

declare(strict_types=1);

namespace App\Enums;

enum CategoryRemoval
{
    case Deleted;
    case Archived;
    case LastActive;
}
