<?php

namespace App\Enums;

use App\Interface\HasColor;
use App\Interface\HasIcon;
use App\Interface\HasLabel;

enum GenderEnum: string implements HasLabel, HasColor, HasIcon
{
    case MALE = "masculino";
    case FEMALE = "femenino";

    public function getLabel(): string
    {
        return match ($this) {
            self::FEMALE => 'Femenino',
            self::MALE => 'Masculino',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::FEMALE => 'pink',
            self::MALE => 'cyan',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::FEMALE => 'gender-female',
            self::MALE => 'gender-male',
        };
    }
}
