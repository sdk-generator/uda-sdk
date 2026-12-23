<?php
declare(strict_types=1);

namespace UdaSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ConsumerIdQuery extends QueryParams
{
    #[Required]
    public string $consumer_id;
}
