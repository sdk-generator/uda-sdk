<?php

declare(strict_types=1);

namespace UdaSDK\Api\Backoffice\V1\App;

final class Create extends \UdaSDK\PulseAPISDK
{
    /** POST /api/backoffice/v1/app/create [operationId: register_application_api_backoffice_v1_app_create_post] */
    /**
     * Register Application
     *
     * Creates an application (consumer). A verification e-mail is sent; the consumer secret is shown once when the link is followed.
     */
    public static function post(\UdaSDK\DTOs\ApplicationCreate|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \UdaSDK\DTOs\ApplicationCreated
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Backoffice\V1\App\Create::class)->post($body);
    }
}
