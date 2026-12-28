<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TokenResponse extends DTO
{
    public string $access_token;

    public int $expires_in;

    public string $refresh_token;

    public string $token_type;
}
