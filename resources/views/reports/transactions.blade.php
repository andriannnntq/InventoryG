@extends('layouts.app')

@section('title', 'Laporan Transaksi - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Laporan Transaksi
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Laporan Transaksi</h1>
                        <div class="space-x-2">
                            <a href="{{ route('reports.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-chart-bar mr-2"></i>Laporan Stok
                            </a>
                            <a href="{{ route('items.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Tanggal</th>
                                    <th class="py-3 px-6 text-left">Item</th>
                                    <th class="py-3 px-6 text-center">Tipe</th>
                                    <th class="py-3 px-6 text-center">Jumlah</th>
                                    <th class="py-3 px-6 text-left">Keterangan</th>
                                    <th class="py-3 px-6 text-left">User</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                @foreach($transactions as $transaction)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left">
                                        @if($transaction->created_at instanceof \Carbon\Carbon)
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y H:i') }}
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <a href="{{ route('items.show', $transaction->item_id) }}" class="text-blue-500 hover:text-blue-700">
                                            {{ $transaction->item->name ?? 'Item tidak ditemukan' }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        @if($transaction->type == 'in')
                                            <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">MASUK</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs">KELUAR</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-center font-semibold">
                                        {{ $transaction->quantity }}
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        {{ $transaction->note ?? $transaction->reference ?? '-' }}
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        {{ $transaction->user->name ?? 'User tidak ditemukan' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection