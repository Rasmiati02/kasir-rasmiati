<?php

namespace App\Http\Controllers;

use App\Models\DetilPenjualan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Jackiedo\Cart\Facades\Cart;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $penjualans = Penjualan::join('users', 'users.id', 'penjualans.user_id')
            ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
            ->select(
                'penjualans.*',
                'users.nama as nama_kasir',
                'pelanggans.nama as nama_pelanggan'
            )
            ->orderBy('penjualans.id', 'desc')
            ->when($search, function ($q, $search) {
                $q->where('nomor_transaksi', 'like', "%{$search}%");
            })
            ->paginate(10);

        if ($search) {
            $penjualans->appends(['search' => $search]);
        }

        return view('transaksi.index', compact('penjualans'));
    }

    public function create(Request $request)
    {
        return view('transaksi.create', [
            'nama_kasir' => $request->user()->nama,
            'tanggal'    => date('d F Y')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cash' => ['required', 'numeric', 'gte:total_bayar']
        ]);

        $user = $request->user();
        $cart = Cart::name($user->id);

        if (!$cart->getExtraInfo('pelanggan.id')) {
            return back()
                ->withErrors(['pelanggan_id' => 'Pelanggan wajib dipilih.'])
                ->withInput();
        }

        $cartDetails = $cart->getDetails();

        $total      = $cartDetails->get('total');
        $subtotal   = $cartDetails->get('subtotal');
        $pajak      = $cartDetails->get('tax_amount');
        $kembalian  = $request->cash - $total;

        $last = Penjualan::orderBy('id', 'desc')->first();
        $no   = $last ? $last->id + 1 : 1;
        $no   = sprintf('%04d', $no);

        $penjualan = Penjualan::create([
            'user_id'         => $user->id,
            'pelanggan_id'    => $cart->getExtraInfo('pelanggan.id'),
            'nomor_transaksi' => date('Ymd') . $no,
            'tanggal'         => now(),
            'total'           => $total,
            'tunai'           => $request->cash,
            'kembalian'       => $kembalian,
            'pajak'           => $pajak,
            'subtotal'        => $subtotal,
        ]);

        $items = $cartDetails->get('items');
        foreach ($items as $item) {
            DetilPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id'    => $item->id,
                'jumlah'       => $item->quantity,
                'harga_produk' => $item->price,
                'subtotal'     => $item->subtotal,
            ]);
        }

        $cart->destroy();

        return redirect()->route('transaksi.show', $penjualan->id);
    }

    public function show(Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);
        $user      = User::find($transaksi->user_id);

        $detilPenjualan = DetilPenjualan::join(
                'produks',
                'produks.id',
                'detil_penjualans.produk_id'
            )
            ->select('detil_penjualans.*', 'nama_produk')
            ->where('penjualan_id', $transaksi->id)
            ->get();

        return view('transaksi.invoice', compact(
            'transaksi',
            'pelanggan',
            'user',
            'detilPenjualan'
        ));
    }

    public function destroy(Penjualan $transaksi)
    {
        $transaksi->update(['status' => 'batal']);
        return back()->with('destroy', 'success');
    }

    public function produk(Request $request)
    {
        return Produk::select('id', 'kode_produk', 'nama_produk')
            ->when($request->search, function ($q, $search) {
                $q->where('nama_produk', 'like', "%{$search}%");
            })
            ->orderBy('nama_produk')
            ->limit(15)
            ->get();
    }

    public function pelanggan(Request $request)
    {
        return Pelanggan::select('id', 'nama')
            ->when($request->search, function ($q, $search) {
                $q->where('nama', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->limit(15)
            ->get();
    }

    public function addPelanggan(Request $request)
    {
        $request->validate([
            'id' => ['required', 'exists:pelanggans,id']
        ]);

        $pelanggan = Pelanggan::findOrFail($request->id);

        $cart = Cart::name($request->user()->id);
        $cart->setExtraInfo([
            'pelanggan' => [
                'id'   => $pelanggan->id,
                'nama' => $pelanggan->nama,
            ]
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function cetak(Penjualan $transaksi)
    {
        $pelanggan = Pelanggan::find($transaksi->pelanggan_id);

        $user = User::find($transaksi->user_id);

        $detilPenjualan = DetilPenjualan::join(
                'produks',
                'produks.id',
                'detil_penjualans.produk_id'
            )
            ->select('detil_penjualans.*', 'nama_produk')
            ->where('penjualan_id', $transaksi->id)
            ->get();

        return view('transaksi.cetak', [
            'penjualan'      => $transaksi,
            'pelanggan'      => $pelanggan,
            'user'           => $user,
            'detilPenjualan' => $detilPenjualan
        ]);
    }
}
