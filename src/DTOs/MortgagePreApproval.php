<?php

declare(strict_types=1);

namespace UdaSDK\DTOs;

/**
 * Inferred from the documented example.
 */
final class MortgagePreApproval extends \SDKGenerator\Runtime\DTO
{
    public \UdaSDK\DTOs\MortgagePreApproval\AvmDTO $avm;
    public \UdaSDK\DTOs\MortgagePreApproval\CeeDTO $cee;
    public \UdaSDK\DTOs\MortgagePreApproval\KpisDTO $kpis;
    /**
     * Climate risk scores by family (wind, water, heat, soil); each value is a level.
     */
    public \UdaSDK\DTOs\MortgagePreApproval\RisksMap $risks;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'risks' => $value instanceof \stdClass ? $this->risks = new \UdaSDK\DTOs\MortgagePreApproval\RisksMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
