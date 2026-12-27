<?php

namespace App\Exports;

use App\Models\User;
use App\Support\DashboardOverview;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DashboardExport implements WithMultipleSheets
{
    public function __construct(private User $user) {}

    public function sheets(): array
    {
        $overview = new DashboardOverview($this->user);

        return [
            new DashboardSummarySheet($overview),
            new ReceiptSheet($overview),
            new PaymentSheet($overview),
            new TransactionSheet($overview),
            new CustomerSheet($overview),
            new SupplierSheet($overview),
        ];
    }
}
