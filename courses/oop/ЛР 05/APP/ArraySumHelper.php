<?php
declare(strict_types=1);

final class ArraySumHelper
{
    public static function getSum1(array $numbers): int|float
    {
        return self::getSum($numbers, 1);
    }

    public static function getSum2(array $numbers): int|float
    {
        return self::getSum($numbers, 2);
    }

    public static function getSum3(array $numbers): int|float
    {
        return self::getSum($numbers, 3);
    }

    public static function getSum4(array $numbers): int|float
    {
        return self::getSum($numbers, 4);
    }


    private static function getSum(array $numbers, int $power): int|float
    {
        $sum = 0;
        foreach ($numbers as $number) {
            $sum += $number ** $power;
        }

        return $sum;
    }
}
