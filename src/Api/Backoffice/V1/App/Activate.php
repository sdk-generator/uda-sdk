<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\App;

final class Activate extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/app/activate [operationId: activate_key_app_api_backoffice_v1_app_activate_post] */
    /**
     * Activate Key (Application)
     */
    public static function post(?\UdaSDK\Params\Query\Api\Backoffice\V1\App\Activate\Post $query = null): string
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\App\Activate::class)->post($query);
    }
}
