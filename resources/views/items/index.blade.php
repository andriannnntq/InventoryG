@extends('layouts.app')

@section('title', 'Daftar Items - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Daftar Items
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Daftar Items</h1>
                        @auth
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('items.create') }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Item
                            </a>
                            @endif
                        @endauth
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">SKU</th>
                                    <th class="py-3 px-6 text-left">Nama</th>
                                    <th class="py-3 px-6 text-left">Deskripsi</th>
                                    <th class="py-3 px-6 text-center">Quantity</th>
                                    <th class="py-3 px-6 text-right">Cost</th>
                                    <th class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                @forelse($items as $item)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left whitespace-nowrap">
                                        {{ $item->sku ?? '-' }}
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <a href="{{ route('items.show', $item->id) }}" class="text-blue-500 hover:text-blue-700">
                                            {{ $item->name }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        {{ Str::limit($item->description, 50) ?? '-' }}
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-right">
                                        @if($item->cost)
                                            Rp {{ number_format($item->cost, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex item-center justify-center space-x-2">
                                            <a href="{{ route('items.show', $item->id) }}" 
                                               class="text-green-500 hover:text-green-700" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @auth
                                                @if(Auth::user()->role === 'admin')
                                                <a href="{{ route('items.edit', $item->id) }}" 
                                                   class="text-blue-500 hover:text-blue-700" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('items.destroy', $item->id) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Yakin hapus item?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-4 px-6 text-center text-gray-500">
                                        Tidak ada data items.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection