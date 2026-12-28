<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UsageLimit extends DTO
{
    public string $company;

    public float $duration_avg;

    public float $duration_sum;

    public string $endpoint;

    public string $interval;

    public int $limit;

    public int $request_count;

    public string $start_time;

    public int $success;

    public float $usage;
}
