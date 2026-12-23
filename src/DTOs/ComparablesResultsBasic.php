<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\{ComparablesResultsBasicResults, ValueMap};

final class ComparablesResultsBasic extends DTO
{
    #[Required, NullableField]
    public ?int $code;

    #[Required, NullableField]
    public ?string $message;

    #[Required, NullableField]
    public ?Pagination $pagination;

    #[Required, NullableField]
    public ?ValueMap $query_asset;

    #[Required, NullableField]
    public ?ValueMap $query_params;

    public ?ComparablesResultsBasicResults $results;
}
