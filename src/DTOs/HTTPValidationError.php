<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\HTTPValidationErrorDetail;

final class HTTPValidationError extends DTO
{
    public HTTPValidationErrorDetail $detail;
}
