<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Pembayaran' ?></title>
    <!-- Local CSS -->
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
    <!-- Local AlpineJS -->
    <script defer src="<?= $baseUrl ?>/js/alpine.js"></script>
    <style> body { font-family: system-ui, -apple-system, sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-center relative">
            <h1 class="font-bold text-gray-900">Pembayaran</h1>
        </div>
    </header>

    <main class="max-w-md mx-auto p-4 space-y-4">
        
        <!-- Success Banner -->
        <div class="bg-green-100 text-green-800 p-4 rounded-xl flex items-center">
            <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <div class="font-bold text-sm">Booking Berhasil!</div>
                <div class="text-xs">Selesaikan pembayaran dalam 15 menit.</div>
            </div>
        </div>

        <!-- Booking Code & Amount -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Kode Booking</div>
            <div class="text-3xl font-bold text-blue-600 tracking-wider mb-4"><?= $booking['booking_code'] ?></div>
            
            <div class="border-t border-dashed border-gray-200 my-4"></div>
            
            <div class="text-xs text-gray-500 uppercase tracking-widest mb-1">Total Pembayaran</div>
            <div class="text-2xl font-bold text-gray-900">IDR <?= number_format($booking['total_price'], 0, ',', '.') ?></div>
        </div>

        <!-- Payment Methods -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-100 font-bold text-sm text-gray-700">Metode Pembayaran</div>
            <div class="divide-y divide-gray-100">
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-bold text-gray-800">Bank Transfer</span>
                        <img src="<?= $baseUrl ?>/images/bca.svg" class="h-6 w-auto mr-3">
                    </div>
                    <div class="text-sm">BCA Virtual Account</div>
                </div>
                <div class="p-4 bg-gray-50 text-xs text-gray-500 font-mono">
                    8801 2345 6789 (Salin)
                    <div class="mt-2 text-gray-400 font-sans">A.N HAITOUR Travel Shuttle</div>
                </div>
            </div>
        </div>

        <a href="/shuttle/ticket/<?= $booking['id'] ?>" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg mt-6">
            Saya Sudah Bayar
        </a>

    </main>

</body>
</html>
