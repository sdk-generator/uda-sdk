<?php
declare(strict_types=1);

namespace UdaSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \UdaSDK\UdaSDK;
use \UdaSDK\Collections\ListApplicationsApiBackofficeV1AppListGetResponse200;

final class ApiBackofficeV1AppListApi extends UdaSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListApplicationsApiBackofficeV1AppListGetResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/api/backoffice/v1/app/list',
            requirements: [
                [
                    'BearerToken' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ListApplicationsApiBackofficeV1AppListGetResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
