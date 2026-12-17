@extends('layouts.admin')
@section('title', 'Keuangan - Mincity Cloud')
@section('page_title', 'Keuangan')
@section('page_subtitle', 'Ringkasan pemasukan layanan, pengeluaran, dan status transaksi')
@section('page_icon', 'fa-coins')

@section('content')
        <div class="space-y-6">
            @if(session('status'))
                <div class="text-emerald-700 text-sm font-semibold bg-emerald-50 border border-emerald-100 rounded-xl p-3">{{ session('status') }}</div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="text-red-600 text-xs font-semibold bg-red-50 border border-red-100 rounded-lg p-3">{{ $errors->first() }}</div>
            @endif

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Dashboard Keuangan</h2>
                        <p class="text-sm text-gray-500 mt-1">Ringkasan pemasukan layanan, pengeluaran, dan status transaksi.</p>
                    </div>
                    <a href="{{ route('admin.finance.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs px-3.5 py-2 rounded-xl font-bold transition-colors">
                        <i class="fa-solid fa-rotate-right mr-1"></i> Refresh
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pemasukan Lunas (Aktif)</p>
                        <p class="text-2xl font-extrabold text-emerald-800 mt-2">Rp {{ number_format($incomeActive,0,',','.') }}</p>
                        <p class="text-xs text-emerald-700 mt-1">{{ $countActive }} transaksi aktif</p>
                    </div>
                    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Pending / Diproses</p>
                        <p class="text-2xl font-extrabold text-blue-800 mt-2">Rp {{ number_format($incomePending + $incomeProcessing,0,',','.') }}</p>
                        <p class="text-xs text-blue-700 mt-1">{{ $countPending }} pending, {{ $countProcessing }} processing</p>
                    </div>
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">Total Pengeluaran</p>
                        <p class="text-2xl font-extrabold text-red-800 mt-2">Rp {{ number_format($totalExpenses,0,',','.') }}</p>
                        <p class="text-xs text-red-700 mt-1">{{ $expenses->count() }} catatan pengeluaran</p>
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-700">Laba Bersih</p>
                        <p class="text-2xl font-extrabold {{ $netProfit >= 0 ? 'text-gray-900' : 'text-red-700' }} mt-2">Rp {{ number_format($netProfit,0,',','.') }}</p>
                        <p class="text-xs text-gray-600 mt-1">Pemasukan aktif - pengeluaran</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Total Transaksi</p><p class="text-lg font-extrabold text-gray-900">{{ $orders->count() }}</p></div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Aktif</p><p class="text-lg font-extrabold text-emerald-700">{{ $countActive }}</p></div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Pending</p><p class="text-lg font-extrabold text-gray-700">{{ $countPending }}</p></div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Processing</p><p class="text-lg font-extrabold text-blue-700">{{ $countProcessing }}</p></div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Suspended</p><p class="text-lg font-extrabold text-amber-700">{{ $countSuspended }}</p></div>
                    <div class="bg-white border border-gray-200 rounded-xl p-3"><p class="text-[11px] text-gray-500 font-semibold uppercase">Cancelled</p><p class="text-lg font-extrabold text-red-700">{{ $countCancelled }}</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200"><h3 class="font-bold text-gray-900 text-sm">Pemasukan Bulanan (Lunas/Aktif)</h3></div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead><tr class="border-b border-gray-100 text-xs text-gray-500 uppercase"><th class="p-3 text-left">Bulan</th><th class="p-3 text-right">Jumlah Order</th><th class="p-3 text-right">Total</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($monthlyIncome as $m)
                                        <tr><td class="p-3 font-medium text-gray-800">{{ $m['label'] }}</td><td class="p-3 text-right text-gray-600">{{ $m['count'] }}</td><td class="p-3 text-right font-bold text-emerald-700">Rp {{ number_format($m['total'],0,',','.') }}</td></tr>
                                    @empty
                                        <tr><td colspan="3" class="p-4 text-center text-gray-500 text-xs">Belum ada pemasukan aktif.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200"><h3 class="font-bold text-gray-900 text-sm">Pemasukan per Layanan (Aktif)</h3></div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead><tr class="border-b border-gray-100 text-xs text-gray-500 uppercase"><th class="p-3 text-left">Layanan</th><th class="p-3 text-right">Order</th><th class="p-3 text-right">Total</th></tr></thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($incomeByService as $s)
                                        <tr><td class="p-3 font-medium text-gray-800">{{ $s['name'] }}</td><td class="p-3 text-right text-gray-600">{{ $s['count'] }}</td><td class="p-3 text-right font-bold text-emerald-700">Rp {{ number_format($s['total'],0,',','.') }}</td></tr>
                                    @empty
                                        <tr><td colspan="3" class="p-4 text-center text-gray-500 text-xs">Belum ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Semua Layanan Masuk & Status</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[860px]">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                                <th class="p-3 font-bold">Tanggal</th>
                                <th class="p-3 font-bold">Invoice</th>
                                <th class="p-3 font-bold">Pelanggan</th>
                                <th class="p-3 font-bold">Layanan</th>
                                <th class="p-3 font-bold">Metode / ID Bayar</th>
                                <th class="p-3 font-bold">Nominal</th>
                                <th class="p-3 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($orders as $o)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 text-gray-600 whitespace-nowrap">{{ $o->created_at->format('d M Y') }}</td>
                                    <td class="p-3 font-semibold text-gray-900">{{ $o->invoice_id }}</td>
                                    <td class="p-3"><div class="font-medium text-gray-800">{{ $o->customer_name }}</div><div class="text-xs text-gray-500">{{ $o->customer_email }}</div></td>
                                    <td class="p-3 text-gray-800">{{ $o->item_name }}</td>
                                    <td class="p-3 text-xs text-gray-600"><div>{{ $o->payment_method ?: '-' }}</div><div class="text-gray-400">{{ $o->payment_id ?: '' }}</div></td>
                                    <td class="p-3 font-bold text-gray-900 whitespace-nowrap">{{ $o->formatted_price }}</td>
                                    <td class="p-3"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $o->status_badge_class }}">{{ $o->status_label }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-6 text-center text-gray-500">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-3"><span class="text-gray-500">Total semua nominal:</span> <span class="font-bold text-gray-900">Rp {{ number_format($incomeTotalAll,0,',','.') }}</span></div>
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3"><span class="text-amber-700">Nominal suspended:</span> <span class="font-bold text-amber-800">Rp {{ number_format($incomeSuspended,0,',','.') }}</span></div>
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3"><span class="text-red-700">Nominal cancelled:</span> <span class="font-bold text-red-800">Rp {{ number_format($incomeCancelled,0,',','.') }}</span></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200 p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Pengeluaran</h3>
                        <p class="text-xs text-gray-500 mt-1">Catat biaya operasional/pengeluaran agar laba bersih akurat.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.finance.expenses.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-5 border border-gray-200 rounded-xl p-4 bg-gray-50">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Tanggal</label>
                        <input type="date" name="expense_date" required value="{{ old('expense_date', now()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Kategori</label>
                        <input type="text" name="category" value="{{ old('category') }}" placeholder="Server/Domain/dll" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Deskripsi</label>
                        <input type="text" name="description" required value="{{ old('description') }}" placeholder="Deskripsi pengeluaran" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" required min="0" value="{{ old('amount') }}" placeholder="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Catatan (opsional)</label>
                        <input type="text" name="note" value="{{ old('note') }}" placeholder="Catatan tambahan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold px-4 py-2 rounded-lg text-sm">Tambah Pengeluaran</button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[760px]">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                                <th class="p-3 font-bold">Tanggal</th>
                                <th class="p-3 font-bold">Kategori</th>
                                <th class="p-3 font-bold">Deskripsi</th>
                                <th class="p-3 font-bold">Catatan</th>
                                <th class="p-3 font-bold text-right">Nominal</th>
                                <th class="p-3 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($expenses as $ex)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 text-gray-600 whitespace-nowrap">{{ $ex->expense_date->format('d M Y') }}</td>
                                    <td class="p-3 text-gray-700">{{ $ex->category ?: '-' }}</td>
                                    <td class="p-3 font-medium text-gray-800">{{ $ex->description }}</td>
                                    <td class="p-3 text-gray-500">{{ $ex->note ?: '-' }}</td>
                                    <td class="p-3 text-right font-bold text-red-700 whitespace-nowrap">{{ $ex->formatted_amount }}</td>
                                    <td class="p-3 text-right">
                                        <form method="POST" action="{{ route('admin.finance.expenses.destroy', $ex) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada data pengeluaran.</td></tr>
                            @endforelse
                        </tbody>
                        @if($expenses->count() > 0)
                        <tfoot>
                            <tr class="border-t border-gray-200 bg-red-50">
                                <td colspan="4" class="p-3 font-bold text-red-800">Total Pengeluaran</td>
                                <td class="p-3 text-right font-extrabold text-red-800">Rp {{ number_format($totalExpenses,0,',','.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
@endsection
