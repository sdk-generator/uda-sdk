# uDA Pulse SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/uda-sdk.svg)](https://packagist.org/packages/sdk-generator/uda-sdk)

**Accumin Intelligence (formerly Urban Data Analytics, uDA) real-estate valuation, indicators, cadastre and comparables from PHP.**

Valuations, market indicators, cadastral data, comparables, mortgage pre-approval KPIs, access tokens and usage from the Pulse API (`/api/integration/...` and `/api/backoffice/...`).

> Unofficial. Not affiliated with, endorsed by or supported by uDA Real Estate Data / Accumin Intelligence. See [NOTICE.md](NOTICE.md).

## Install

Version `0.7.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/uda-sdk:^0.7.0"
```

## Quick start

Request an access token with your consumer ID and secret. Keep the token private. This example prints only its lifetime. Set `UDA_CONSUMER_ID` and `UDA_CONSUMER_SECRET` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;
use \UdaSDK\Api\Api\Backoffice\V1\CreateTokenApi;

$id = getenv('UDA_CONSUMER_ID') ?: throw new RuntimeException('Set UDA_CONSUMER_ID.');
$secret = getenv('UDA_CONSUMER_SECRET') ?: throw new RuntimeException('Set UDA_CONSUMER_SECRET.');
$connector = new Connector(
    CreateTokenApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security([
        'ConsumerId' => ApiKey::header('x-consumer-id', $id),
        'ConsumerSecret' => ApiKey::header('x-consumer-secret', $secret),
    ]),
);

$token = CreateTokenApi::post(connector: $connector);
echo $token->expires_in, " seconds\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 17 calls and their signatures.

## Upgrading from 0.6.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/uda-sdk/blob/v0.6.0/README.md) covers the earlier release.

- Import resources from `UdaSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\UdaSDK\UdaSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Check the [enum imports](docs/OPERATIONS.md#enum-imports) before updating fields with a fixed set of choices.

Use the token returned above for the [authenticated cadastral lookup](docs/OPERATIONS.md#operation-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

17 operations:

| Area | Operations |
| --- | --- |
| Valuation | 1 |
| Indicators | 1 |
| Cadastral | 2 |
| Comparables | 2 |
| Mortgage | 1 |
| Authentication (tokens) | 2 |
| Authorization (applications, keys) | 6 |
| Usage | 2 |

## Good to know

- uDA does not publish a single OpenAPI document for this API: the contract was rebuilt from the per-endpoint specifications of its documentation (see NOTICE.md). Some answers are typed from documented examples.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.urbandataanalytics.com)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
