@extends('layouts.app')

@section('title', 'Laporan Stok - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Laporan Stok
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Laporan Stok</h1>
                        <div class="space-x-2">
                            <a href="{{ route('reports.transactions') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-list mr-2"></i>Lihat Transaksi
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
                                    <th class="py-3 px-6 text-left">Nama Item</th>
                                    <th class="py-3 px-6 text-center">Stok Awal</th>
                                    <th class="py-3 px-6 text-center">Stok Masuk</th>
                                    <th class="py-3 px-6 text-center">Stok Keluar</th>
                                    <th class="py-3 px-6 text-center">Stok Akhir</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                @foreach($items as $item)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left">
                                        <a href="{{ route('items.show', $item->id) }}" class="text-blue-500 hover:text-blue-700">
                                            {{ $item->name }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        {{ $item->quantity + $item->stock_out_sum - $item->stock_in_sum }}
                                    </td>
                                    <td class="py-3 px-6 text-center text-green-600 font-semibold">
                                        +{{ $item->stock_in_sum ?: 0 }}
                                    </td>
                                    <td class="py-3 px-6 text-center text-red-600 font-semibold">
                                        -{{ $item->stock_out_sum ?: 0 }}
                                    </td>
                                    <td class="py-3 px-6 text-center font-bold text-blue-600">
                                        {{ $item->quantity }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection