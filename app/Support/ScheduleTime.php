<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class ScheduleTime
{
    public static function timezone(): string
    {
        return (string) config('app.display_timezone', 'Asia/Manila');
    }

    public static function localNow(): CarbonImmutable
    {
        return CarbonImmutable::now(self::timezone());
    }

    public static function fromLocalInput(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, self::timezone())->utc();
    }

    public static function toLocal(CarbonInterface|string $value): CarbonImmutable
    {
        $date = $value instanceof CarbonInterface
            ? CarbonImmutable::instance($value)
            : CarbonImmutable::parse($value, 'UTC');

        return $date->setTimezone(self::timezone());
    }

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function todayUtcBounds(): array
    {
        $start = self::localNow()->startOfDay();

        return [$start->utc(), $start->addDay()->utc()];
    }
}
