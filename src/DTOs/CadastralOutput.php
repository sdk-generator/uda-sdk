<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CadastralOutput extends DTO
{
    public ?string $address_;

    public ?string $admin6_name;

    #[Required]
    public string $cadastral_reference;

    public ?string $clave_uso;

    public string|int|null $id_address_;

    public string|int|null $id_address_portal;

    public ?string $nombre_municipio;

    public ?string $portal_completo;

    public ?float $valuation_rent;

    public ?float $valuation_sale;
}
