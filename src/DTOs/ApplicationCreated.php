<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApplicationCreated extends DTO
{
    public string $consumer_id;

    public string $message;

    public bool $verified;
}
