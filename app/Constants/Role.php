<?php

namespace App\Constants;

class Role
{
    public const FREELANCER = 'freelancer';
    public const MANAGER = 'manager';
    public const FINANCE = 'finance';

    public static function all(): array
    {
        return [
            self::FREELANCER,
            self::MANAGER,
            self::FINANCE,
        ];
    }
}
