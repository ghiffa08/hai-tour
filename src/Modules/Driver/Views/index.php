<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Driver Console' ?></title>
    <!-- Local CSS with cache bust -->
    <link href="<?= $baseUrl ?>/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <style> 
        body { font-family: system-ui, -apple-system, sans-serif; } 
        .header-bg { background-color: #1d4ed8; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col font-sans">

    <!-- Header Area -->
    <div class="header-bg pb-24 rounded-b-[2rem] shadow-lg relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-10 -mt-10 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-8 -mb-8 pointer-events-none"></div>

        <!-- Top Bar -->
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between text-white relative z-50">
            <div class="font-bold text-lg flex items-center gap-2">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center border border-white/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                Driver Panel
            </div>
            
            <div class="flex items-center gap-3">
                <a href="/driver/inbox" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition backdrop-blur-sm border border-white/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Inbox
                </a>
                <a href="/auth/logout" class="text-white/80 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="max-w-md mx-auto px-4 mt-6 relative z-10 text-white">
            <h1 class="text-2xl font-bold">Halo, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Driver') ?>!</h1>
            <p class="text-blue-100 text-sm mt-1 opacity-90">Siap mengantar penumpang hari ini?</p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow max-w-md mx-auto w-full px-4 -mt-20 relative z-30 mb-20 space-y-4">

        <!-- Today's Trips Header -->
        <div class="flex items-center justify-between px-2 text-white/90 mb-3">
            <h2 class="font-bold text-sm uppercase tracking-wider opacity-90 shadow-black/50 drop-shadow-md">Jadwal Hari Ini</h2>
            <span class="text-xs font-bold bg-white/20 px-2 py-1 rounded backdrop-blur-md border border-white/20 shadow-sm"><?= date('d M Y') ?></span>
        </div>

        <?php if (empty($trips)): ?>
            <div class="bg-white rounded-2xl shadow-lg p-8 text-center border border-gray-100">
                <div class="bg-blue-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="font-bold text-gray-800 text-lg">Tidak ada jadwal</h3>
                <p class="text-sm text-gray-500 mt-2">Anda belum memiliki jadwal perjalanan hari ini.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($trips as $trip): ?>
                    <a href="/driver/trip/<?= $trip['id'] ?>" class="block bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1 border border-gray-100 group">
                        <!-- Card Header -->
                        <div class="bg-blue-600 p-4 flex justify-between items-center text-white relative overflow-hidden">
                            <div class="absolute inset-0 bg-white opacity-5 group-hover:opacity-10 transition"></div>
                            
                            <div class="z-10 relative">
                                <div class="text-[10px] font-bold opacity-80 uppercase tracking-wider">Keberangkatan</div>
                                <div class="text-2xl font-bold"><?= date('H:i', strtotime($trip['departure_time'])) ?></div>
                            </div>
                            <div class="text-right z-10">
                                <span class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-lg text-xs font-bold border border-white/10 shadow-sm block">
                                    Trip #<?= $trip['id'] ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="p-5">
                            <!-- Route Info -->
                            <div class="flex items-center gap-4 mb-4">
                                <div class="flex flex-col items-center gap-1 h-full pt-1">
                                    <div class="w-3 h-3 rounded-full bg-blue-500 ring-4 ring-blue-50"></div>
                                    <div class="w-0.5 h-10 bg-gray-200 border-l border-dashed border-gray-300"></div>
                                    <div class="w-3 h-3 rounded-full bg-orange-500 ring-4 ring-orange-50"></div>
                                </div>
                                <div class="flex-grow space-y-3">
                                    <div>
                                        <div class="text-xs text-gray-400 font-medium uppercase tracking-wide">Dari</div>
                                        <div class="font-bold text-gray-800 text-base leading-tight"><?= htmlspecialchars($trip['origin']) ?></div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-400 font-medium uppercase tracking-wide">Ke</div>
                                        <div class="font-bold text-gray-800 text-base leading-tight"><?= htmlspecialchars($trip['destination']) ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vehicle & Stats -->
                            <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-400 font-bold uppercase">Kendaraan</div>
                                        <div class="text-sm font-bold text-gray-700"><?= htmlspecialchars($trip['plate_number']) ?></div>
                                    </div>
                                </div>
                                <div class="text-blue-600 text-sm font-bold flex items-center gap-1 group-hover:translate-x-1 transition">
                                    Buka Manifest
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>
