<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Inbox' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Montserrat', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Header -->
    <header class="bg-blue-700 shadow-md sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/shuttle" class="text-white hover:text-blue-100 flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span class="font-semibold">Kembali</span>
            </a>
            <h1 class="text-white font-bold text-lg">Inbox</h1>
            <div class="w-6"></div> 
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-6">
        <?php if(empty($chats)): ?>
            <div class="text-center py-12 text-gray-400">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-inbox text-3xl text-gray-300"></i>
                </div>
                <h3 class="text-base font-bold text-gray-700">Belum ada pesan</h3>
                <p class="text-sm mt-1">Percakapan dengan supir akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach($chats as $chat): ?>
                <a href="/shuttle/chat/room/<?= $chat['booking_id'] ?>" class="block bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:shadow-md transition relative">
                    <?php if($chat['unread_count'] > 0): ?>
                        <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                            <?= $chat['unread_count'] ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="font-bold text-gray-900"><?= htmlspecialchars($chat['driver_name'] ?? 'Driver') ?></h3>
                        <span class="text-xs text-gray-400"><?= date('H:i', strtotime($chat['last_message_time'])) ?></span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-blue-600 font-medium mb-2">
                        <span><?= $chat['booking_code'] ?></span>
                        <span>•</span>
                        <span><?= $chat['vehicle_type'] ?></span>
                    </div>
                    <p class="text-sm text-gray-500 line-clamp-1">
                        <?= htmlspecialchars($chat['last_message']) ?>
                    </p>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
