<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Application extends DTO
{
    public string $consumer_id;

    public string $created_at;

    public ?string $description;

    public bool $is_revoked;

    public bool $is_verified;

    public string $name;
}
