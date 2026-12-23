<?php
declare(strict_types=1);

namespace UdaSDK\DTO;

use \SDKRuntime\Models\DTO;
use \UdaSDK\Collections\MortgagePreApprovalRisks;

final class MortgagePreApproval extends DTO
{
    public MortgagePreApprovalAvm $avm;

    public MortgagePreApprovalCee $cee;

    public MortgagePreApprovalKpis $kpis;

    public MortgagePreApprovalRisks $risks;
}
