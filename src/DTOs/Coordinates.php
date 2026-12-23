<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\Numbers;

final class Coordinates extends DTO
{
    public ?Numbers $coordinates;

    public ?string $type;
}
