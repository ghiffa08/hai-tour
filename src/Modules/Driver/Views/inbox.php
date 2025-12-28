<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Inbox' ?></title>
    <link href="/css/style.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-white shadow-sm sticky top-0 z-50 flex items-center p-4">
        <a href="/driver" class="mr-4 text-gray-600">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="font-bold text-gray-900 text-lg">Pesan Masuk</div>
    </header>

    <main class="max-w-md mx-auto p-4 space-y-3">
        <?php if(empty($chats)): ?>
            <div class="text-center py-10 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                <p>Belum ada pesan masuk.</p>
            </div>
        <?php else: ?>
            <?php foreach($chats as $chat): ?>
            <a href="/shuttle/chat/room/<?= $chat['booking_id'] ?>" class="block bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:bg-blue-50 transition relative">
                <?php if($chat['unread_count'] > 0): ?>
                    <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                        <?= $chat['unread_count'] ?>
                    </div>
                <?php endif; ?>
                
                <div class="flex justify-between items-start mb-1">
                    <h3 class="font-bold text-gray-900"><?= htmlspecialchars($chat['customer_name']) ?></h3>
                    <span class="text-xs text-gray-400"><?= date('H:i', strtotime($chat['last_message_time'])) ?></span>
                </div>
                <div class="text-xs text-blue-600 font-mono mb-2"><?= $chat['booking_code'] ?></div>
                <p class="text-sm text-gray-500 line-clamp-1">
                    <?= htmlspecialchars($chat['last_message']) ?>
                </p>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

</body>
</html>
