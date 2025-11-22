@extends('layouts.app')

@section('title', $item->name . ' - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Detail Item: {{ $item->name }}
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Detail Item: {{ $item->name }}</h1>
                        <a href="{{ route('items.index') }}" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SKU</label>
                                <p class="mt-1 text-gray-900">{{ $item->sku ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama</label>
                                <p class="mt-1 text-gray-900">{{ $item->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <p class="mt-1 text-gray-900">{{ $item->description ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Stok Tersedia</label>
                                <p class="mt-1 text-2xl font-bold text-blue-600">{{ $item->quantity }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Harga Cost</label>
                                <p class="mt-1 text-gray-900">
                                    @if($item->cost)
                                        Rp {{ number_format($item->cost, 2) }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Dibuat Pada</label>
                                <p class="mt-1 text-gray-900">
                                    @if($item->created_at instanceof \Carbon\Carbon)
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Riwayat Stok</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead>
                                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                        <th class="py-3 px-6 text-left">Tanggal</th>
                                        <th class="py-3 px-6 text-center">Tipe</th>
                                        <th class="py-3 px-6 text-center">Jumlah</th>
                                        <th class="py-3 px-6 text-left">Keterangan</th>
                                        <th class="py-3 px-6 text-left">User</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600 text-sm font-light">
                                    @forelse($stockHistory as $history)
                                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                                        <td class="py-3 px-6 text-left">
                                            @if($history->created_at instanceof \Carbon\Carbon)
                                                {{ $history->created_at->format('d/m/Y H:i') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($history->created_at)->format('d/m/Y H:i') }}
                                            @endif
                                        </td>
                                        <td class="py-3 px-6 text-center">
                                            @if($history->type == 'in')
                                                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">MASUK</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs">KELUAR</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-6 text-center font-semibold">
                                            {{ $history->quantity }}
                                        </td>
                                        <td class="py-3 px-6 text-left">
                                            {{ $history->note ?? $history->reference ?? '-' }}
                                        </td>
                                        <td class="py-3 px-6 text-left">
                                            {{ $history->user->name ?? 'User tidak ditemukan' }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-4 px-6 text-center text-gray-500">
                                            Tidak ada riwayat stok.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $stockHistory->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection