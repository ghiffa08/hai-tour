<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Manifest Trip' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style> 
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        } 
        #map { height: 100%; width: 100%; z-index: 1; }
        .leaflet-routing-container { display: none !important; }
        
        /* Custom scrollbar untuk tampilan mobile yang lebih bersih */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        /* Smooth transition untuk status card */
        .status-indicator { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="antialiased text-slate-900">

    <header class="bg-blue-600/95 backdrop-blur-md sticky top-0 z-[100] shadow-lg shadow-blue-900/10">
        <div class="max-w-md mx-auto flex items-center justify-between text-white px-5 py-4">
            <a href="/driver" class="w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white">
                <i class="fas fa-chevron-left"></i>
            </a>
            
            <div class="flex-grow text-center">
                <div class="font-extrabold text-lg tracking-tight">Trip #<?= $trip['id'] ?></div>
                <div class="text-[10px] text-blue-100 font-bold uppercase tracking-[0.1em] opacity-90 flex items-center justify-center gap-2 mt-0.5">
                    <span><?= htmlspecialchars($trip['origin']) ?></span>
                    <i class="fas fa-arrow-right text-[8px] opacity-50"></i>
                    <span><?= htmlspecialchars($trip['destination']) ?></span>
                </div>
            </div>
            
            <a href="/driver/inbox" class="w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white relative">
                <i class="fas fa-envelope"></i>
                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-blue-600"></span>
            </a>
        </div>
    </header>

    <main class="max-w-md mx-auto px-5 space-y-6 pt-6 pb-32">
        
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-900/5 border border-white overflow-hidden ring-1 ring-black/5">
            <div class="h-60 w-full relative">
                <div id="map"></div>
                <div class="absolute bottom-4 left-4 z-[10] bg-white/90 backdrop-blur px-3 py-1.5 rounded-full shadow-sm border border-white">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 bg-blue-500 animate-pulse rounded-full"></span>
                        Live Route
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center text-center relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-16 h-16 bg-blue-50 rounded-full opacity-50"></div>
                <div class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-2">Waktu Berangkat</div>
                <div class="font-black text-3xl text-slate-800 tracking-tighter leading-none mb-1">
                    <?= date('H:i', strtotime($trip['departure_time'])) ?>
                </div>
                <div class="text-[10px] text-blue-600 font-black bg-blue-50 px-2 py-0.5 rounded-md">WIB</div>
            </div>
            
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center text-center relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-16 h-16 bg-slate-50 rounded-full opacity-50"></div>
                <div class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-2">Unit Armada</div>
                <div class="font-black text-xl text-slate-800 tracking-tight leading-none truncate w-full px-2">
                    <?= htmlspecialchars($trip['plate_number']) ?>
                </div>
                <div class="text-[10px] text-slate-500 font-bold mt-2 flex items-center gap-1">
                    <i class="fas fa-bus-alt text-[8px]"></i> Toyota HiAce
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center px-2">
            <div>
                <h3 class="font-extrabold text-slate-900 text-xl tracking-tight">Daftar Penumpang</h3>
                <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wide">Total <?= count($passengers) ?> Kursi Terisi</div>
            </div>
            <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-400">
                <i class="fas fa-users text-sm"></i>
            </div>
        </div>

        <?php if(empty($passengers)): ?>
            <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-sm border border-dashed border-slate-200">
                <div class="text-slate-200 text-6xl mb-4"><i class="fas fa-user-clock"></i></div>
                <div class="text-slate-400 font-bold">Menunggu data penumpang...</div>
            </div>
        <?php else: ?>
            <div class="space-y-5">
                <?php foreach($passengers as $p): ?>
                    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden transition-all duration-300"
                         x-data="tripCard('<?= $p['pickup_status'] ?? 'pending' ?>')"
                         :data-status="status">
                        
                        <div class="absolute left-0 top-0 bottom-0 w-1.5 status-indicator"
                             :class="{
                                'bg-slate-100': status === 'pending',
                                'bg-emerald-500 shadow-[2px_0_8px_rgba(16,185,129,0.3)]': status === 'picked_up',
                                'bg-red-400': status === 'no_show'
                             }"></div>

                        <div class="p-5 pl-7">
                            <div class="flex items-center gap-4 mb-5">
                                <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white flex flex-col items-center justify-center shadow-lg shadow-slate-200">
                                    <span class="text-[8px] font-bold opacity-50 uppercase leading-none mb-1">Kursi</span>
                                    <span class="text-xl font-black leading-none"><?= $p['seat_number'] ?></span>
                                </div>
                                
                                <div class="min-w-0 flex-grow">
                                    <div class="font-bold text-slate-900 text-lg leading-none truncate mb-2">
                                        <?= htmlspecialchars($p['customer_name']) ?>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="text-[10px] font-mono font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg">
                                            #<?= $p['booking_code'] ?>
                                        </span>
                                        <?php if(($p['pickup_type'] ?? 'pool') === 'pickup'): ?>
                                            <span class="text-[10px] font-black text-orange-600 bg-orange-50 px-2 py-1 rounded-lg flex items-center gap-1 uppercase tracking-tighter">
                                                <i class="fas fa-map-pin text-[8px]"></i> Door-to-Door
                                            </span>
                                            <!-- Distance Indicator -->
                                            <span id="dist-<?= $p['id'] ?>" class="hidden text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-1 rounded-lg items-center gap-1 uppercase tracking-tighter transition-all">
                                                <i class="fas fa-location-arrow text-[8px]"></i> <span class="val"></span>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="h-px bg-slate-50 w-full mb-5"></div>

                            <div class="flex items-center justify-between gap-3">
                                <div class="flex gap-2">
                                    <a href="tel:<?= $p['customer_phone'] ?>" class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all active:scale-90 border border-indigo-100">
                                        <i class="fas fa-phone-alt text-lg"></i>
                                    </a>
                                    <a href="https://wa.me/<?= $p['customer_phone'] ?>" class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition-all active:scale-90 border border-green-100">
                                        <i class="fab fa-whatsapp text-xl"></i>
                                    </a>
                                    <a href="/shuttle/chat/room/<?= $p['id'] ?>" class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all active:scale-90 border border-blue-100">
                                        <i class="fas fa-comment-dots text-lg"></i>
                                    </a>
                                </div>

                                <button @click="toggleStatus(<?= $p['id'] ?>)"
                                        class="h-12 px-1 rounded-2xl flex items-center transition-all duration-500 relative flex-grow max-w-[160px] shadow-inner overflow-hidden"
                                        :class="status === 'picked_up' ? 'bg-emerald-500' : 'bg-slate-100 border border-slate-200'">
                                    
                                    <span class="absolute left-4 text-[10px] font-black text-white transition-all duration-300"
                                          :class="status === 'picked_up' ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-4'">
                                        SUDAH NAIK
                                    </span>

                                    <span class="absolute right-4 text-[10px] font-black text-slate-400 transition-all duration-300"
                                          :class="status === 'picked_up' ? 'opacity-0 translate-x-4' : 'opacity-100 translate-x-0'">
                                        BELUM NAIK
                                    </span>

                                    <div class="w-10 h-10 bg-white rounded-xl shadow-md transform transition-all duration-300 flex items-center justify-center absolute"
                                         :class="status === 'picked_up' ? 'translate-x-[calc(160px-3.1rem)]' : 'translate-x-0'">
                                        <i class="fas text-sm" 
                                           :class="status === 'picked_up' ? 'fa-check text-emerald-600' : 'fa-hand-paper text-slate-300'"></i>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <div class="fixed bottom-0 left-0 right-0 p-5 bg-gradient-to-t from-slate-50 via-slate-50 to-transparent z-[100] max-w-md mx-auto" id="actionPanel">
        <button onclick="startNavigation()" class="w-full bg-green-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-green-900/20 active:scale-95 transition-all flex items-center justify-center gap-3 hover:bg-green-500">
            <i class="fas fa-location-arrow text-white animate-pulse"></i>
            BERANGKAT!
        </button>
    </div>

    <!-- Navigation Overlay (Hidden by default) -->
    <div id="navInfo" class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-slate-900/90 text-white px-6 py-3 rounded-full text-sm font-bold shadow-lg z-[100] hidden backdrop-blur-md border border-slate-700">
        <div class="flex items-center gap-3">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            Mode Navigasi Aktif
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        // Setup Koordinat
        const originLat = <?= $originCoords['lat'] ?>; 
        const originLng = <?= $originCoords['lng'] ?>;
        const destLat = <?= $destCoords['lat'] ?>;   
        const destLng = <?= $destCoords['lng'] ?>;

        // Init Map (Rute Berkendara / OSM Standard)
        const map = L.map('map', { zoomControl: false });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        const pickups = [
            <?php foreach($passengers as $p): ?>
                <?php if(($p['pickup_type'] ?? 'pool') === 'pickup' && !empty($p['pickup_latitude']) && !empty($p['pickup_longitude'])): ?>
                {
                    id: <?= $p['id'] ?>,
                    lat: <?= $p['pickup_latitude'] ?>,
                    lng: <?= $p['pickup_longitude'] ?>,
                    name: "<?= htmlspecialchars($p['customer_name']) ?>"
                },
                <?php endif; ?>
            <?php endforeach; ?>
        ];
        
        let waypoints = [L.latLng(originLat, originLng)];
        pickups.forEach(p => waypoints.push(L.latLng(p.lat, p.lng)));
        waypoints.push(L.latLng(destLat, destLng));

        let routeCoordinates = [];

        const routingControl = L.Routing.control({
            waypoints: waypoints,
            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true,
            createMarker: function(i, wp, nWps) {
                let iconColor = (i === 0) ? '#10b981' : (i === nWps-1 ? '#ef4444' : '#2563eb');
                let marker = L.circleMarker(wp.latLng, {
                    radius: 8,
                    fillColor: iconColor,
                    color: "#fff",
                    weight: 3,
                    opacity: 1,
                    fillOpacity: 1
                });
                
                // Add Popup for Pickups
                if (i > 0 && i < nWps - 1) {
                    const pickupIdx = i - 1;
                    if(pickups[pickupIdx]) {
                        marker.bindPopup(`<div class='font-bold text-sm'>Jemput: ${pickups[pickupIdx].name}</div>`);
                    }
                } else if (i === 0) {
                     marker.bindPopup(`<div class='font-bold text-sm'>Start: <?= htmlspecialchars($trip['origin']) ?></div>`);
                } else {
                     marker.bindPopup(`<div class='font-bold text-sm'>End: <?= htmlspecialchars($trip['destination']) ?></div>`);
                }
                
                return marker;
            },
            lineOptions: {
                styles: [{color: '#2563eb', opacity: 0.8, weight: 6}]
            }
        }).addTo(map);

        // Capture Route for Simulation
        routingControl.on('routesfound', function(e) {
            const routes = e.routes;
            if (routes && routes.length > 0) {
                routeCoordinates = routes[0].coordinates;
                // console.log("Route Found with " + routeCoordinates.length + " points");
            }
        });

        // --- NAVIGATION LOGIC ---
        let watchId = null;
        let userMarker = null;
        let isSimulating = false;

        function startNavigation() {
            // UI Updates
            const btn = document.querySelector('#actionPanel button');
            const originalBtnText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghubungkan GPS...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');

            if (!navigator.geolocation) {
                startSimulation("Browser tidak support GPS");
                return;
            }

            // Strategi GPS: Coba High Accuracy -> Jika Gagal -> Coba Low Accuracy -> Jika Gagal -> Simulasi
            attemptGPS(true)
                .catch(() => {
                    console.warn("High Accuracy Failed. Retrying with Low Accuracy...");
                    btn.innerHTML = '<i class="fas fa-satellite-dish fa-spin"></i> Mencoba Sinyal Alternatif...';
                    return attemptGPS(false);
                })
                .catch((error) => {
                     console.error("All GPS attempts failed", error);
                     startSimulation("GPS Gagal (High & Low Accuracy).");
                });
        }

        function attemptGPS(useHighAccuracy) {
            return new Promise((resolve, reject) => {
                const options = {
                    enableHighAccuracy: useHighAccuracy,
                    timeout: 10000,   // 10 Detik
                    maximumAge: 10000 // Cache 10 Detik
                };

                // Kita gunakan getCurrentPosition dulu untuk "Lock" awal yang cepat
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        // Jika berhasil lock awal, langsung start watching
                        startWatching(options);
                        resolve();
                    },
                    (error) => {
                        reject(error);
                    },
                    options
                );
            });
        }

        function startWatching(options) {
             if (watchId) navigator.geolocation.clearWatch(watchId);
             
             watchId = navigator.geolocation.watchPosition(
                (position) => {
                    updateUserLocation(position.coords.latitude, position.coords.longitude, position.coords.heading);
                    
                    if(document.getElementById('actionPanel').classList.contains('translate-y-full') === false) {
                        lockNavUI();
                    }
                },
                (error) => {
                    console.warn("WatchPosition Error:", error);
                    // Jika watch error di tengah jalan, biarkan saja (mungkin hilang sinyal sebentar)
                    // Kecuali error fatal permission denied
                    if (error.code === error.PERMISSION_DENIED) {
                         alert("Izin Lokasi Dicabut. Navigasi Berhenti.");
                    }
                },
                options
            );
        }
        
        function updateUserLocation(lat, lng, heading = 0) {
            // 1. Update Marker User
            if (!userMarker) {
                const navIcon = L.divIcon({
                    className: 'nav-icon',
                    html: `<div style="
                        width: 28px; 
                        height: 28px; 
                        background: #0ea5e9; 
                        border: 3px solid white; 
                        border-radius: 50%; 
                        box-shadow: 0 0 15px rgba(14, 165, 233, 0.6);
                        position: relative;
                        transform: rotate(${heading}deg);
                        transition: transform 0.2s linear;
                        ">
                        <div style="
                            position: absolute;
                            top: -6px; left: 50%; transform: translateX(-50%);
                            border-left: 7px solid transparent;
                            border-right: 7px solid transparent;
                            border-bottom: 10px solid #0ea5e9;
                        "></div>
                        </div>`,
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });
                userMarker = L.marker([lat, lng], {icon: navIcon, zIndexOffset: 1000}).addTo(map);
            } else {
                userMarker.setLatLng([lat, lng]);
                // Update heading visually
                const iconDiv = userMarker.getElement().querySelector('div');
                if(iconDiv) {
                    iconDiv.style.transform = `rotate(${heading}deg)`;
                }
            }

            // 2. "Follow Me" Mode (Google Maps Style)
            map.setView([lat, lng], 18, { animate: true, duration: 0.5 }); 

            // 3. Update Distances
            updatePickupsDistance(lat, lng);
        }

        function updatePickupsDistance(lat, lng) {
            const currentPos = L.latLng(lat, lng);
            pickups.forEach(p => {
                const el = document.getElementById(`dist-${p.id}`);
                if(!el) return;

                // Check Status via DOM data attribute (managed by Alpine)
                const card = el.closest('[data-status]');
                const status = card ? card.dataset.status : 'pending';

                if (status === 'picked_up' || status === 'no_show') {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                    return;
                }

                // Calculate Distance
                const pickupPos = L.latLng(p.lat, p.lng);
                const distMeters = currentPos.distanceTo(pickupPos);
                
                let distText = "";
                if (distMeters < 100) {
                     distText = Math.round(distMeters) + " m";
                     el.classList.remove('text-blue-600', 'bg-blue-50');
                     el.classList.add('text-red-500', 'bg-red-50', 'animate-pulse'); // Alert color when close
                } else if (distMeters < 1000) {
                     distText = Math.round(distMeters) + " m";
                     el.classList.remove('text-red-500', 'bg-red-50', 'animate-pulse');
                     el.classList.add('text-blue-600', 'bg-blue-50');
                } else {
                     distText = (distMeters / 1000).toFixed(1) + " km";
                     el.classList.remove('text-red-500', 'bg-red-50', 'animate-pulse');
                     el.classList.add('text-blue-600', 'bg-blue-50');
                }

                el.querySelector('.val').innerText = distText;
                el.classList.remove('hidden');
                el.classList.add('flex');
            });
        }

        function lockNavUI() {
            document.getElementById('navInfo').classList.remove('hidden');
            document.getElementById('actionPanel').classList.add('translate-y-full', 'transition-transform', 'duration-500'); 
        }

        // --- SIMULATION MODE (FOR LOCALHOST TESTING) ---
        function startSimulation(reason) {
            console.log("Starting Simulation: " + reason);
            alert("Mode Simulasi Aktif: " + reason + "\nMobile akan mengikuti jalur rute.");
            
            lockNavUI();
            document.getElementById('navInfo').innerHTML = `<div class="flex items-center gap-3"><span class="animate-pulse w-3 h-3 bg-yellow-400 rounded-full"></span> Simulasi Jalur</div>`;

            let points = (routeCoordinates.length > 0) ? routeCoordinates : waypoints;
            let i = 0;
            const simSpeed = 50; // ms per tick

            const driveInterval = setInterval(() => {
                if (i >= points.length - 1) {
                    clearInterval(driveInterval);
                    alert("Tujuan Sampai!");
                    return;
                }

                // If using dense route coordinates (obj {lat, lng}), usage is direct
                // If using sparse waypoints (Leaflet LatLng), usage is similar
                const curr = points[i];
                const next = points[i+1];
                
                // Handling different object structures (Leaflet LatLng vs OSRM {lat, lng})
                const lat1 = curr.lat || curr.latitude;
                const lng1 = curr.lng || curr.longitude;
                const lat2 = next.lat || next.latitude;
                const lng2 = next.lng || next.longitude;

                // Calculate Heading
                const dy = lat2 - lat1;
                const dx = lng2 - lng1;
                const theta = Math.atan2(dx, dy); // Rads
                let heading = theta * 180 / Math.PI; // Deg
                if (heading < 0) heading += 360;

                updateUserLocation(lat1, lng1, heading);
                i++;

            }, simSpeed); 
        }

        // Alpine JS Logic
        document.addEventListener('alpine:init', () => {
            Alpine.data('tripCard', (initStatus) => ({
                status: initStatus,
                async toggleStatus(id) {
                    const oldStatus = this.status;
                    const newStatus = oldStatus === 'picked_up' ? 'pending' : 'picked_up';
                    this.status = newStatus;

                    try {
                        const formData = new FormData();
                        formData.append('status', newStatus);
                        await fetch(`/driver/updatePickupStatus/${id}`, { method: 'POST', body: formData });
                    } catch (e) {
                        this.status = oldStatus;
                        alert('Koneksi bermasalah');
                    }
                }
            }))
        });
    </script>
</body>
</html>