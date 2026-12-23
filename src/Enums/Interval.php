<?php
declare(strict_types=1);

namespace UdaSDK\Enums;

enum Interval: string
{
    case Day = 'day';
    case Minute = 'minute';
    case Month = 'month';
    case Year = 'year';
}
