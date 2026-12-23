<?php
declare(strict_types=1);

namespace UdaSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\MortgagePreApprovalRisks;
use \UdaSDK\DTOs\MortgagePreApproval\{Avm, Cee, Kpis};

final class MortgagePreApproval extends DTO
{
    public Avm $avm;

    public Cee $cee;

    public Kpis $kpis;

    public MortgagePreApprovalRisks $risks;
}
