<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\ValidationErrorArray;

final class HTTPValidationError extends DTO
{
    public ValidationErrorArray $detail;
}
