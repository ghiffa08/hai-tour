<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Riwayat Perjalanan' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Header -->
    <header class="bg-blue-700 shadow-md sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/shuttle" class="text-white hover:text-blue-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-semibold">Kembali</span>
            </a>
            <h1 class="text-white font-bold text-lg">Riwayat Booking</h1>
            <div class="w-6"></div> <!-- Spacer -->
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-md mx-auto px-4 py-6 pb-24">
        
        <?php if(empty($bookings)): ?>
            <div class="text-center py-12">
                <div class="bg-blue-100 text-blue-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Belum Ada Perjalanan</h3>
                <p class="text-gray-500 mt-2">Anda belum melakukan pemesanan tiket shuttle.</p>
                <a href="/shuttle" class="inline-block mt-6 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Cari Tiket Sekarang</a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach($bookings as $b): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="text-xs text-blue-600 font-bold tracking-wide uppercase">Kode Booking</p>
                                <p class="text-lg font-bold text-gray-900"><?= $b['booking_code'] ?></p>
                            </div>
                            <?php if($b['status'] == 'confirmed' || $b['status'] == 'paid'): ?>
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-bold">Confirmed</span>
                            <?php elseif($b['status'] == 'cancelled'): ?>
                                <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-bold">Cancelled</span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full font-bold">Pending</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800"><?= $b['origin'] ?></p>
                            </div>
                            <div class="text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>
                            <div class="flex-1 text-right">
                                <p class="text-sm font-semibold text-gray-800"><?= $b['destination'] ?></p>
                            </div>
                        </div>

                        <div class="bg-blue-50 -mx-4 -mb-4 px-4 py-3 flex justify-between items-center">
                            <div>
                                <p class="text-xs text-gray-500">Berangkat</p>
                                <p class="text-sm font-bold text-blue-900"><?= date('d M Y, H:i', strtotime($b['departure_time'])) ?></p>
                            </div>
                            </div>
                        </div>

                        <!-- Action Buttons Row -->
                        <div class="px-4 pb-4 flex gap-3">
                            <a href="/shuttle/ticket/<?= $b['id'] ?>" class="flex-1 py-2 text-center border border-blue-600 text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition">
                                <i class="fas fa-ticket-alt mr-2"></i> Tiket
                            </a>
                            
                            <?php 
                                // Chat Driver Logic 
                                // Show checks: 
                                // 1. Pickup Type (Req)
                                // 2. Not Cancelled
                                // 3. Driver is Assigned (driver_name exists)
                                if(isset($b['pickup_type']) && $b['pickup_type'] === 'pickup' && $b['status'] !== 'cancelled' && !empty($b['driver_name'])): 
                            ?>
                                <a href="/shuttle/chat/room/<?= $b['id'] ?>" class="flex-1 py-2 text-center bg-green-500 text-white rounded-lg font-bold hover:bg-green-600 transition shadow-sm">
                                    <i class="fas fa-comments mr-2"></i> Chat Supir
                                </a>
                            <?php endif; ?>
                        </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- Bottom Nav (Optional, if used in main layout) -->
    
</body>
</html>
