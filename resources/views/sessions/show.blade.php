@extends('layouts.app')

@section('title', 'Sesi ' . $session->pc->kode_pc)
@section('header', 'Detail Sesi — ' . $session->pc->kode_pc)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5 print:hidden">
    <a href="{{ route('dashboard') }}" class="text-xs font-medium text-zinc-400 hover:text-zinc-100">
        ← Kembali ke Dashboard
    </a>

    @if($session->status === 'aktif')
        <form action="{{ route('sessions.checkout', $session) }}" method="POST"
            data-confirm="Selesaikan sesi {{ $session->pc->kode_pc }} dan hitung total tagihan akhir?"
            data-confirm-title="Check-out Sesi"
            data-confirm-button="Stop & Check-out"
            data-confirm-variant="primary">
            @csrf
            @method('PUT')
            <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                Stop & Check-out
            </button>
        </form>
    @else
        <button type="button" onclick="window.print()"
            class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
            Cetak Struk
        </button>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 print:hidden">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-5">
            <div class="flex items-center justify-between gap-4 pb-4 mb-4 border-b border-zinc-800">
                <div>
                    <p class="text-lg font-mono font-semibold text-zinc-100">{{ $session->pc->kode_pc }}</p>
                    <p class="text-xs text-zinc-400">
                        {{ $session->pc->category->nama_kategori }} · Rp {{ number_format($session->tarif_per_jam, 0, ',', '.') }}/jam
                    </p>
                </div>
                @if($session->status === 'aktif')
                    <span class="px-2.5 py-1 rounded border text-xs font-mono uppercase tracking-wider bg-sky-950/60 text-sky-300 border-sky-800/80">
                        aktif
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded border text-xs font-mono uppercase tracking-wider bg-zinc-950 text-zinc-300 border-zinc-700">
                        selesai
                    </span>
                @endif
            </div>

            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-zinc-400">Pelanggan</dt>
                    <dd class="font-medium text-zinc-100 mt-1">{{ $session->nama_pelanggan }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-zinc-400">Operator</dt>
                    <dd class="text-zinc-200 mt-1">{{ $session->user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-zinc-400">Waktu Mulai</dt>
                    <dd class="font-mono text-xs text-zinc-200 mt-1.5">{{ $session->waktu_mulai->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-zinc-400">{{ $session->status === 'aktif' ? 'Durasi Berjalan' : 'Waktu Selesai' }}</dt>
                    @if($session->status === 'aktif')
                        <dd id="session-live-timer"
                            data-start="{{ $session->waktu_mulai->toIso8601String() }}"
                            data-tarif="{{ $session->tarif_per_jam }}"
                            data-fnb="{{ $session->biaya_fnb }}"
                            class="font-mono text-sm font-semibold tabular-nums text-sky-300 mt-1">
                            00:00:00
                        </dd>
                    @else
                        <dd class="font-mono text-xs text-zinc-200 mt-1.5">{{ $session->waktu_selesai->format('d/m/Y H:i') }}</dd>
                    @endif
                </div>
            </dl>
        </div>

        <div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-800 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-100">Pesanan Kantin ({{ $session->orders->count() }})</h2>
                <span class="font-mono text-xs text-zinc-300">
                    Total: Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">Menu</th>
                            <th class="px-5 py-3 font-medium w-32 text-right whitespace-nowrap">Harga</th>
                            <th class="px-5 py-3 font-medium w-20 text-center whitespace-nowrap">Qty</th>
                            <th class="px-5 py-3 font-medium w-36 text-right whitespace-nowrap">Subtotal</th>
                            @if($session->status === 'aktif')
                                <th class="px-5 py-3 font-medium w-24 text-right whitespace-nowrap">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @forelse($session->orders as $order)
                        <tr>
                            <td class="px-5 py-3 font-medium text-zinc-100">{{ $order->menu->nama_menu }}</td>
                            <td class="px-5 py-3 font-mono tabular-nums text-zinc-300 text-right whitespace-nowrap">
                                Rp {{ number_format($order->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3 font-mono tabular-nums text-zinc-200 text-center whitespace-nowrap">
                                {{ $order->qty }}
                            </td>
                            <td class="px-5 py-3 font-mono tabular-nums text-zinc-100 text-right whitespace-nowrap">
                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                            </td>
                            @if($session->status === 'aktif')
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <form action="{{ route('sessions.orders.destroy', [$session, $order]) }}" method="POST"
                                    data-confirm="Batalkan pesanan {{ $order->menu->nama_menu }} ({{ $order->qty }}x)? Stok menu akan dikembalikan otomatis."
                                    data-confirm-title="Batalkan Pesanan"
                                    data-confirm-button="Batalkan">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-400 hover:text-red-300 cursor-pointer">
                                        Batal
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $session->status === 'aktif' ? 5 : 4 }}" class="px-5 py-6 text-center text-zinc-500">
                                Belum ada pesanan kantin.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-5">
            <h2 class="text-sm font-semibold text-zinc-100 pb-3 mb-4 border-b border-zinc-800">
                {{ $session->status === 'aktif' ? 'Estimasi Tagihan' : 'Ringkasan Tagihan' }}
            </h2>

            @if($session->status === 'aktif')
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-400">Estimasi Sewa PC (<span id="est-jam">1</span> jam)</dt>
                        <dd id="est-biaya-pc" class="font-mono tabular-nums text-zinc-200">
                            Rp {{ number_format($session->tarif_per_jam, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-400">Total Kantin</dt>
                        <dd class="font-mono tabular-nums text-zinc-200">
                            Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="pt-3 border-t border-zinc-800 flex items-center justify-between gap-2">
                        <dt class="font-medium text-zinc-100">Estimasi Total</dt>
                        <dd id="est-total" class="text-lg font-mono font-semibold tabular-nums text-zinc-100">
                            Rp {{ number_format($session->tarif_per_jam + $session->biaya_fnb, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>
            @else
                @php
                    $jamTertagih = max(1, (int) ceil(($session->durasi_menit ?? 0) / 60));
                @endphp
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-400">Durasi Total</dt>
                        <dd class="font-mono tabular-nums text-zinc-200">{{ $session->durasi_menit }} menit ({{ $jamTertagih }} jam)</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-400">Biaya Sewa PC</dt>
                        <dd class="font-mono tabular-nums text-zinc-200">
                            Rp {{ number_format($session->biaya_pc, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-zinc-400">Biaya Kantin</dt>
                        <dd class="font-mono tabular-nums text-zinc-200">
                            Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="pt-3 border-t border-zinc-800 flex items-center justify-between gap-2">
                        <dt class="font-medium text-zinc-100">Total Bayar</dt>
                        <dd class="text-lg font-mono font-semibold tabular-nums text-emerald-300">
                            Rp {{ number_format($session->total_bayar, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>
            @endif
        </div>

        @if($session->status === 'aktif')
        <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-5">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-zinc-800">
                <h2 class="text-sm font-semibold text-zinc-100">Tambah Pesanan Kantin</h2>
                @if($menus->isNotEmpty())
                    <button type="button" id="add-order-row" class="text-xs font-medium text-zinc-300 hover:text-white cursor-pointer">
                        + Tambah Baris
                    </button>
                @endif
            </div>

            @if($menus->isEmpty())
                <p class="text-xs text-zinc-500">Semua stok menu kantin sedang habis.</p>
            @else
                <form action="{{ route('sessions.orders.store', $session) }}" method="POST" class="space-y-4">
                    @csrf

                    <div id="order-rows" class="space-y-3">
                        <div class="order-row flex items-center gap-2">
                            <select name="items[0][menu_id]" required
                                class="flex-1 min-w-0 rounded-md bg-zinc-950 border border-zinc-800 px-2.5 py-2 text-xs text-zinc-100 focus:border-zinc-500 focus:outline-none">
                                <option value="">Pilih menu</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">
                                        {{ $menu->nama_menu }} — Rp {{ number_format($menu->harga, 0, ',', '.') }} (stok: {{ $menu->stok }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="items[0][qty]" value="1" min="1" required
                                class="w-16 rounded-md bg-zinc-950 border border-zinc-800 px-2.5 py-2 text-xs font-mono text-zinc-100 text-center focus:border-zinc-500 focus:outline-none">
                            <button type="button" class="remove-order-row hidden px-2 py-2 text-xs text-red-400 hover:text-red-300 cursor-pointer">
                                ×
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                        Simpan Pesanan
                    </button>
                </form>

                <template id="order-row-template">
                    <div class="order-row flex items-center gap-2">
                        <select name="items[__INDEX__][menu_id]" required
                            class="flex-1 min-w-0 rounded-md bg-zinc-950 border border-zinc-800 px-2.5 py-2 text-xs text-zinc-100 focus:border-zinc-500 focus:outline-none">
                            <option value="">Pilih menu</option>
                            @foreach($menus as $menu)
                                <option value="{{ $menu->id }}">
                                    {{ $menu->nama_menu }} — Rp {{ number_format($menu->harga, 0, ',', '.') }} (stok: {{ $menu->stok }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="items[__INDEX__][qty]" value="1" min="1" required
                            class="w-16 rounded-md bg-zinc-950 border border-zinc-800 px-2.5 py-2 text-xs font-mono text-zinc-100 text-center focus:border-zinc-500 focus:outline-none">
                        <button type="button" class="remove-order-row px-2 py-2 text-xs text-red-400 hover:text-red-300 cursor-pointer">
                            ×
                        </button>
                    </div>
                </template>
            @endif
        </div>
        @endif
    </div>
</div>
    @if($session->status === 'selesai')
    @php
        $jamCetak = max(1, (int) ceil(($session->durasi_menit ?? 0) / 60));
    @endphp
    <div class="hidden print:block max-w-md mx-auto text-black font-mono text-xs leading-relaxed">
        <div class="text-center border-b border-dashed border-black pb-3 mb-3">
            <p class="text-base font-bold tracking-wide">BILLING WARNET</p>
            <p>Struk Transaksi #{{ str_pad($session->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="space-y-1 border-b border-dashed border-black pb-3 mb-3">
            <div class="flex justify-between">
                <span>Unit PC</span>
                <span>{{ $session->pc->kode_pc }} ({{ $session->pc->category->nama_kategori }})</span>
            </div>
            <div class="flex justify-between">
                <span>Pelanggan</span>
                <span>{{ $session->nama_pelanggan }}</span>
            </div>
            <div class="flex justify-between">
                <span>Operator</span>
                <span>{{ $session->user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span>Mulai</span>
                <span>{{ $session->waktu_mulai->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Selesai</span>
                <span>{{ $session->waktu_selesai->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div class="space-y-1.5 border-b border-dashed border-black pb-3 mb-3">
            <div class="flex justify-between">
                <span>Sewa PC ({{ $jamCetak }} jam × Rp {{ number_format($session->tarif_per_jam, 0, ',', '.') }})</span>
                <span>Rp {{ number_format($session->biaya_pc, 0, ',', '.') }}</span>
            </div>

            @foreach($session->orders as $order)
            <div class="flex justify-between">
                <span>{{ $order->menu->nama_menu }} ({{ $order->qty }}×)</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <div class="space-y-1">
            <div class="flex justify-between">
                <span>Subtotal PC</span>
                <span>Rp {{ number_format($session->biaya_pc, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Subtotal Kantin</span>
                <span>Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm font-bold pt-2 mt-2 border-t border-black">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($session->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <p class="text-center mt-6">Terima kasih telah berkunjung.</p>
    </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const timerEl = document.getElementById('session-live-timer');
        if (timerEl) {
            const pad = (n) => String(n).padStart(2, '0');
            const formatRp = (num) => 'Rp ' + num.toLocaleString('id-ID');

            const start = Date.parse(timerEl.dataset.start);
            const tarif = parseInt(timerEl.dataset.tarif, 10) || 0;
            const fnb = parseInt(timerEl.dataset.fnb, 10) || 0;

            const estJamEl = document.getElementById('est-jam');
            const estBiayaPcEl = document.getElementById('est-biaya-pc');
            const estTotalEl = document.getElementById('est-total');

            const tick = () => {
                const diffSec = Math.max(0, Math.floor((Date.now() - start) / 1000));
                const hours = Math.floor(diffSec / 3600);
                const minutes = Math.floor((diffSec % 3600) / 60);
                const seconds = diffSec % 60;

                timerEl.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;

                const diffMinutes = Math.floor(diffSec / 60);
                const jamTertagih = Math.max(1, Math.ceil(diffMinutes / 60));
                const biayaPc = jamTertagih * tarif;

                if (estJamEl) estJamEl.textContent = jamTertagih;
                if (estBiayaPcEl) estBiayaPcEl.textContent = formatRp(biayaPc);
                if (estTotalEl) estTotalEl.textContent = formatRp(biayaPc + fnb);
            };

            tick();
            setInterval(tick, 1000);
        }

        const addBtn = document.getElementById('add-order-row');
        const rowsContainer = document.getElementById('order-rows');
        const template = document.getElementById('order-row-template');
        let rowIndex = 1;

        if (addBtn && rowsContainer && template) {
            addBtn.addEventListener('click', () => {
                const html = template.innerHTML.replaceAll('__INDEX__', rowIndex++);
                rowsContainer.insertAdjacentHTML('beforeend', html);
            });

            rowsContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-order-row')) {
                    e.target.closest('.order-row').remove();
                }
            });
        }
    });
</script>
@endpush