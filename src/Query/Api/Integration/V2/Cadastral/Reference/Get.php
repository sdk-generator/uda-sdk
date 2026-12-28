<?php
declare(strict_types=1);

namespace UdaSDK\Query\Api\Integration\V2\Cadastral\Reference;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $reference;
}
