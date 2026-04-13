<?php

namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SalesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $days;
    protected $month;
    protected $year;

    public function __construct($days = null, $month = null, $year = null)
    {
        $this->days = $days;
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $query = Sale::with(['customer', 'user', 'detailSales.product']);

        if ($this->days) {
            $query->whereDate('sale_date', $this->days);
        }
        if ($this->month) {
            $query->whereMonth('sale_date', Carbon::parse($this->month)->month);
        }
        if ($this->year) {
            $query->whereYear('sale_date', $this->year);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Sale ID',
            'Date',
            'Customer Name',
            'Customer Phone',
            'Cashier',
            'Product Name',
            'Price',
            'Quantity',
            'Subtotal',
            'Total Price',
            'Total Pay',
            'Total Return',
            'Points Earned',
            'Total Points',
        ];
    }

    public function map($sale): array
    {
        $rows = [];

        foreach ($sale->detailSales as $detail) {
            $rows[] = [
                $sale->id,
                $sale->sale_date,
                $sale->customer->name ?? '-',
                $sale->customer->no_telp ?? '-',
                $sale->user->name ?? '-',
                $detail->product->name ?? '-',
                $detail->product->price ?? 0,
                $detail->amount,
                $detail->sub_total,
                $sale->total_price,
                $sale->total_pay,
                $sale->total_return,
                $sale->poin,
                $sale->total_poin,
            ];
        }

        return $rows[0];
    }
}
