<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class InvoicesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    // Terima data Request dari Controller (untuk Filter)
    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Invoice::query()->with('order');

        // RE-APPLY FILTER LOGIC (Sama seperti di Controller)
        if ($this->request->filled('start_date') && $this->request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $this->request->start_date . ' 00:00:00', 
                $this->request->end_date . ' 23:59:59'
            ]);
        }

        if ($this->request->filled('payment_method')) {
            $query->where('payment_method', $this->request->payment_method);
        }

        return $query;
    }

    // Mengatur data apa saja yang masuk ke sel Excel
    public function map($invoice): array
    {
        return [
            $invoice->invoice_number,
            $invoice->created_at->format('d-m-Y H:i'),
            $invoice->order ? $invoice->order->order_number : '-',
            $invoice->payment_method,
            $invoice->amount_paid,
            $invoice->change,
        ];
    }

    // Judul Kolom (Header)
    public function headings(): array
    {
        return [
            'No Invoice',
            'Tanggal Transaksi',
            'No Order',
            'Metode Pembayaran',
            'Total Bayar',
            'Kembalian',
        ];
    }
}