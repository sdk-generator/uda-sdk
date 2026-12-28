<?php
declare(strict_types=1);

namespace SdkTests;

use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Authentication\{ApiKey, Authentication, Bearer, Security};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;
use \UdaSDK\Api\Api\Backoffice\V1\CreateTokenApi as CreateToken;
use \UdaSDK\Api\Api\Integration\V2\Cadastral\ReferenceApi as Reference;
use \UdaSDK\Api\Api\Integration\V2\Comparables\Search\BasicApi as Comparables;
use \UdaSDK\Api\Api\Integration\V3\Valuation\SimpleApi as Valuation;
use \UdaSDK\DTOs\{CadastralOutput, ComparableBasic, TokenResponse, ValuationResult};
use \UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\QueryPriceBasis;
use \UdaSDK\Query\Api\Integration\V2\Cadastral\Reference\Get as ReferenceQuery;
use \UdaSDK\Query\Api\Integration\V2\Comparables\Search\Basic\Get as ComparablesQuery;
use \UdaSDK\Query\Api\Integration\V3\Valuation\Simple\Get as ValuationQuery;
use \UdaSDK\UdaSDK;

final class OperationsTest extends TestCase
{
    private RequestInterface $sent;

    /**
     * @param array<string, mixed> $body
     * @param array<string, Authentication> $credentials
     */
    private function connector(array $body, array $credentials): Connector
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects(self::once())->method('send')->willReturnCallback(
            function (RequestInterface $request) use ($body): Response {
                $this->sent = $request;
                return new Response(200, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
            },
        );

        return new Connector(
            UdaSDK::SERVERS[0]['url'],
            http_errors: true,
            transport: $transport,
            security: new Security($credentials),
        );
    }

    public function testTokenIsRequestedWithConsumerCredentials(): void
    {
        $connector = $this->connector(
            ['access_token' => 'a', 'refresh_token' => 'r', 'token_type' => 'Bearer', 'expires_in' => 3600],
            [
                'ConsumerId' => ApiKey::header('x-consumer-id', 'id-1'),
                'ConsumerSecret' => ApiKey::header('x-consumer-secret', 'secret-1'),
            ],
        );
        $token = CreateToken::post($connector);

        self::assertInstanceOf(TokenResponse::class, $token);
        self::assertSame('a', $token->access_token);
        self::assertSame(3600, $token->expires_in);
        self::assertSame('POST', $this->sent->getMethod());
        self::assertSame('https://api.urbandataanalytics.com/api/backoffice/v1/create-token', (string) $this->sent->getUri());
        self::assertSame('id-1', $this->sent->getHeaderLine('x-consumer-id'));
        self::assertSame('secret-1', $this->sent->getHeaderLine('x-consumer-secret'));
    }

    public function testValuationSendsQueryAndBearerToken(): void
    {
        $connector = $this->connector([
            'method' => 'ECO', 'avm_value' => 250000.5, 'avm_value_pm2' => 2500,
            'comparables' => [], 'asset' => (object) [], 'execution_ts' => 1.5, 'version' => '3',
        ], ['BearerToken' => new Bearer('tok')]);

        $params = new ValuationQuery([
            'lat' => 40.458202, 'lon' => -3.69779, 'area' => 100, 'price_basis' => QueryPriceBasis::Closing,
        ]);
        $valuation = Valuation::get($params, $connector);

        self::assertInstanceOf(ValuationResult::class, $valuation);
        self::assertSame(250000.5, $valuation->avm_value);
        self::assertSame('Bearer tok', $this->sent->getHeaderLine('Authorization'));
        parse_str($this->sent->getUri()->getQuery(), $query);
        ksort($query);
        self::assertSame(['area' => '100', 'lat' => '40.458202', 'lon' => '-3.69779', 'price_basis' => 'closing'], $query);
        self::assertSame('/api/integration/v3/valuation/simple', $this->sent->getUri()->getPath());
    }

    public function testCadastralReferenceDecodesNullableFields(): void
    {
        $connector = $this->connector(
            ['cadastral_reference' => '1687710VK4718F0081FH', 'valuation_sale' => null, 'id_address_' => 12],
            ['APIKeyHeader' => ApiKey::header('Authorization', 'master-key')],
        );

        $params = new ReferenceQuery(['reference' => '1687710VK4718F0081FH']);
        $cadastre = Reference::get($params, $connector);

        self::assertInstanceOf(CadastralOutput::class, $cadastre);
        self::assertSame('1687710VK4718F0081FH', $cadastre->cadastral_reference);
        self::assertNull($cadastre->valuation_sale);
        self::assertSame(12, $cadastre->id_address_);
        self::assertSame('master-key', $this->sent->getHeaderLine('Authorization'));
    }

    public function testComparablesAreATypedCollection(): void
    {
        $connector = $this->connector([
            'query_params' => (object) [], 'query_asset' => null, 'message' => 'ok', 'code' => 200,
            'pagination' => ['num_results' => 1, 'page_current' => 1, 'total_count' => 1, 'page_count' => 1],
            'results' => [['id' => 'A-1', 'last_price' => 199000, 'n_rooms' => 3, 'location' => ['type' => 'Point', 'coordinates' => [-3.7, 40.4]]]],
        ], ['BearerToken' => new Bearer('tok')]);

        $params = new ComparablesQuery(['lat' => 40.4, 'lon' => -3.7]);
        $result = Comparables::get($params, $connector);

        self::assertNotNull($result->results);
        self::assertCount(1, $result->results);
        $first = $result->results[0];
        self::assertInstanceOf(ComparableBasic::class, $first);
        self::assertSame(3, $first->n_rooms);
        self::assertSame(1, $result->pagination?->total_count);
    }
}
