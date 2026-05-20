<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Transaction Receipt Details') }}
            </h2>
            <a href="{{ route('transactions.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to History
            </a>
        </div>
    </x-slot>

    <!-- Web Display Receipt (Beautiful UI) -->
    <div class="py-12 no-print">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
                <!-- Receipt Header -->
                <div class="p-8 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight mb-1">Receipt #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</h3>
                        <p class="text-sm text-gray-500 font-medium">{{ $transaction->created_at->format('l, F j, Y \a\t h:i A') }}</p>
                    </div>
                    <div class="mt-4 md:mt-0 text-right">
                        <p class="text-sm text-gray-500 uppercase tracking-widest font-bold mb-1">Total Paid</p>
                        <p class="text-3xl font-black text-indigo-700">₱{{ number_format($transaction->total_amount, 2) }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="p-8">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Items Purchased</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                    <th class="pb-3">Product Name</th>
                                    <th class="pb-3 text-center">Price</th>
                                    <th class="pb-3 text-center">Qty</th>
                                    <th class="pb-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($transaction->items as $item)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-4">
                                            <p class="font-bold text-gray-800">{{ $item->item_name }}</p>
                                            <p class="text-xs text-gray-400">ID: {{ $item->item_id }}</p>
                                        </td>
                                        <td class="py-4 text-center text-gray-600 font-medium">₱{{ number_format($item->price, 2) }}</td>
                                        <td class="py-4 text-center">
                                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-bold">x{{ $item->quantity }}</span>
                                        </td>
                                        <td class="py-4 text-right font-bold text-gray-900">₱{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="pt-6 text-right text-gray-500 font-bold uppercase tracking-wider text-sm pr-4">Grand Total</td>
                                    <td class="pt-6 text-right font-black text-2xl text-indigo-700">₱{{ number_format($transaction->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <!-- Print Button -->
                <div class="bg-gray-50 p-4 border-t border-gray-100 flex justify-end">
                    <button onclick="window.print()" class="flex items-center bg-indigo-600 text-white hover:bg-indigo-700 font-bold py-2 px-6 rounded-lg transition shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        PRINT THERMAL RECEIPT
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Thermal Receipt (Only visible on Print) -->
    <div id="print-receipt" class="hidden">
        <div class="receipt-header">
            <h2>INVENTORY POS</h2>
            <p>123 Main Street</p>
            <p>City, Philippines</p>
            <p>================================</p>
            <p style="text-align: left;">Receipt : #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p style="text-align: left;">Date    : {{ $transaction->created_at->format('Y-m-d H:i') }}</p>
            <p>================================</p>
        </div>
        
        <table class="receipt-table">
            <thead>
                <tr>
                    <th style="text-align: left;">ITEM</th>
                    <th>QTY</th>
                    <th>PRICE</th>
                    <th style="text-align: right;">AMT</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                <tr>
                    <td style="text-align: left;">{{ Str::limit($item->item_name, 12) }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: center;">{{ number_format($item->price, 2) }}</td>
                    <td style="text-align: right;">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="receipt-footer">
            <p>--------------------------------</p>
            <div class="totals">
                <span>TOTAL:</span>
                <span>₱{{ number_format($transaction->total_amount, 2) }}</span>
            </div>
            <p>--------------------------------</p>
            <p style="margin-top: 15px;">Thank you for your purchase!</p>
            <p>Please come again.</p>
        </div>
    </div>

    <style>
        /* Base hidden state for the thermal receipt on screens */
        #print-receipt {
            display: none;
        }

        @media print {
            /* Hide EVERYTHING by default */
            body * {
                visibility: hidden;
            }
            .no-print {
                display: none !important;
            }
            
            /* Setup the page specifically for 80mm POS Thermal Printer */
            @page {
                size: 80mm auto;
                margin: 0;
            }

            /* Unhide ONLY the print receipt */
            #print-receipt, #print-receipt * {
                visibility: visible;
            }

            /* Style the thermal receipt layout */
            #print-receipt {
                display: block;
                position: absolute;
                left: 0;
                top: 0;
                width: 75mm; /* slightly less than 80mm to account for printer margins */
                padding: 2mm;
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                line-height: 1.2;
                color: #000;
                background: #fff;
            }

            .receipt-header h2 {
                font-size: 18px;
                font-weight: bold;
                margin: 0 0 5px 0;
                text-align: center;
                text-transform: uppercase;
            }

            .receipt-header p {
                margin: 3px 0;
                text-align: center;
                font-size: 12px;
            }

            .receipt-table {
                width: 100%;
                margin: 10px 0;
                border-collapse: collapse;
            }

            .receipt-table th {
                border-bottom: 1px dashed #000;
                padding-bottom: 5px;
                margin-bottom: 5px;
                font-size: 11px;
            }

            .receipt-table td {
                padding: 4px 0;
                vertical-align: top;
                font-size: 11px;
            }

            .receipt-footer {
                margin-top: 10px;
            }
            
            .receipt-footer p {
                margin: 3px 0;
                text-align: center;
            }
            
            .totals {
                display: flex;
                justify-content: space-between;
                font-weight: bold;
                font-size: 14px;
                margin: 5px 0;
            }
        }
    </style>
</x-app-layout>
