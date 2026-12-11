<?php

declare(strict_types=1);

namespace UdaSDK\Enums;

/**
 * Used by:
 * - Api.Integration.V3.Valuation.Simple.Get.Query.Price_basis
 */
enum PriceBasisEnum: string
{
    case Asking = 'asking';
    case Closing = 'closing';
}
