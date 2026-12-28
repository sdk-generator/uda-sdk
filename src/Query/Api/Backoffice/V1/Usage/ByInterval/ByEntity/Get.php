<?php
declare(strict_types=1);

namespace UdaSDK\Query\Api\Backoffice\V1\Usage\ByInterval\ByEntity;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $email;

    public string $endpoint;

    public int $success;

    public string $window;
}
