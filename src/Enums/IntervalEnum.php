<?php

declare(strict_types=1);

namespace UdaSDK\Enums;

/**
 * Used by:
 * - Api.Backoffice.V1.Usage.ByInterval.ByEntity.Get.Path.Interval
 */
enum IntervalEnum: string
{
    case Day = 'day';
    case Minute = 'minute';
    case Month = 'month';
    case Year = 'year';
}
