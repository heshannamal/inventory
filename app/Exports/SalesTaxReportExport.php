<?php

namespace App\Exports;

use App\Models\OrderPaymentDetail;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesTaxReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $startDate;
    protected $endDate;
    protected $inventoryTypeId;
    protected $salesChannelId;
    protected $taxFilter;
    protected $search;

    public function __construct(
        $startDate = null,
        $endDate = null,
        $inventoryTypeId = null,
        $salesChannelId = null,
        $taxFilter = null,
        $search = null
    ) {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->inventoryTypeId = $inventoryTypeId;
        $this->salesChannelId = $salesChannelId;
        $this->taxFilter = $taxFilter;
        $this->search = $search;
    }

    public function collection()
    {
        $baseQuery = OrderPaymentDetail::with(['order.inventoryType', 'order.salesChannel'])->where('is_refund', 0);

        if (!empty($this->startDate)) {
            $baseQuery->whereDate('created_at', '>=', $this->startDate);
        }

        if (!empty($this->endDate)) {
            $baseQuery->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->inventoryTypeId !== null && $this->inventoryTypeId !== 'all') {
            $baseQuery->whereHas('order', function ($q) {
                $q->where('inventory_type_id', $this->inventoryTypeId);
            });
        }

        if ($this->salesChannelId !== null && $this->salesChannelId !== 'all') {
            $baseQuery->whereHas('order', function ($q) {
                $q->where('sales_channel_id', $this->salesChannelId);
            });
        }

        if ($this->taxFilter === 'with_tax') {
            $baseQuery->where(function ($q) {
                $q->where('sales_tax', '>', 0)
                  ->orWhereHas('order', function ($oq) {
                      $oq->where('sales_tax', '>', 0);
                  });
            });
        } elseif ($this->taxFilter === 'zero_tax') {
            $baseQuery->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->whereNull('sales_tax')->orWhere('sales_tax', '<=', 0);
                })->whereHas('order', function ($oq) {
                    $oq->whereNull('sales_tax')->orWhere('sales_tax', '<=', 0);
                });
            });
        }

        if (!empty($this->search)) {
            $search = trim($this->search);
            $cleanSearch = ltrim($search, '#');
            $numericSearch = preg_replace('/[^0-9]/', '', $search);
            $orderIdVal = !empty($numericSearch) ? intval($numericSearch) : null;

            $baseQuery->where(function ($q) use ($search, $cleanSearch, $orderIdVal) {
                if ($orderIdVal) {
                    $q->where('order_id', $orderIdVal);
                } else {
                    $q->where('order_id', 'LIKE', "%{$cleanSearch}%");
                }
                $q->orWhere('sales_tax', 'LIKE', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search, $orderIdVal) {
                      if ($orderIdVal) {
                          $oq->where('id', $orderIdVal);
                      }
                      $oq->orWhere('sales_tax', 'LIKE', "%{$search}%")
                         ->orWhereHas('inventoryType', function ($iq) use ($search) {
                             $iq->where('name', 'LIKE', "%{$search}%");
                         })
                         ->orWhereHas('salesChannel', function ($sq) use ($search) {
                             $sq->where('name', 'LIKE', "%{$search}%");
                         });
                  });
            });
        }

        return $baseQuery->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Payout Date',
            'Order ID',
            'Inventory Type',
            'Sales Channel',
            'Original Tax',
            'Tax Refunded',
            'Exchange Tax',
            'Net Tax Amount',
        ];
    }

    public function map($payment): array
    {
        $order = $payment->order;
        $baseTax = floatval($payment->sales_tax > 0 ? $payment->sales_tax : ($order?->sales_tax ?? 0));
        $returnedTax = floatval($order?->returned_sales_tax ?? 0);
        $exchangeTax = floatval($order?->exchange_sales_tax ?? 0);
        $tax = round(max(0, $baseTax - $returnedTax + $exchangeTax), 2);
        $inventoryType = $order && $order->inventoryType ? $order->inventoryType->name : 'N/A';
        $salesChannel = $order && $order->salesChannel ? $order->salesChannel->name : 'N/A';
        $payoutDate = Carbon::parse($payment->created_at)->format('Y-m-d H:i:s');
        $orderNumber = '#' . sprintf('%04d', $payment->order_id);

        return [
            $payoutDate,
            $orderNumber,
            $inventoryType,
            $salesChannel,
            number_format($baseTax, 2, '.', ''),
            number_format($returnedTax, 2, '.', ''),
            number_format($exchangeTax, 2, '.', ''),
            number_format($tax, 2, '.', ''),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '333F48'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22, // Payout Date
            'B' => 18, // Order ID
            'C' => 24, // Inventory Type
            'D' => 24, // Sales Channel
            'E' => 16, // Original Tax
            'F' => 16, // Tax Refunded
            'G' => 16, // Exchange Tax
            'H' => 18, // Net Tax Amount
        ];
    }
}
