<?php
declare(strict_types=1);

namespace UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get;

enum QueryPriceBasis: string
{
    case Asking = 'asking';
    case Closing = 'closing';
}
