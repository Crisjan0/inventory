<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Item') }}: {{ $item->item_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 flex flex-col md:flex-row gap-8">
                    
                    <div class="flex-1">
                        <form method="POST" action="{{ route('items.update', $item) }}" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <!-- Item Name -->
                            <div>
                                <x-input-label for="item_name" :value="__('Item Name')" />
                                <x-text-input id="item_name" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="item_name" :value="old('item_name', $item->item_name)" required autofocus />
                                <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
                            </div>

                            <!-- Quantity -->
                            <div>
                                <x-input-label for="quantity" :value="__('Quantity')" />
                                <x-text-input id="quantity" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="number" name="quantity" :value="old('quantity', $item->quantity)" min="0" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Price (₱)')" />
                                <div class="relative mt-1 rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">₱</span>
                                    </div>
                                    <input type="number" name="price" id="price" value="{{ old('price', $item->price) }}" step="0.01" min="0" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-7 sm:text-sm border-gray-300 rounded-md" placeholder="0.00" required>
                                </div>
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4 pt-4 border-t border-gray-100">
                                <a href="{{ route('items.index') }}" class="text-gray-600 hover:text-gray-900 mr-4 font-medium">Cancel</a>
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition duration-150 shadow-md">
                                    {{ __('Update Item') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- QR Code Preview -->
                    <div class="w-full md:w-48 flex flex-col items-center justify-center bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <span class="text-sm font-medium text-gray-500 mb-2">Item QR Code</span>
                        <div class="bg-white p-2 border rounded shadow-sm">
                            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->generate($item->qr_code) !!}
                        </div>
                        <p class="text-xs text-center text-gray-400 mt-2">QR Code updates automatically when details change.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
