<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Pembelian;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $userId = Auth::id();

        $recentPesananIds = Pembelian::query()
            ->where('user_id', $userId)
            ->select('pesanan_id')
            ->selectRaw('MAX(tanggal_transaksi) as t')
            ->groupBy('pesanan_id')
            ->orderByDesc('t')
            ->limit(5)
            ->pluck('pesanan_id');

        $recentLines = Pembelian::query()
            ->whereIn('pesanan_id', $recentPesananIds)
            ->with('produk')
            ->get()
            ->groupBy('pesanan_id');

        $recent = $recentPesananIds->map(function ($pid) use ($recentLines) {
            $items = $recentLines->get($pid, collect());
            $first = $items->first();

            return (object) [
                'pesanan_id' => $pid,
                'tanggal_transaksi' => $first?->tanggal_transaksi,
                'items' => $items,
                'total_bayar' => $items->sum('total_bayar'),
                'status' => $first?->status,
            ];
        });

        $totalTransaksi = Pembelian::distinctPesananCountForUser($userId);
        $menunggu = (int) (Pembelian::query()
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->selectRaw('count(distinct pesanan_id) as c')
            ->value('c') ?? 0);

        $cartRows = Keranjang::query()
            ->where('user_id', $userId)
            ->with('produk')
            ->get();

        $cartLines = $cartRows->count();
        $cartTotal = $cartRows->sum(fn (Keranjang $row) => $row->lineSubtotal());

        return view('customer.dashboard', compact(
            'recent',
            'totalTransaksi',
            'menunggu',
            'cartLines',
            'cartTotal'
        ));
    }
}
