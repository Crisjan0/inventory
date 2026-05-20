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
                                    <p class="text-indigo-900 font-bold text-lg" x-text="scannedItemData?.name"></p>
                                    <p class="text-indigo-600 font-medium">₱<span x-text="parseFloat(scannedItemData?.price || 0).toFixed(2)"></span> each</p>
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
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-full flex flex-col min-h-[500px]">
                        <div class="p-6 bg-gray-900 text-white rounded-t-lg flex justify-between items-center">
                            <h3 class="text-xl font-bold tracking-wider flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                RECEIPT
                            </h3>
                            <span class="text-sm font-medium bg-gray-800 px-3 py-1 rounded-full text-indigo-300" x-text="scannedItems.length + ' Items'"></span>
                        </div>
                        
                        <div class="p-6 flex-1 bg-gray-50 overflow-y-auto max-h-[500px]">
                            <template x-if="scannedItems.length === 0">
                                <div class="text-center py-12 text-gray-400 flex flex-col items-center h-full justify-center">
                                    <svg class="w-16 h-16 mb-4 opacity-30 text-indigo-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <p class="font-medium text-gray-500">No items scanned yet.</p>
                                    <p class="text-sm mt-1">Scan a QR code to start building your receipt.</p>
                                </div>
                            </template>
                            
                            <ul class="space-y-3">
                                <template x-for="(item, index) in scannedItems" :key="index">
                                    <li class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center transform transition duration-300 hover:-translate-y-1 hover:shadow-md">
                                        <div>
                                            <p class="font-bold text-gray-800 text-lg">
                                                <span x-text="item.name"></span> 
                                                <span class="text-sm font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded ml-2 border border-indigo-100">x<span x-text="item.purchase_quantity"></span></span>
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">ID: <span x-text="item.id"></span> | Stock Left: <span x-text="item.remaining_quantity"></span></p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-gray-900 text-lg">₱<span x-text="parseFloat(item.subtotal).toFixed(2)"></span></p>
                                            <p class="text-xs text-gray-400 font-medium">@ ₱<span x-text="parseFloat(item.price).toFixed(2)"></span> ea</p>
                                        </div>
                                    </li>
                                </template>
                            </ul>
                        </div>
                        
                        <!-- Total Area -->
                        <div class="p-6 bg-white border-t border-gray-200">
                            <div class="flex justify-between items-end mb-6">
                                <span class="text-gray-500 font-bold text-sm tracking-widest uppercase">Total Amount</span>
                                <span class="text-4xl font-black text-indigo-700 leading-none">₱<span x-text="totalAmount.toFixed(2)"></span></span>
                            </div>
                            <button @click="clearReceipt()" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-lg transition duration-200 uppercase tracking-widest text-sm flex justify-center items-center">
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
                        let itemData = JSON.parse(decodedText);
                        
                        if(!itemData.id) {
                            throw new Error("Invalid QR data");
                        }
                        
                        // Show inline form instead of modal
                        this.scannedItemData = itemData;
                        this.quantityInput = 1;
                        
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

                    let processingId = this.scannedItemData.id;
                    this.scannedItemData = null; // hide form immediately

                    // Send to backend
                    fetch('{{ route('scanner.scan') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            id: processingId,
                            quantity: this.quantityInput
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.scannedItems.unshift(data.item); 
                            this.showStatus(data.item.purchase_quantity + 'x ' + data.item.name + ' added!', 'success');
                            
                            setTimeout(() => {
                                if(this.isScanning) this.html5QrCode.resume();
                                this.isProcessing = false;
                            }, 500);
                        } else {
                            this.showStatus(data.message, 'error');
                            setTimeout(() => {
                                if(this.isScanning) this.html5QrCode.resume();
                                this.isProcessing = false;
                            }, 2500);
                        }
                    })
                    .catch(error => {
                        this.showStatus('Error communicating with server', 'error');
                        setTimeout(() => {
                            if(this.isScanning) this.html5QrCode.resume();
                            this.isProcessing = false;
                        }, 2000);
                    });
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
