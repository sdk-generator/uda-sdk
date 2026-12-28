<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Pagination extends DTO
{
    #[Required]
    public int $num_results;

    #[Required]
    public int $page_count;

    #[Required]
    public int $page_current;

    #[Required]
    public int $total_count;
}
