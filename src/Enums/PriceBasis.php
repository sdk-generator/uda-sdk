<?php
declare(strict_types=1);

namespace UdaSDK\Enums;

enum PriceBasis: string
{
    case Asking = 'asking';
    case Closing = 'closing';
}
