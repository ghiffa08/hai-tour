<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'E-Ticket' ?></title>
    <!-- Local CSS -->
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
    <!-- Local AlpineJS -->
    <script defer src="<?= $baseUrl ?>/js/alpine.js"></script>
    <style> 
        body { font-family: system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-blue-600 text-gray-800 min-h-screen p-4 flex flex-col justify-center">

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-sm mx-auto w-full relative">
        <!-- Punch holes visual -->
        <div class="absolute -left-3 top-2/3 w-6 h-6 rounded-full bg-blue-600"></div>
        <div class="absolute -right-3 top-2/3 w-6 h-6 rounded-full bg-blue-600"></div>

        <div class="bg-blue-500 p-4 text-center text-white">
            <h1 class="font-bold text-lg tracking-widest">HAITOUR</h1>
            <div class="text-xs opacity-75">Boarding Pass</div>
        </div>

        <div class="p-6">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <div class="text-xs text-gray-400">Asal</div>
                    <div class="font-bold text-xl"><?= htmlspecialchars($booking['schedule']['origin']) ?></div>
                </div>
                <div class="mb-1 text-gray-300">✈</div> <!-- Bus icon replacement -->
                <div class="text-right">
                    <div class="text-xs text-gray-400">Tujuan</div>
                    <div class="font-bold text-xl"><?= htmlspecialchars($booking['schedule']['destination']) ?></div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <div class="text-xs text-gray-400">Tanggal</div>
                    <div class="font-bold text-sm"><?= date('d M Y', strtotime($booking['schedule']['departure_time'])) ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-400">Jam</div>
                    <div class="font-bold text-sm"><?= date('H:i', strtotime($booking['schedule']['departure_time'])) ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-400">Kursi</div>
                    <div class="font-bold text-sm"><?= implode(', ', $booking['seats']) ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-400">Plat Nomor</div>
                    <div class="font-bold text-sm"><?= htmlspecialchars($booking['schedule']['vehicle_type']) ?></div>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 my-6"></div>

            <div class="text-center">
                <div class="bg-gray-900 p-2 inline-block rounded-lg mb-2">
                     <div id="qrcode" class="bg-white p-2 rounded"></div>
                </div>
                <div class="font-mono font-bold text-lg tracking-widest text-gray-600"><?= $booking['booking_code'] ?></div>
            </div>
        </div>

        <div class="bg-gray-50 p-4 text-center text-xs text-gray-400 border-t border-gray-100">
            Tunjukkan tiket ini kepada pengemudi.
        </div>
    </div>
    
    <div class="text-center mt-6">
        <a href="/" class="text-white text-sm font-semibold opacity-80 hover:opacity-100">Kembali ke Beranda</a>
    </div>

    <script src="<?= $baseUrl ?>/js/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "<?= $booking['booking_code'] ?>",
            width: 128,
            height: 128
        });
    </script>

</body>
</html>
