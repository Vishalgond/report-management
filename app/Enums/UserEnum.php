<?php 
namespace App\Enums;

enum UserEnum: string
{
    case STATUS_ACTIVE = 'active';
    case STATUS_INACTIVE = 'inactive';


    public function label(): string
    {
        return match ($this) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
        };
    }
    public function color(): string
    {
        return match ($this) {
            self::STATUS_ACTIVE => 'success',
            self::STATUS_INACTIVE => 'danger',
        };
    }
    public function icon(): string
    {
        return match ($this) {
            self::STATUS_ACTIVE => 'heroicon-o-check-circle',
            self::STATUS_INACTIVE => 'heroicon-o-x-circle',
        };
    }
    public function isActive(): bool
    {
        return $this === self::STATUS_ACTIVE;
    }
    public function isInactive(): bool
    {
        return $this === self::STATUS_INACTIVE;
    }

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

}