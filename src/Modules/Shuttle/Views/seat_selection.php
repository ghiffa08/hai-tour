<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Pilih Kursi' ?></title>
    <!-- Local CSS -->
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Local AlpineJS -->
    <script defer src="<?= $baseUrl ?>/js/alpine.js"></script>
    <style> 
        body { font-family: system-ui, -apple-system, sans-serif; } 
        .seat { transition: all 0.2s; }
        .seat.selected { @apply bg-green-500 text-white border-green-600 ring-2 ring-green-300; background-color: #10b981 !important; border-color: #059669 !important; color: white !important; }
        .seat.occupied { @apply bg-gray-400 text-white border-gray-400 cursor-not-allowed; background-color: #9ca3af !important; border-color: #9ca3af !important; color: white !important;}
        .seat.available { @apply bg-white text-gray-700 border-gray-200 hover:border-blue-600 hover:text-blue-600 hover:bg-blue-50; }
        #map { height: 300px; width: 100%; border-radius: 0.5rem; z-index: 0; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen pb-32" x-data="seatBooking()">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between">
            <a href="javascript:history.back()" class="p-2 -ml-2 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="font-bold text-gray-900">Isi Data & Pilih Kursi</h1>
            <div class="w-8"></div>
        </div>
    </header>

    <main class="max-w-md mx-auto p-4 space-y-6">
        
        <!-- Trip Info -->
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-2">
                <div class="font-bold text-lg text-gray-900"><?= date('H:i', strtotime($schedule['departure_time'])) ?></div>
                <div class="text-xs font-semibold bg-blue-100 text-blue-700 px-2 py-0.5 rounded"><?= htmlspecialchars($schedule['vehicle_type']) ?></div>
            </div>
            <div class="flex items-center text-sm text-gray-500 mb-1">
                <div class="w-2 h-2 bg-blue-600 rounded-full mr-2"></div>
                <?= htmlspecialchars($schedule['origin']) ?>
            </div>
            <div class="flex items-center text-sm text-gray-500">
                <div class="w-2 h-2 bg-gray-300 rounded-full mr-2"></div>
                <?= htmlspecialchars($schedule['destination']) ?>
            </div>
        </div>

        <!-- Passenger Data Form -->
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 space-y-3">
            <h3 class="font-bold text-gray-900">Data Pemesan</h3>
            
            <div>
                <label class="block text-xs text-gray-500 uppercase font-semibold mb-1">Nama Lengkap</label>
                <input type="text" x-model="form.name" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-sm p-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Budi Santoso">
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase font-semibold mb-1">Email</label>
                <input type="email" x-model="form.email" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-sm p-2 focus:ring-blue-500 focus:border-blue-500" placeholder="email@contoh.com">
            </div>
            <div>
                <label class="block text-xs text-gray-500 uppercase font-semibold mb-1">WhatsApp</label>
                <input type="tel" x-model="form.phone" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-sm p-2 focus:ring-blue-500 focus:border-blue-500" placeholder="08123456789">
            </div>
        </div>

        <!-- Pickup Location Toggle -->
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 space-y-3">
            <h3 class="font-bold text-gray-900">Lokasi Penjemputan</h3>
            
            <div class="flex space-x-2">
                <button @click="setPickupType('pool')" 
                    :class="pickupType === 'pool' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200'"
                    class="flex-1 py-2 px-3 rounded-lg border text-sm font-semibold transition-colors flex items-center justify-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Datang ke Pool
                </button>
                <button @click="setPickupType('pickup')"
                     :class="pickupType === 'pickup' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200'"
                     class="flex-1 py-2 px-3 rounded-lg border text-sm font-semibold transition-colors flex items-center justify-center">
                     <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Jemput Lokasi
                </button>
            </div>

            <div x-show="pickupType === 'pickup'" x-transition class="space-y-3">
                 <div class="text-xs text-blue-600 bg-blue-50 p-2 rounded">
                    <i class="fas fa-info-circle mr-1"></i> Geser pin merah untuk menandai lokasi penjemputan.
                 </div>
                 <div id="map"></div>
                 <div>
                    <label class="block text-xs text-gray-500 uppercase font-semibold mb-1">Alamat Penjemputan</label>
                    <textarea x-model="pickupAddress" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-sm p-2 focus:ring-blue-500 focus:border-blue-500" rows="2" placeholder="Detail alamat, patokan, dll..." readonly></textarea>
                </div>
            </div>
             <div x-show="pickupType === 'pool'" class="text-sm text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-200">
                Silakan datang ke Pool <b><?= htmlspecialchars($schedule['origin']) ?></b> paling lambat 15 menit sebelum keberangkatan.
            </div>
        </div>

        <!-- Seat Selection -->
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-4">Pilih Kursi</h3>
            
            <div class="flex justify-center space-x-4 text-xs text-gray-500 mb-6">
                <div class="flex items-center"><div class="w-4 h-4 border border-gray-200 rounded mr-1"></div> Tersedia</div>
                <div class="flex items-center"><div class="w-4 h-4 bg-green-500 rounded mr-1"></div> Dipilih</div>
                <div class="flex items-center"><div class="w-4 h-4 bg-gray-400 rounded mr-1"></div> Terisi</div>
            </div>

            <!-- Driver -->
            <div class="flex justify-end mb-6 pr-4">
                <div class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>

            <!-- Seat Layout Container -->
            <div id="seat-map-container" class="relative bg-gray-100 rounded-lg border border-gray-200 overflow-auto mx-auto" style="height: 550px; width: 100%; max-width: 360px;">
                <!-- Driver (Fixed) -->
                 <div class="absolute bg-gray-600 text-white rounded flex items-center justify-center text-xs font-bold" 
                      style="right: 20px; top: 20px; width: 40px; height: 40px; border: 2px solid #333;">
                     Sopir
                 </div>
                 
                <?php 
                    $layout = json_decode($schedule['seat_layout'] ?? '[]', true);
                    
                    if (!empty($layout) && is_array($layout)) {
                        foreach ($layout as $seat) {
                            $i = $seat['seat_number'];
                            // Backend X/Y are based on a wider canvas, we might need to scale it or just use it as is.
                            // Assuming backend editor was 100% width of a similar container.
                            // Backend Editor width ~ card-body width.
                            // Let's assume standard scaling or just use direct PX if similar size.
                            // Backend: gap 80px. 3 cols = ~240px + padding. 
                            // 350px container is enough.
                            
                            $isOccupied = in_array($i, $occupiedSeats);
                            ?>
                            <button 
                                @click="toggleSeat('<?= $i ?>', <?= $isOccupied ? 'true' : 'false' ?>)"
                                :class="{
                                    'selected ring-2 ring-green-300 bg-green-500 border-green-600 text-white': selectedSeats.includes('<?= $i ?>'),
                                    'occupied': <?= $isOccupied ? 'true' : 'false' ?>,
                                    'available': !selectedSeats.includes('<?= $i ?>') && !<?= $isOccupied ? 'true' : 'false' ?>
                                }"
                                class="seat absolute w-10 h-10 rounded flex items-center justify-center font-bold text-sm shadow-sm transition-all"
                                style="left: <?= $seat['x'] ?>px; top: <?= $seat['y'] ?>px;"
                                <?= $isOccupied ? 'disabled' : '' ?>
                            >
                                <?= $isOccupied ? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>' : $i ?>
                            </button>
                            <?php
                        }
                    } else {
                        // Fallback message
                        echo '<div class="flex items-center justify-center h-full text-gray-500">Layout belum diatur.</div>';
                    }
                ?>
            </div>
        </div>
    </main>

    <!-- Bottom Action Bar -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-40 max-w-md mx-auto">
        <div class="flex justify-between items-center mb-2">
            <div>
                <div class="text-xs text-gray-500">Total Harga</div>
                <div class="text-lg font-bold text-blue-600">IDR <span x-text="formatPrice(totalPrice)">0</span></div>
            </div>
            <div class="text-right text-xs text-gray-500">
                <span x-text="selectedSeats.length">0</span> Kursi dipilih
            </div>
        </div>
        <button 
            @click="submitBooking()" 
            :disabled="selectedSeats.length === 0 || !form.name || !form.email || !form.phone || (pickupType === 'pickup' && !pickupLat)"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl disabled:bg-gray-300 disabled:cursor-not-allowed transition transform active:scale-95"
        >
            Lanjut Pembayaran
        </button>
    </div>

    <script>
        function seatBooking() {
            return {
                basePrice: <?= $schedule['base_price'] ?>,
                selectedSeats: [],
                form: {
                    name: '<?= addslashes($_SESSION['user_name'] ?? '') ?>',
                    email: '<?= addslashes($_SESSION['user_email'] ?? '') ?>',
                    phone: ''
                },
                pickupType: 'pool', // 'pool' or 'pickup'
                pickupLat: null,
                pickupLng: null,
                pickupAddress: '',
                map: null,
                marker: null,

                init() {
                    // Watch for pickupType change to init map
                    this.$watch('pickupType', (value) => {
                        if (value === 'pickup') {
                            // Delay to allow x-show to render div
                            setTimeout(() => {
                                this.initMap();
                            }, 100);
                        }
                    });
                },

                initMap() {
                    if (this.map) return;
                    
                    // Default to Bandung center or schedule origin
                    const defaultLat = -6.9175;
                    const defaultLng = 107.6191;

                    this.map = L.map('map').setView([defaultLat, defaultLng], 13);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; HAITOUR'
                    }).addTo(this.map);

                    // Add draggable marker
                    this.marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(this.map);
                    
                    // Update variables on drag end
                    this.marker.on('dragend', (e) => {
                        const position = this.marker.getLatLng();
                        this.updateLocation(position.lat, position.lng);
                    });

                    // Update marker on map click
                    this.map.on('click', (e) => {
                        this.marker.setLatLng(e.latlng);
                        this.updateLocation(e.latlng.lat, e.latlng.lng);
                    });

                    // Initial Reverse Geocode
                    this.updateLocation(defaultLat, defaultLng);
                },

                async updateLocation(lat, lng) {
                    this.pickupLat = lat;
                    this.pickupLng = lng;
                    this.pickupAddress = 'Memuat alamat...';
                    
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                            headers: { 'User-Agent': 'HaitourApp/1.0' }
                        });
                        const data = await response.json();
                        this.pickupAddress = data.display_name || 'Alamat tidak ditemukan';
                    } catch (error) {
                        this.pickupAddress = 'Gagal memuat alamat. Gunakan pin sebagai patokan.';
                        console.error('Geocoding error:', error);
                    }
                },

                setPickupType(type) {
                    this.pickupType = type;
                },
                
                get totalPrice() {
                    return this.selectedSeats.length * this.basePrice;
                },

                toggleSeat(number, isOccupied) {
                    if (isOccupied) return;
                    
                    // Convert to string for consistent comparison
                    const seatStr = String(number);

                    if (this.selectedSeats.includes(seatStr)) {
                        this.selectedSeats = this.selectedSeats.filter(s => s !== seatStr);
                    } else {
                        // Max 5 seats maybe?
                        if(this.selectedSeats.length >= 5) {
                            alert('Maksimal 5 kursi per pemesanan.');
                            return;
                        }
                        this.selectedSeats.push(seatStr);
                    }
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                async submitBooking() {
                   if(this.selectedSeats.length === 0) return;
                   
                   // Prepare payload
                   const payload = {
                       schedule_id: <?= $schedule['id'] ?>,
                       seats: this.selectedSeats,
                       passenger: this.form,
                       pickup_type: this.pickupType,
                       pickup_latitude: this.pickupLat,
                       pickup_longitude: this.pickupLng,
                       pickup_address: this.pickupAddress
                   };

                   try {
                       const res = await fetch('/shuttle/processBooking', {
                           method: 'POST',
                           headers: { 'Content-Type': 'application/json' },
                           body: JSON.stringify(payload)
                       });
                       
                       const data = await res.json();
                       
                       if(data.success) {
                           window.location.href = `/shuttle/payment/${data.booking_id}`;
                       } else {
                           alert('Gagal memproses booking: ' + (data.message || 'Error unknown'));
                       }
                   } catch(e) {
                       console.error(e);
                       alert('Terjadi kesalahan koneksi.');
                   }
                }
            }
        }
    </script>
</body>
</html>
