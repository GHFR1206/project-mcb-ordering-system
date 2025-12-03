<?php

namespace App\Http\Controllers;

use App\Exports\InvoicesExport;
use App\Mail\InvoicePaid;
use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel as FacadesExcel;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('order')->latest();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('order', function($subQ) use ($search) {
                      $subQ->where('order_number', 'like', "%{$search}%");
                  });
            });
        }
        $totalRevenue = $query->clone()->sum('amount_paid');

        $invoices = $query->paginate(10)->withQueryString();

        return view('admin.invoices.index', compact('invoices', 'totalRevenue'));
    }

    public function create(Order $order)
    {
        if ($order->status === 'completed' || $order->status === 'cancelled') {
            return back()->with('error', 'Pesanan ini sudah selesai/dibatalkan.');
        }

        return view('admin.invoices.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'amount_paid' => 'required|numeric|min:' . $order->total_amount, 
        ], [
            'amount_paid.min' => 'Uang pembayaran kurang!',
        ]);

        DB::beginTransaction();
        try {
            $change = $request->amount_paid - $order->total_amount;

            $invoice = Invoice::create([
                'order_id' => $order->id,
                'invoice_number' => 'INV/' . date('Ymd') . '/' . $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'amount_paid' => $request->amount_paid,
                'change' => $change,
            ]);

            $order->update([
                'status' => 'completed',
            ]);

            DB::commit();

            if ($order->customer_email) {
            try {
                    // Kirim email ke alamat pelanggan
                    Mail::to($order->customer_email)->send(new InvoicePaid($invoice));
                } catch (\Exception $e) {
                    // Jika gagal kirim email (misal internet mati), 
                    // jangan sampai error ini membatalkan transaksi yang sudah sukses.
                    // Cukup catat di log.
                    \Log::error("Gagal kirim invoice email: " . $e->getMessage());
                }
            }

            return redirect()->route('order.show', $order->id)
                ->with('success', 'Pembayaran berhasil! Kembalian: Rp ' . number_format($change));

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
    {
        return FacadesExcel::download(new InvoicesExport($request), 'laporan-invoice-'.date('Ymd').'.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = $this->getFilteredQuery($request);
        $invoices = $query->get();
        $totalRevenue = $query->sum('amount_paid');

        $pdf = FacadePdf::loadView('admin.invoices.pdf', [
            'invoices' => $invoices,
            'totalRevenue' => $totalRevenue,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
        ]);

        return $pdf->download('laporan-invoice-'.date('Ymd').'.pdf');
    }

    private function getFilteredQuery(Request $request)
    {
        $query = Invoice::with('order')->latest();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        return $query;
    }
}
