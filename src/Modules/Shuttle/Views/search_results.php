<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Search Results' ?></title>
    <link href="<?= $baseUrl ?>/css/style.css" rel="stylesheet">
    <style> body { font-family: system-ui, -apple-system, sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen pb-20">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="p-2 -ml-2 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div class="text-center">
                <h1 class="font-bold text-gray-900"><?= htmlspecialchars($searchParams['origin']) ?> → <?= htmlspecialchars($searchParams['destination']) ?></h1>
                <p class="text-xs text-gray-500"><?= date('D, d M Y', strtotime($searchParams['date'])) ?> • <?= count($schedules) ?> Jadwal</p>
            </div>
            <div class="w-8"></div> <!-- Spacer -->
        </div>
    </header>

    <!-- Results List -->
    <main class="max-w-md mx-auto p-4 space-y-4">
        
        <?php if(empty($schedules)): ?>
            <div class="text-center py-10">
                <div class="text-6xl mb-4">🚐</div>
                <h3 class="text-lg font-bold text-gray-900">Tidak ada jadwal</h3>
                <p class="text-gray-500 text-sm">Coba cari tanggal atau rute lain.</p> 
                <a href="/" class="mt-4 inline-block text-blue-600 font-semibold text-sm">Ubah Pencarian</a>
            </div>
        <?php else: ?>
            <?php foreach($schedules as $schedule): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <div class="text-lg font-bold text-gray-900"><?= date('H:i', strtotime($schedule['departure_time'])) ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($schedule['origin']) ?></div>
                    </div>
                    <div class="text-xs text-gray-400 mt-2">
                        <?= floor($schedule['estimated_duration'] / 60) ?>h <?= $schedule['estimated_duration'] % 60 ?>m
                        <div class="border-t border-gray-200 w-10 my-1"></div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-gray-900"><?= date('H:i', strtotime($schedule['arrival_time'])) ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($schedule['destination']) ?></div>
                    </div>
                </div>

                <div class="flex justify-between items-center border-t border-gray-100 pt-4">
                    <div>
                        <div class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($schedule['vehicle_type']) ?></div>
                        <div class="text-xs text-gray-500 flex items-center">
                            <span class="w-2 h-2 rounded-full bg-green-500 mr-1"></span> 
                            Tersedia (<?= $schedule['capacity'] ?> Kursi)
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-blue-600 font-bold">IDR <?= number_format($schedule['price'], 0, ',', '.') ?></div>
                        <a href="/shuttle/book/<?= $schedule['id'] ?>" class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-semibold mt-1 inline-block">Pilih</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </main>

</body>
</html>
