@extends('layouts.app')

@section('title', 'Stok Keluar - Inventory System')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Stok Keluar
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="max-w-2xl mx-auto">
                        <div class="flex items-center justify-between mb-6">
                            <h1 class="text-2xl font-bold text-gray-800">Stok Keluar</h1>
                            <a href="{{ route('items.index') }}" class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali
                            </a>
                        </div>

                        @if(session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('stock.out.store') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label for="item_id" class="block text-sm font-medium text-gray-700">Item *</label>
                                    <select name="item_id" id="item_id" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('item_id') border-red-500 @enderror">
                                        <option value="">Pilih Item</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" data-stock="{{ $item->quantity }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }} (Stok: {{ $item->quantity }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('item_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah *</label>
                                    <input type="number" name="quantity" id="quantity" required min="1" 
                                           value="{{ old('quantity') }}"
                                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('quantity') border-red-500 @enderror">
                                    <p id="stock-warning" class="text-red-500 text-xs mt-1 hidden"></p>
                                    @error('quantity')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="note" class="block text-sm font-medium text-gray-700">Keterangan *</label>
                                    <textarea name="note" id="note" rows="3" required 
                                              class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('note') border-red-500 @enderror" 
                                              placeholder="Contoh: Penjualan ke customer...">{{ old('note') }}</textarea>
                                    @error('note')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <a href="{{ route('items.index') }}" 
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                                    Batal
                                </a>
                                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg flex items-center">
                                    <i class="fas fa-external-link-alt mr-2"></i>
                                    Simpan Stok Keluar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('item_id').addEventListener('change', function() {
            checkStock();
        });

        document.getElementById('quantity').addEventListener('input', function() {
            checkStock();
        });

        function checkStock() {
            const itemSelect = document.getElementById('item_id');
            const selectedOption = itemSelect.options[itemSelect.selectedIndex];
            const stock = selectedOption ? parseInt(selectedOption.getAttribute('data-stock')) : 0;
            const quantityInput = document.getElementById('quantity');
            const quantity = parseInt(quantityInput.value) || 0;
            const warning = document.getElementById('stock-warning');
            
            if (selectedOption && quantity > stock) {
                warning.textContent = 'Peringatan: Jumlah melebihi stok tersedia (' + stock + ')';
                warning.classList.remove('hidden');
            } else {
                warning.classList.add('hidden');
            }
        }

        // Initial check
        checkStock();
    </script>
@endsection