<?php

namespace App\Http\Controllers;

use App\Models\BillingSession;
use App\Models\Menu;
use App\Models\Pc;
use App\Models\SessionOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BillingSessionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = BillingSession::with(['pc.category', 'user'])
            ->withCount('orders')
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('waktu_mulai');

        if (in_array($status, ['aktif', 'selesai'], true)) {
            $query->where('status', $status);
        }

        $sessions = $query->paginate(12)->withQueryString();

        return view('sessions.index', compact('sessions', 'status'));
    }

    public function create(Request $request)
    {
        $availablePcs = Pc::with('category')
            ->where('status', 'tersedia')
            ->orderBy('kode_pc')
            ->get();

        $selectedPcId = $request->query('pc_id');

        return view('sessions.create', compact('availablePcs', 'selectedPcId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pc_id' => 'required|integer|exists:pcs,id',
            'nama_pelanggan' => 'required|string|max:100',
        ]);

        try {
            $session = DB::transaction(function () use ($validated) {
                $pc = Pc::with('category')->lockForUpdate()->findOrFail($validated['pc_id']);

                if ($pc->status !== 'tersedia') {
                    throw new RuntimeException("Unit {$pc->kode_pc} sedang tidak tersedia.");
                }

                $session = BillingSession::create([
                    'pc_id' => $pc->id,
                    'user_id' => auth()->id(),
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'waktu_mulai' => now(),
                    'tarif_per_jam' => $pc->category->tarif_per_jam,
                    'biaya_pc' => 0,
                    'biaya_fnb' => 0,
                    'total_bayar' => 0,
                    'status' => 'aktif',
                ]);

                $pc->update(['status' => 'digunakan']);

                return $session;
            });

            return redirect()->route('sessions.show', $session)
                ->with('success', "Sesi billing {$session->pc->kode_pc} berhasil dimulai.");
        } catch (RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(BillingSession $session)
    {
        $session->load(['pc.category', 'user', 'orders.menu']);

        $menus = Menu::where('stok', '>', 0)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('sessions.show', compact('session', 'menus'));
    }

    public function storeOrder(Request $request, BillingSession $session)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated, $session) {
                $lockedSession = BillingSession::lockForUpdate()->findOrFail($session->id);

                if ($lockedSession->status !== 'aktif') {
                    throw new RuntimeException('Pesanan tidak dapat ditambahkan karena sesi sudah selesai.');
                }

                foreach ($validated['items'] as $item) {
                    $menu = Menu::lockForUpdate()->findOrFail($item['menu_id']);
                    $qty = (int) $item['qty'];

                    if ($menu->stok < $qty) {
                        throw new RuntimeException("Stok {$menu->nama_menu} tidak mencukupi (tersisa {$menu->stok}).");
                    }

                    $menu->decrement('stok', $qty);

                    $lockedSession->orders()->create([
                        'menu_id' => $menu->id,
                        'qty' => $qty,
                        'harga_satuan' => $menu->harga,
                        'subtotal' => $menu->harga * $qty,
                    ]);
                }

                $totalFnb = (int) $lockedSession->orders()->sum('subtotal');

                $lockedSession->update([
                    'biaya_fnb' => $totalFnb,
                ]);
            });

            return redirect()->route('sessions.show', $session)
                ->with('success', 'Pesanan berhasil ditambahkan.');
        } catch (RuntimeException $e) {
            return redirect()->route('sessions.show', $session)
                ->with('error', $e->getMessage());
        }
    }

    public function destroyOrder(BillingSession $session, SessionOrder $order)
    {
        if ($order->billing_session_id !== $session->id) {
            abort(404);
        }

        try {
            DB::transaction(function () use ($session, $order) {
                $lockedSession = BillingSession::lockForUpdate()->findOrFail($session->id);

                if ($lockedSession->status !== 'aktif') {
                    throw new RuntimeException('Pesanan tidak dapat dibatalkan karena sesi sudah selesai.');
                }

                $lockedOrder = SessionOrder::lockForUpdate()->findOrFail($order->id);
                $menu = Menu::lockForUpdate()->findOrFail($lockedOrder->menu_id);

                $menu->increment('stok', $lockedOrder->qty);
                $lockedOrder->delete();

                $totalFnb = (int) $lockedSession->orders()->sum('subtotal');

                $lockedSession->update([
                    'biaya_fnb' => $totalFnb,
                ]);
            });

            return redirect()->route('sessions.show', $session)
                ->with('success', 'Item pesanan dibatalkan dan stok dikembalikan.');
        } catch (RuntimeException $e) {
            return redirect()->route('sessions.show', $session)
                ->with('error', $e->getMessage());
        }
    }

    public function checkout(BillingSession $session)
    {
        try {
            DB::transaction(function () use ($session) {
                $lockedSession = BillingSession::lockForUpdate()->findOrFail($session->id);

                if ($lockedSession->status !== 'aktif') {
                    throw new RuntimeException('Sesi ini sudah diselesaikan sebelumnya.');
                }

                $waktuSelesai = now();
                $durasiMenit = max(0, (int) $lockedSession->waktu_mulai->diffInMinutes($waktuSelesai, false));
                $jamTertagih = max(1, (int) ceil($durasiMenit / 60));

                $biayaPc = $jamTertagih * $lockedSession->tarif_per_jam;
                $biayaFnb = (int) $lockedSession->orders()->sum('subtotal');
                $totalBayar = $biayaPc + $biayaFnb;

                $lockedSession->update([
                    'waktu_selesai' => $waktuSelesai,
                    'durasi_menit' => $durasiMenit,
                    'biaya_pc' => $biayaPc,
                    'biaya_fnb' => $biayaFnb,
                    'total_bayar' => $totalBayar,
                    'status' => 'selesai',
                ]);

                $pc = Pc::lockForUpdate()->findOrFail($lockedSession->pc_id);
                $pc->update(['status' => 'tersedia']);
            });

            return redirect()->route('sessions.show', $session)
                ->with('success', 'Sesi billing selesai dan unit PC kembali tersedia.');
        } catch (RuntimeException $e) {
            return redirect()->route('sessions.show', $session)
                ->with('error', $e->getMessage());
        }
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $validated['end_date'] ?? now()->toDateString();

        $sessions = BillingSession::with(['pc.category', 'user'])
            ->where('status', 'selesai')
            ->whereBetween('waktu_selesai', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ])
            ->orderByDesc('waktu_selesai')
            ->get();

        $summary = [
            'total_sesi' => $sessions->count(),
            'total_pc' => (int) $sessions->sum('biaya_pc'),
            'total_fnb' => (int) $sessions->sum('biaya_fnb'),
            'grand_total' => (int) $sessions->sum('total_bayar'),
        ];

        return view('sessions.report', compact('sessions', 'summary', 'startDate', 'endDate'));
    }
}