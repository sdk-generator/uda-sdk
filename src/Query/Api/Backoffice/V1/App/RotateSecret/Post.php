<?php
declare(strict_types=1);

namespace UdaSDK\Query\Api\Backoffice\V1\App\RotateSecret;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $consumer_id;
}
