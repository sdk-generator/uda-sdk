<?php

declare(strict_types=1);

namespace UdaSDK\Api\Integration\V2\Cadastral;

final class Reference extends \UdaSDK\PulseAPISDK
{
    /** GET /api/integration/v2/cadastral/reference [operationId: get_cadastral_api_integration_v2_cadastral_reference_get] */
    /**
     * Cadastral by Reference
     *
     * Detailed information about a cadastral reference.
     */
    public static function get(?\UdaSDK\Params\Query\Api\Integration\V2\Cadastral\Reference\Get $query = null): \UdaSDK\DTOs\CadastralOutput
    {
        return self::client()->resource(\UdaSDK\Resources\Api\Integration\V2\Cadastral\Reference::class)->get($query);
    }
}
