<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApplicationCreate extends DTO
{
    public string $description;

    #[Required]
    public string $name;
}
