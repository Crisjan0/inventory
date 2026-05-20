<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Header -->
            <div class="mb-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl overflow-hidden p-8 text-white relative">
                <div class="relative z-10">
                    <h3 class="text-3xl font-black mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-indigo-100 text-lg">Here is what's happening with your inventory and sales today.</p>
                </div>
                <!-- Decorative background elements -->
                <div class="absolute right-0 top-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -mt-10 -mr-10"></div>
            </div>

            <!-- 4-Column Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Total Revenue -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-emerald-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">All Time</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Revenue</p>
                        <h4 class="text-3xl font-black text-gray-900">₱{{ number_format($totalRevenue, 2) }}</h4>
                    </div>
                </div>

                <!-- Total Transactions -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">All Time</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Transactions</p>
                        <h4 class="text-3xl font-black text-gray-900">{{ number_format($totalTransactions) }} <span class="text-sm font-medium text-gray-400">Sales</span></h4>
                    </div>
                </div>

                <!-- Total Inventory Value -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $totalItemsCount }} Types</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Inventory Value</p>
                        <h4 class="text-3xl font-black text-gray-900">₱{{ number_format($totalInventoryValue, 2) }}</h4>
                    </div>
                </div>

                <!-- Low Stock Alert Box -->
                <div class="rounded-2xl shadow-sm border p-6 flex flex-col justify-between hover:shadow-md transition {{ $lowStockItemsCount > 0 ? 'bg-red-50 border-red-200' : 'bg-white border-gray-100' }}">
                    <div class="flex items-center justify-between mb-4">
                        <div class="{{ $lowStockItemsCount > 0 ? 'bg-red-200 text-red-700' : 'bg-gray-100 text-gray-600' }} p-3 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <a href="{{ route('items.index') }}" class="text-xs font-bold {{ $lowStockItemsCount > 0 ? 'text-red-500 hover:text-red-700' : 'text-gray-400 hover:text-gray-600' }} uppercase tracking-wider flex items-center">
                            Manage
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    <div>
                        <p class="text-sm font-medium {{ $lowStockItemsCount > 0 ? 'text-red-600' : 'text-gray-500' }} mb-1">Low Stock Items</p>
                        <h4 class="text-3xl font-black {{ $lowStockItemsCount > 0 ? 'text-red-700 animate-pulse' : 'text-gray-900' }}">
                            {{ $lowStockItemsCount }}
                        </h4>
                    </div>
                </div>

            </div>

            <!-- Two Column Layout for Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Recent Transactions (Spans 2 columns) -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h4 class="font-bold text-gray-800 text-lg flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Recent Sales
                        </h4>
                        <a href="{{ route('transactions.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaction ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($recentTransactions as $transaction)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $transaction->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                            #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                            ₱{{ number_format($transaction->total_amount, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                            <a href="{{ route('transactions.show', $transaction) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1.5 rounded font-semibold transition hover:bg-indigo-100">Details</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-400 text-sm">No recent transactions found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Immediate Action Required / Low Stock (Spans 1 column) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h4 class="font-bold text-gray-800 text-lg flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Needs Restock
                        </h4>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @forelse ($lowStockItems as $item)
                            <li class="p-6 hover:bg-red-50 transition cursor-default">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $item->item_name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">ID: {{ $item->id }} | ₱{{ number_format($item->price, 2) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-700 font-bold text-sm border border-red-200">
                                            {{ $item->quantity }}
                                        </span>
                                        <p class="text-[10px] text-red-500 uppercase tracking-widest font-bold mt-1">Left</p>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="p-10 text-center">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-500 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <p class="text-gray-500 font-medium">All items are well stocked!</p>
                            </li>
                        @endforelse
                    </ul>
                </div>

            </div>
            
        </div>
    </div>
</x-app-layout>
