<?php

namespace App\Http\Controllers\Pusat;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanPembelianController extends Controller
{
    private const ALLOWED_STATUS = ['pending', 'diproses', 'dikirim', 'selesai', 'rejected'];

    public function index(Request $request): View
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $status = $request->query('status', 'semua');
        if (! in_array($status, array_merge(['semua'], self::ALLOWED_STATUS), true)) {
            $status = 'semua';
        }

        $query = Pembelian::query()->with(['user', 'produk'])->orderByDesc('tanggal_transaksi');

        if ($from) {
            $query->whereDate('tanggal_transaksi', '>=', $from);
        }
        if ($to) {
            $query->whereDate('tanggal_transaksi', '<=', $to);
        }
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $pembelians = $query->paginate(20)->withQueryString();

        return view('pusat.laporan-pembelian.index', compact('pembelians', 'from', 'to', 'status'));
    }

    public function export(Request $request): Response
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $status = $request->query('status', 'semua');
        if (! in_array($status, array_merge(['semua'], self::ALLOWED_STATUS), true)) {
            $status = 'semua';
        }

        $query = Pembelian::query()->with(['user', 'produk'])->orderByDesc('tanggal_transaksi');
        if ($from) {
            $query->whereDate('tanggal_transaksi', '>=', $from);
        }
        if ($to) {
            $query->whereDate('tanggal_transaksi', '<=', $to);
        }
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $rows = $query->get();

        $filename = 'laporan-pembelian-'.now()->format('Ymd-His').'.xls';
        $html = view('pusat.laporan-pembelian.export', compact('rows', 'from', 'to', 'status'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
