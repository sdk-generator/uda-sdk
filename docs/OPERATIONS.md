# uDA Pulse SDK for PHP: operations

[All 17 operations](#operation-index) are available under `UdaSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## Enum imports

Import the enum declared on the field. Related operations can share a type when they use the same schema. For example, [`QueryPriceBasis`](../src/Enums/Api/Integration/V3/Valuation/Simple/Get/QueryPriceBasis.php) is imported as follows.

```php
use \UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\QueryPriceBasis;
```

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`CadastralOutput`](../src/DTOs/CadastralOutput.php) in this SDK.

```php
use \UdaSDK\DTOs\CadastralOutput;
```

## Operation example

Supply your access token as `$accessToken`. The connector selects the `BearerToken` scheme declared by the operation. For a master key, configure `APIKeyHeader` instead.

```php
use \SDKClient\Authentication\{Bearer, Security};
use \SDKRuntime\Connector;
use \UdaSDK\Api\Api\Integration\V2\Cadastral\ReferenceApi as Reference;
use \UdaSDK\Query\Api\Integration\V2\Cadastral\Reference\Get as ReferenceQuery;

$connector = new Connector(
    Reference::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['BearerToken' => new Bearer($accessToken)]),
);
$query = new ReferenceQuery(['reference' => '1687710VK4718F0081FH']);
$record = Reference::get($query, $connector);
```

See the [generated API classes](../src/Api) and [offline tests](../Tests/OperationsTest.php).

## Operation index

| Operation | HTTP | Path | Method under `UdaSDK\Api` |
| --- | --- | --- | --- |
| Authentication | Generate Access Token | POST | `/api/backoffice/v1/create-token` | [`Api\Backoffice\V1\CreateTokenApi::post()`](../src/Api/Api/Backoffice/V1/CreateTokenApi.php#L14) |
| Authentication | Generate Refresh Token | POST | `/api/backoffice/v1/refresh-token` | [`Api\Backoffice\V1\RefreshTokenApi::post()`](../src/Api/Api/Backoffice/V1/RefreshTokenApi.php#L14) |
| Authorization | Rotate Key (User) | POST | `/api/backoffice/v1/users/rotate-key` | [`Api\Backoffice\V1\Users\RotateKeyApi::post()`](../src/Api/Api/Backoffice/V1/Users/RotateKeyApi.php#L14) |
| Authorization | Register Application | POST | `/api/backoffice/v1/app/create` | [`Api\Backoffice\V1\App\CreateApi::post()`](../src/Api/Api/Backoffice/V1/App/CreateApi.php#L14) |
| Authorization | List (Application) | GET | `/api/backoffice/v1/app/list` | [`Api\Backoffice\V1\App\ListModelApi::get()`](../src/Api/Api/Backoffice/V1/App/ListModelApi.php#L14) |
| Authorization | Rotate Key (Application) | POST | `/api/backoffice/v1/app/rotate-secret` | [`Api\Backoffice\V1\App\RotateSecretApi::post()`](../src/Api/Api/Backoffice/V1/App/RotateSecretApi.php#L15) |
| Authorization | Revoke Key (Application) | POST | `/api/backoffice/v1/app/revoke` | [`Api\Backoffice\V1\App\RevokeApi::post()`](../src/Api/Api/Backoffice/V1/App/RevokeApi.php#L15) |
| Authorization | Activate Key (Application) | POST | `/api/backoffice/v1/app/activate` | [`Api\Backoffice\V1\App\ActivateApi::post()`](../src/Api/Api/Backoffice/V1/App/ActivateApi.php#L15) |
| Usage | Check limits | GET | `/api/backoffice/v1/usage/limits` | [`Api\Backoffice\V1\Usage\LimitsApi::get()`](../src/Api/Api/Backoffice/V1/Usage/LimitsApi.php#L16) |
| Usage | Check usage | GET | `/api/backoffice/v1/usage/{interval}/{entity}` | [`Api\Backoffice\V1\Usage\ByIntervalApi::getByIntervalAndEntity()`](../src/Api/Api/Backoffice/V1/Usage/ByIntervalApi.php#L17) |
| Valuation | Valuation | GET | `/api/integration/v3/valuation/simple` | [`Api\Integration\V3\Valuation\SimpleApi::get()`](../src/Api/Api/Integration/V3/Valuation/SimpleApi.php#L15) |
| Indicators | Indicators | GET | `/api/integration/v2/indicators/basic` | [`Api\Integration\V2\Indicators\BasicApi::get()`](../src/Api/Api/Integration/V2/Indicators/BasicApi.php#L15) |
| Mortgage | Pre-approval | GET | `/api/integration/v1/mortgage/basic` | [`Api\Integration\V1\Mortgage\BasicApi::get()`](../src/Api/Api/Integration/V1/Mortgage/BasicApi.php#L15) |
| Cadastral | Cadastral by Reference | GET | `/api/integration/v2/cadastral/reference` | [`Api\Integration\V2\Cadastral\ReferenceApi::get()`](../src/Api/Api/Integration/V2/Cadastral/ReferenceApi.php#L15) |
| Cadastral | Advanced cadastral search | GET | `/api/integration/v2/cadastral/advanced` | [`Api\Integration\V2\Cadastral\AdvancedApi::get()`](../src/Api/Api/Integration/V2/Cadastral/AdvancedApi.php#L16) |
| Comparables | Search comparables | GET | `/api/integration/v2/comparables/search/basic` | [`Api\Integration\V2\Comparables\Search\BasicApi::get()`](../src/Api/Api/Integration/V2/Comparables/Search/BasicApi.php#L15) |
| Comparables | Search comparables (Transactions) | GET | `/api/integration/v1/comparables/search/transactions` | [`Api\Integration\V1\Comparables\Search\TransactionsApi::get()`](../src/Api/Api/Integration/V1/Comparables/Search/TransactionsApi.php#L15) |
