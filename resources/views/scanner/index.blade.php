<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Item Scanner & Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="scannerApp()" x-cloak>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">
                
                <!-- Left Side: Scanner & Action Area -->
                <div class="w-full lg:w-1/2 flex flex-col gap-6">
                    
                    <!-- Scanner Box -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                Scan Item QR Code
                            </h3>
                            
                            <div class="relative">
                                <div id="reader" class="w-full rounded-lg overflow-hidden border-2 border-indigo-100 bg-gray-50" :class="{'opacity-50 pointer-events-none': scannedItemData}"></div>
                                
                                <!-- Camera Paused Overlay (Optional visual cue) -->
                                <div x-show="scannedItemData" class="absolute inset-0 flex items-center justify-center">
                                    <span class="bg-black bg-opacity-70 text-white px-4 py-2 rounded font-bold tracking-wide">CAMERA PAUSED</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 flex justify-center">
                                <button id="startButton" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition duration-150 shadow-md mr-2" @click="startScanner()">
                                    Start Camera
                                </button>
                                <button id="stopButton" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition duration-150 shadow-md hidden" @click="stopScanner()">
                                    Stop Camera
                                </button>
                            </div>
                            
                            <!-- Status Message -->
                            <div x-show="statusMessage" class="mt-4 p-3 rounded-md text-sm font-medium transition-all" 
                                 :class="{'bg-green-100 text-green-800 border border-green-200': statusType === 'success', 'bg-red-100 text-red-800 border border-red-200': statusType === 'error'}">
                                <span x-text="statusMessage"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity Input Box (Appears below scanner) -->
                    <div x-show="scannedItemData" x-transition.opacity.duration.300ms class="bg-white overflow-hidden shadow-md sm:rounded-lg border-t-4 border-indigo-600" style="display: none;">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-900">Add to Receipt</h3>
                                <button @click="cancelQuantity()" class="text-gray-400 hover:text-red-500 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            
                            <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100 mb-4 flex justify-between items-center">
                                <div>
                                    <p class="text-indigo-900 font-bold text-lg" x-text="scannedItemData?.item_name || scannedItemData?.name"></p>
                                    <p class="text-indigo-600 font-medium mb-1">₱<span x-text="parseFloat(scannedItemData?.price || 0).toFixed(2)"></span> each</p>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold mt-1" :class="(scannedItemData?.quantity - quantityInput) > 10 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                        Available Stock: <span x-text="scannedItemData?.quantity - quantityInput"></span>
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm text-indigo-400 font-semibold block mb-1">Subtotal</span>
                                    <span class="text-xl font-black text-indigo-700">₱<span x-text="(parseFloat(scannedItemData?.price || 0) * quantityInput).toFixed(2)"></span></span>
                                </div>
                            </div>
                            
                            <div class="mb-5">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Quantity</label>
                                <div class="flex items-center">
                                    <button type="button" @click="quantityInput > 1 ? quantityInput-- : null" class="w-12 h-12 bg-gray-100 border border-gray-300 rounded-l-lg hover:bg-gray-200 flex items-center justify-center text-gray-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    <input type="number" x-model.number="quantityInput" min="1" class="w-full h-12 border-y border-x-0 border-gray-300 text-center focus:ring-0 focus:border-gray-300 text-xl font-bold px-3 py-2" @keydown.enter="confirmQuantity()">
                                    <button type="button" @click="quantityInput++" class="w-12 h-12 bg-gray-100 border border-gray-300 rounded-r-lg hover:bg-gray-200 flex items-center justify-center text-gray-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <button @click="confirmQuantity()" class="w-full py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-bold transition shadow-sm uppercase tracking-wider flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Add to Receipt
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Receipt / Scanned Items Section -->
                <div class="w-full lg:w-1/2">
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl h-full flex flex-col min-h-[500px]">
                        
                        <!-- Receipt Header -->
                        <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center rounded-t-xl">
                            <div>
                                <h3 class="text-2xl font-black text-gray-900 tracking-tight mb-1">Current Receipt</h3>
                                <p class="text-sm text-gray-500 font-medium"><span x-text="scannedItems.length"></span> Items Scanned</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500 uppercase tracking-widest font-bold mb-1">Total Amount</p>
                                <p class="text-3xl font-black text-indigo-700">₱<span x-text="totalAmount.toFixed(2)"></span></p>
                            </div>
                        </div>
                        
                        <div class="p-6 flex-1 bg-white overflow-y-auto max-h-[500px]">
                            <template x-if="scannedItems.length === 0">
                                <div class="text-center py-12 text-gray-400 flex flex-col items-center h-full justify-center">
                                    <svg class="w-16 h-16 mb-4 opacity-30 text-indigo-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <p class="font-medium text-gray-500">No items scanned yet.</p>
                                    <p class="text-sm mt-1">Scan a QR code to start building your receipt.</p>
                                </div>
                            </template>
                            
                            <div x-show="scannedItems.length > 0">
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
                                            <template x-for="(item, index) in scannedItems" :key="index">
                                                <tr class="hover:bg-gray-50 transition">
                                                    <td class="py-4">
                                                        <p class="font-bold text-gray-800" x-text="item.item_name || item.name"></p>
                                                    </td>
                                                    <td class="py-4 text-center text-gray-600 font-medium">₱<span x-text="parseFloat(item.price).toFixed(2)"></span></td>
                                                    <td class="py-4 text-center">
                                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-bold">x<span x-text="item.purchase_quantity"></span></span>
                                                    </td>
                                                    <td class="py-4 text-right font-bold text-gray-900">₱<span x-text="parseFloat(item.subtotal).toFixed(2)"></span></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total Area -->
                        <div class="p-6 bg-gray-50 border-t border-gray-100 flex flex-col justify-end rounded-b-xl">
                            <div class="flex justify-between items-center mb-6">
                                <span class="text-gray-500 font-bold text-sm tracking-widest uppercase">Grand Total</span>
                                <span class="text-3xl font-black text-indigo-700 leading-none">₱<span x-text="totalAmount.toFixed(2)"></span></span>
                            </div>
                            <button @click="clearReceipt()" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-lg transition duration-200 uppercase tracking-widest text-sm flex justify-center items-center shadow-md">
                                Complete Transaction
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- HTML5 QR Code Library -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <!-- Alpine.js logic -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('scannerApp', () => ({
                html5QrCode: null,
                isScanning: false,
                scannedItems: [],
                statusMessage: '',
                statusType: '',
                isProcessing: false,
                
                // Form state (replaced modal)
                scannedItemData: null,
                quantityInput: 1,
                
                get totalAmount() {
                    return this.scannedItems.reduce((total, item) => total + parseFloat(item.subtotal), 0);
                },

                init() {
                    this.html5QrCode = new Html5Qrcode("reader");
                },

                startScanner() {
                    document.getElementById('startButton').classList.add('hidden');
                    document.getElementById('stopButton').classList.remove('hidden');
                    
                    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                    
                    this.html5QrCode.start({ facingMode: "environment" }, config, this.onScanSuccess.bind(this))
                        .then(() => {
                            this.isScanning = true;
                        })
                        .catch(err => {
                            this.showStatus('Camera access error: ' + err, 'error');
                            this.resetButtons();
                        });
                },

                stopScanner() {
                    if (this.isScanning) {
                        this.html5QrCode.stop().then(() => {
                            this.isScanning = false;
                            this.resetButtons();
                        }).catch(err => {
                            console.error("Failed to stop scanner", err);
                        });
                    }
                },
                
                resetButtons() {
                    document.getElementById('startButton').classList.remove('hidden');
                    document.getElementById('stopButton').classList.add('hidden');
                },

                onScanSuccess(decodedText, decodedResult) {
                    if (this.isProcessing || this.scannedItemData) return; 
                    
                    this.isProcessing = true;
                    this.html5QrCode.pause();
                    
                    try {
                        let qrData = JSON.parse(decodedText);
                        
                        if(!qrData.id) {
                            throw new Error("Invalid QR data");
                        }

                        // Fetch real-time item data to get the current stock
                        fetch(`/api/items/${qrData.id}`)
                            .then(res => {
                                if(!res.ok) throw new Error("Item not found");
                                return res.json();
                            })
                            .then(itemData => {
                                this.scannedItemData = itemData;
                                this.quantityInput = 1;
                            })
                            .catch(err => {
                                this.showStatus('Item not found in database', 'error');
                                setTimeout(() => {
                                    if(this.isScanning) this.html5QrCode.resume();
                                    this.isProcessing = false;
                                }, 2000);
                            });
                        
                    } catch(e) {
                        this.showStatus('Invalid QR format', 'error');
                        setTimeout(() => {
                            if(this.isScanning) this.html5QrCode.resume();
                            this.isProcessing = false;
                        }, 2000);
                    }
                },
                
                cancelQuantity() {
                    this.scannedItemData = null;
                    if(this.isScanning) this.html5QrCode.resume();
                    this.isProcessing = false;
                },
                
                confirmQuantity() {
                    if (this.quantityInput < 1 || !Number.isInteger(Number(this.quantityInput))) {
                        alert("Quantity must be a valid number of at least 1");
                        return;
                    }
                    
                    if (this.quantityInput > this.scannedItemData.quantity) {
                        this.showStatus('Not enough stock! Only ' + this.scannedItemData.quantity + ' left.', 'error');
                        setTimeout(() => {
                            if(this.isScanning) this.html5QrCode.resume();
                            this.isProcessing = false;
                        }, 2500);
                        this.scannedItemData = null;
                        return;
                    }

                    let existingItemIndex = this.scannedItems.findIndex(item => item.id === this.scannedItemData.id);
                    
                    if (existingItemIndex !== -1) {
                        let currentQty = this.scannedItems[existingItemIndex].purchase_quantity;
                        let newQty = currentQty + this.quantityInput;
                        
                        if (newQty > this.scannedItemData.quantity) {
                            this.showStatus('Not enough stock! Only ' + (this.scannedItemData.quantity - currentQty) + ' left to add.', 'error');
                            setTimeout(() => {
                                if(this.isScanning) this.html5QrCode.resume();
                                this.isProcessing = false;
                            }, 2500);
                            this.scannedItemData = null;
                            return;
                        }
                        
                        this.scannedItems[existingItemIndex].purchase_quantity = newQty;
                        this.scannedItems[existingItemIndex].subtotal = this.scannedItemData.price * newQty;
                        this.showStatus(this.quantityInput + 'x ' + (this.scannedItemData.item_name || this.scannedItemData.name) + ' added! Total: ' + newQty, 'success');
                    } else {
                        // Add purchase calculations to the new item
                        this.scannedItemData.purchase_quantity = this.quantityInput;
                        this.scannedItemData.subtotal = this.scannedItemData.price * this.quantityInput;
                        this.scannedItems.unshift(this.scannedItemData); 
                        this.showStatus(this.scannedItemData.purchase_quantity + 'x ' + (this.scannedItemData.item_name || this.scannedItemData.name) + ' added!', 'success');
                    }
                    
                    this.scannedItemData = null; // hide form immediately

                    setTimeout(() => {
                        // Important: some devices need a slight delay before resuming
                        if(this.isScanning) {
                            try {
                                this.html5QrCode.resume();
                            } catch(e) {
                                console.error('Resume error', e);
                            }
                        }
                        this.isProcessing = false;
                    }, 500);
                },

                showStatus(msg, type) {
                    this.statusMessage = msg;
                    this.statusType = type;
                    
                    if (type === 'success') {
                        setTimeout(() => {
                            if (this.statusMessage === msg) {
                                this.statusMessage = '';
                            }
                        }, 3000);
                    }
                },
                
                clearReceipt() {
                    if(this.scannedItems.length === 0) {
                        this.showStatus('Receipt is already empty.', 'error');
                        return;
                    }
                    if(confirm('Are you sure you want to finish this transaction?')) {
                        fetch('{{ route('scanner.checkout') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ 
                                items: this.scannedItems,
                                total_amount: this.totalAmount
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                this.scannedItems = [];
                                this.showStatus('Transaction completed and saved to database!', 'success');
                            } else {
                                this.showStatus(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            this.showStatus('Error saving transaction', 'error');
                        });
                    }
                }
            }));
        });
    </script>
</x-app-layout>
