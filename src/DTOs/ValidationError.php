<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\ValidationErrorLoc;

final class ValidationError extends DTO
{
    #[Required]
    public ValidationErrorLoc $loc;

    #[Required]
    public string $msg;

    #[Required]
    public string $type;
}
