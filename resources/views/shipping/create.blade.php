@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-2">Form Pengiriman (Admin)</h2>
    <p class="mb-6 text-gray-500">Tambah dan kelola data pengiriman</p>
    <form method="POST" action="{{ route('shipping.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Pesanan Pelanggan <span class="text-red-500">*</span></label>
            <select name="order_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Pilih pesanan pelanggan</option>
                @foreach($orders as $order)
                    <option value="{{ $order->id }}">#{{ $order->id }} - {{ $order->customer->name ?? 'Tanpa Nama' }}</option>
                @endforeach
            </select>
            @error('order_id') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kurir <span class="text-red-500">*</span></label>
            <select name="shipping_method_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Pilih kurir</option>
                @foreach($shippingMethods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
            @error('shipping_method_id') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status Pengiriman <span class="text-red-500">*</span></label>
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2">
                    <input type="radio" name="status" value="menunggu_diambil" checked> Menunggu Diambil
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="status" value="sudah_dikirim"> Sudah Dikirim
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="status" value="sudah_diterima"> Sudah Diterima
                </label>
            </div>
            @error('status') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4 border-t pt-4">
            <label class="block mb-2 font-semibold">Opsi Notifikasi</label>
            <div class="flex flex-col gap-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="notify_customer" value="1" checked>
                    Kirim notifikasi ke pelanggan saat status berubah
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="notify_admin" value="1">
                    Kirim notifikasi ke admin saat paket terkirim
                </label>
            </div>
        </div>
        <div class="mb-4 flex items-center justify-between">
            <span class="font-semibold">Aktifkan Update Otomatis</span>
            <label class="inline-flex relative items-center cursor-pointer">
                <input type="checkbox" name="auto_update" value="1" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 peer-checked:bg-blue-600"></div>
                <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition peer-checked:translate-x-full"></div>
            </label>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Keterangan Tambahan</label>
            <textarea name="notes" rows="3" maxlength="200" class="w-full border rounded px-3 py-2" placeholder="Masukkan keterangan tambahan jika ada"></textarea>
            <div class="text-gray-400 text-xs">Maksimal 200 karakter</div>
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('shipping.index') }}" class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-100">Batal</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
