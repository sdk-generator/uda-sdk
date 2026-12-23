<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"id_address_":{"anyOf":[{"type":"null"},{"allOf":[{"type":["string","integer","null"]}]}]},"id_address_portal":{"anyOf":[{"type":"null"},{"allOf":[{"type":["string","integer","null"]}]}]}}}')]
final class CadastralOutput extends DTO
{
    public ?string $address_;

    public ?string $admin6_name;

    #[Required]
    public string $cadastral_reference;

    public ?string $clave_uso;

    #[NullableField]
    public string|int|null $id_address_;

    #[NullableField]
    public string|int|null $id_address_portal;

    public ?string $nombre_municipio;

    public ?string $portal_completo;

    public ?float $valuation_rent;

    public ?float $valuation_sale;
}
