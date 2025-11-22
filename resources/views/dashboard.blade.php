@extends('layouts.app')

@section('title', 'Dashboard - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Dashboard') }}
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <p class="text-gray-900">
                        {{ __("You're logged in!") }}
                    </p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Items -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <i class="fas fa-boxes text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Items</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Item::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Items -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Stok Rendah</p>
                                <p class="text-2xl font-semibold text-gray-900">
                                    {{ \App\Models\Item::where('quantity', '<', 10)->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-exchange-alt text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
                                <p class="text-2xl font-semibold text-gray-900">
                                    @php
                                        $todayTransactions = \App\Models\Stock::whereDate('created_at', today())->count();
                                    @endphp
                                    {{ $todayTransactions }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('items.index') }}" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg border border-blue-200 text-center transition duration-200">
                            <i class="fas fa-list text-blue-500 text-2xl mb-2"></i>
                            <p class="text-sm font-medium text-blue-700">Lihat Items</p>
                        </a>
                        
                        @auth
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('items.create') }}" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg border border-green-200 text-center transition duration-200">
                                <i class="fas fa-plus text-green-500 text-2xl mb-2"></i>
                                <p class="text-sm font-medium text-green-700">Tambah Item</p>
                            </a>
                            @endif
                        @endauth

                        @auth
                            @if(in_array(Auth::user()->role, ['admin', 'gudang']))
                            <a href="{{ route('stock.in.create') }}" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg border border-purple-200 text-center transition duration-200">
                                <i class="fas fa-arrow-down text-purple-500 text-2xl mb-2"></i>
                                <p class="text-sm font-medium text-purple-700">Stok Masuk</p>
                            </a>

                            <a href="{{ route('reports.index') }}" class="bg-orange-50 hover:bg-orange-100 p-4 rounded-lg border border-orange-200 text-center transition duration-200">
                                <i class="fas fa-chart-bar text-orange-500 text-2xl mb-2"></i>
                                <p class="text-sm font-medium text-orange-700">Lihat Laporan</p>
                            </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Recent Stock Transactions -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Transaksi Stok Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Tanggal</th>
                                    <th class="py-3 px-6 text-left">Item</th>
                                    <th class="py-3 px-6 text-center">Tipe</th>
                                    <th class="py-3 px-6 text-center">Jumlah</th>
                                    <th class="py-3 px-6 text-left">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                @php
                                    $recentTransactions = \App\Models\Stock::with('item')->latest()->limit(5)->get();
                                @endphp
                                @forelse($recentTransactions as $transaction)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left">
                                        @if($transaction->created_at instanceof \Carbon\Carbon)
                                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y H:i') }}
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        {{ $transaction->item->name ?? 'Item tidak ditemukan' }}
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
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-6 text-center text-gray-500">
                                        Belum ada transaksi stok.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(\App\Models\Stock::count() > 5)
                    <div class="mt-4 text-center">
                        <a href="{{ route('reports.transactions') }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                            Lihat Semua Transaksi →
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Low Stock Alert -->
            @php
                $lowStockItems = \App\Models\Item::where('quantity', '<', 10)->where('quantity', '>', 0)->get();
                $outOfStockItems = \App\Models\Item::where('quantity', 0)->get();
            @endphp
            
            @if($lowStockItems->count() > 0 || $outOfStockItems->count() > 0)
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Peringatan Stok</h3>
                    
                    @if($lowStockItems->count() > 0)
                    <div class="mb-4">
                        <h4 class="text-md font-medium text-orange-600 mb-2">Stok Rendah</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                            @foreach($lowStockItems as $item)
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-orange-800">{{ $item->name }}</span>
                                    <span class="bg-orange-100 text-orange-800 text-xs font-bold px-2 py-1 rounded-full">
                                        {{ $item->quantity }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($outOfStockItems->count() > 0)
                    <div>
                        <h4 class="text-md font-medium text-red-600 mb-2">Stok Habis</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                            @foreach($outOfStockItems as $item)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-red-800">{{ $item->name }}</span>
                                    <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded-full">
                                        {{ $item->quantity }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection