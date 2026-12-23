<?php
declare(strict_types=1);

namespace UdaSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorDetail extends DTO
{
    #[Required]
    public string $detail;
}
