<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Chat' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- PeerJS for WebRTC -->
    <script src="https://unpkg.com/peerjs@1.4.7/dist/peerjs.min.js"></script>
    
    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Call Overlay Styles */
        .call-overlay { background: rgba(0,0,0,0.9); backdrop-filter: blur(8px); }
        .pulse-ring { animation: ripple 1.5s linear infinite; }
        @keyframes ripple {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 30px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
    </style>
</head>
<body class="bg-gray-100 h-screen flex flex-col" x-data="chatRoom(<?= $booking['id'] ?>)">

    <!-- Header -->
    <header class="bg-blue-700 text-white shadow-md p-4 flex items-center justify-between z-10">
        <div class="flex items-center">
            <a href="/driver/trip/<?= $booking['id'] ?>" class="mr-3 p-2 -ml-2 rounded-full hover:bg-blue-600 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-bold text-lg line-clamp-1">
                    <?php 
                        $isDriver = (isset($booking['driver_id']) && $_SESSION['user_id'] == $booking['driver_id']);
                        
                        if ($isDriver) {
                            $chatTitle = $booking['customer_name'];
                            $chatSubtitle = 'Booking: ' . $booking['booking_code'];
                            $targetPhone = $booking['customer_phone'];
                        } else {
                            $chatTitle = $booking['schedule']['driver_name'] ?? 'Driver';
                            $chatSubtitle = ($booking['schedule']['vehicle_type'] ?? 'Shuttle') . ' • ' . ($booking['schedule']['plate_number'] ?? '');
                            $targetPhone = $booking['schedule']['driver_phone'] ?? '#';
                        }
                        
                        echo htmlspecialchars($chatTitle);
                    ?>
                </h1>
                <p class="text-xs text-blue-200">
                    <?= htmlspecialchars($chatSubtitle) ?>
                </p>
            </div>
        </div>
        
        <div class="flex gap-3">
            <!-- GSM Call -->
            <a href="tel:<?= htmlspecialchars($targetPhone) ?>" class="w-10 h-10 rounded-full bg-blue-600 hover:bg-blue-500 flex items-center justify-center transition shadow-lg border border-blue-400">
                <i class="fas fa-phone-alt text-sm"></i>
            </a>
            <!-- In-App Voice Call -->
            <button @click="startCall()" 
                    class="w-10 h-10 rounded-full flex items-center justify-center transition shadow-lg border relative"
                    :class="peerStatus === 'connected' ? 'bg-green-500 hover:bg-green-400 border-green-300' : (peerStatus === 'connecting' ? 'bg-yellow-500 border-yellow-300 cursor-wait' : 'bg-red-500 border-red-300')"
                    :disabled="peerStatus !== 'connected'">
                <i class="fas fa-headset text-sm"></i>
                
                <!-- Status Dot -->
                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                  <span x-show="peerStatus === 'connected'" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3" 
                        :class="peerStatus === 'connected' ? 'bg-green-300' : (peerStatus === 'connecting' ? 'bg-yellow-300' : 'bg-red-300')"></span>
                </span>
            </button>
        </div>
    </header>

    <!-- Messages Area -->
    <main class="flex-grow overflow-y-auto p-4 space-y-4" id="messages-container">
        <!-- Loading State -->
        <div x-show="loading && messages.length === 0" class="flex justify-center py-10">
            <i class="fas fa-circle-notch fa-spin text-gray-400 text-2xl"></i>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && messages.length === 0" class="text-center text-gray-400 py-10">
            <p>Belum ada pesan.</p>
            <p class="text-xs">Mulai percakapan dengan supir.</p>
        </div>

        <!-- Message Bubbles -->
        <!-- Filter out system messages starting with [[ -->
        <template x-for="msg in messages.filter(m => !m.message.startsWith('[[CALL'))" :key="msg.id">
            <div class="flex flex-col" :class="msg.sender_id == currentUserId ? 'items-end' : 'items-start'">
                <div class="max-w-[80%] rounded-2xl px-4 py-2 text-sm shadow-sm"
                     :class="msg.sender_id == currentUserId ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white text-gray-800 rounded-bl-none border border-gray-200'">
                    <p x-text="msg.message"></p>
                </div>
                <span class="text-[10px] text-gray-400 mt-1 mx-1" x-text="formatTime(msg.created_at)"></span>
            </div>
        </template>
    </main>

    <!-- CALL OVERLAY (Full Screen) -->
    <div x-show="callState !== 'idle'" 
         x-transition.opacity.duration.500ms
         class="fixed inset-0 z-[100] call-overlay flex flex-col items-center justify-center text-white" 
         style="display: none;">
        
        <!-- Rippling Avatar -->
        <div class="mb-10 relative">
            <div class="w-32 h-32 rounded-full bg-slate-800 flex items-center justify-center text-5xl shadow-2xl relative z-10 overflow-hidden border-4 border-slate-700">
                <i class="fas fa-user-circle text-slate-400"></i>
            </div>
            <div x-show="callState === 'calling' || callState === 'incoming'" class="absolute inset-0 rounded-full bg-green-500 pulse-ring -z-0"></div>
        </div>

        <!-- Caller Name & Status -->
        <h2 class="text-3xl font-bold mb-2 tracking-tight">
            <?= htmlspecialchars($chatTitle) ?>
        </h2>
        
        <p class="text-emerald-400 mb-12 font-bold tracking-widest uppercase text-xs flex items-center gap-2" x-show="callState !== 'active'">
            <span x-show="callState === 'calling'"><i class="fas fa-arrow-up"></i> MEMANGGIL...</span>
            <span x-show="callState === 'incoming'" class="animate-bounce"><i class="fas fa-arrow-down"></i> PANGGILAN MASUK...</span>
            <span x-show="callState === 'ended'" class="text-red-400">PANGGILAN BERAKHIR</span>
        </p>

        <!-- Active Timer -->
        <div x-show="callState === 'active'" class="text-5xl font-mono mb-16 font-thin tracking-widest">
            <span x-text="callTimer">00:00</span>
        </div>

        <!-- Call Controls -->
        <div class="flex items-center gap-12">
            <!-- Decline / End Button -->
            <button @click="endCall()" class="w-20 h-20 rounded-full bg-red-500 hover:bg-red-600 flex items-center justify-center shadow-red-900/50 shadow-lg transition transform hover:scale-110 active:scale-95">
                <i class="fas fa-phone-slash text-3xl"></i>
            </button>

            <!-- Answer Button (Only for Incoming) -->
            <button x-show="callState === 'incoming'" @click="answerCall()" class="w-20 h-20 rounded-full bg-green-500 hover:bg-green-600 flex items-center justify-center shadow-green-900/50 shadow-lg transition transform hover:scale-110 active:scale-95 animate-pulse">
                <i class="fas fa-phone text-3xl"></i>
            </button>
            
            <!-- Dummy Mute (Active only) -->
            <button x-show="callState === 'active'" class="w-14 h-14 rounded-full bg-slate-700 hover:bg-slate-600 flex items-center justify-center shadow-lg transition">
                <i class="fas fa-microphone-slash text-xl opacity-50"></i>
            </button>
        </div>
        
        <!-- Helper Text -->
        <p x-show="callState === 'calling'" class="mt-12 text-sm text-slate-400">Menunggu jawaban...</p>
    </div>

    <!-- Input Area -->
    <footer class="bg-white p-3 border-t border-gray-200 shadow-lg z-10">
        <form @submit.prevent="sendMessage" class="flex items-center gap-2">
            <input type="text" x-model="newMessage" 
                class="flex-grow bg-gray-100 border-0 rounded-full px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition"
                placeholder="Tulis pesan..."
                :disabled="sending">
            
            <button type="submit" 
                class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="!newMessage.trim() || sending">
                <i class="fas fa-paper-plane" :class="sending ? 'fa-beat' : ''"></i>
            </button>
        </form>
    </footer>

    <!-- Alpine.js & Logic -->
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function chatRoom(bookingId) {
            return {
                bookingId: bookingId,
                messages: [],
                currentUserId: <?= $_SESSION['user_id'] ?>,
                newMessage: '',
                loading: true,
                sending: false,
                pollInterval: null,
                
                // --- CALL STATE ---
                callState: 'idle', // idle, calling, incoming, active, ended
                peerStatus: 'disconnected', // disconnected, connecting, connected
                peer: null,
                call: null,
                localStream: null,
                callTimer: '00:00',
                timerInterval: null,
                timerSeconds: 0,
                
                myPeerId: 'user_<?= $_SESSION['user_id'] ?>', 

                init() {
                    this.fetchMessages();
                    this.initPeer();

                    // --- CHAT POLLING ---
                    this.pollInterval = setInterval(() => {
                        this.fetchMessages(false);
                    }, 3000);

                    this.$watch('messages', () => {
                        this.$nextTick(() => {
                            this.scrollToBottom();
                            this.checkSignaling();
                        });
                    });
                },

                initPeer() {
                    if(this.peer) this.peer.destroy();
                    this.peerStatus = 'connecting';
                    
                    // Config: Explicitly use secure: true for Ngrok/HTTPS compatibility
                    this.peer = new Peer(this.myPeerId, { 
                        debug: 1,
                        secure: true
                    });
                    
                    this.peer.on('open', (id) => {
                        console.log('PeerJS Connected. My ID:', id);
                        this.peerStatus = 'connected';
                    });
                    
                    this.peer.on('error', (err) => {
                        console.error("PeerJS Error:", err);
                        if(err.type === 'unavailable-id') {
                             console.warn("ID Taken, likely another tab.");
                             // We consider it connected if it's just ID taken (maybe just reuse? no cant)
                             // Actually if ID taken, we can't be called.
                             this.peerStatus = 'error';
                        } else {
                            this.peerStatus = 'error';
                            // Auto retry in 5s
                             setTimeout(() => { if(this.peerStatus === 'error') this.initPeer(); }, 5000);
                        }
                    });
                    
                    this.peer.on('disconnected', () => {
                        console.warn("Peer Disconnected. Reconnecting...");
                        this.peerStatus = 'disconnected';
                        this.peer.reconnect();
                    });

                    // Handle INCOMING CALL
                    this.peer.on('call', (call) => {
                        console.log("Incoming Call from:", call.peer);
                        this.call = call;
                        this.callState = 'incoming';
                        
                        // Handle Remote hangup
                        this.call.on('close', () => {
                            this.endCall(false);
                            alert("Panggilan Diakhiri");
                        });
                        
                        this.call.on('error', (e) => {
                             console.error("Call Error", e);
                             this.endCall(false);
                        });
                    });
                },
                
                // --- SIGNALING VIA CHAT (WAKE UP) ---
                checkSignaling() {
                    if (this.messages.length === 0) return;
                    const lastMsg = this.messages[this.messages.length - 1];
                    
                    // Ignore my own messages
                    if (lastMsg.sender_id == this.currentUserId) return;
                    
                    // Check time (ignore > 30s old)
                    const msgTime = new Date(lastMsg.created_at).getTime();
                    if (new Date().getTime() - msgTime > 30000) return;

                    const text = lastMsg.message;
                    
                    // If I receive [[CALL:START]], check if I need to maximize Peer status
                    if (text === '[[CALL:START]]' && this.callState === 'idle') {
                         if(this.peerStatus !== 'connected') {
                             console.log("Wake up! Connecting Peer...");
                             this.initPeer();
                         }
                    }
                    
                    if (text === '[[CALL:END]]' && this.callState !== 'idle') {
                        this.endCall(false);
                    }
                },

                // --- OUTGOING CALL ---
                async startCall() {
                    // 1. Check Peer Connectivity
                    if (this.peerStatus !== 'connected') {
                        alert("Koneksi Call Server belum siap (" + this.peerStatus + "). Mencoba menyambung ulang...");
                        this.initPeer();
                        return;
                    }

                    this.callState = 'calling';
                    
                    // Notify via Chat
                    this.sendSystemMessage('[[CALL:START]]');
                    
                    try {
                         // 2. Get Mic Permission FIRST
                         let stream = null;
                         try {
                              stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                              this.localStream = stream;
                         } catch (micErr) {
                              throw new Error("Gagal mengakses Microphone. Pastikan izin diberikan.");
                         }
                         
                         // 3. Determine Target ID
                         let targetId = '';
                         <?php if ($isDriver): ?>
                            targetId = 'user_<?= $booking['user_id'] ?>';
                         <?php else: ?>
                            targetId = 'user_<?= $booking['driver_id'] ?>';
                         <?php endif; ?>
                         
                         console.log("Dialing:", targetId);
                         
                         if (!targetId || targetId.includes('user_')) {
                             if(targetId.length <= 5) throw new Error("ID Tujuan Tidak Valid.");
                         }

                         // 4. Execute Call
                         const call = this.peer.call(targetId, stream);
                         
                         if (!call) {
                             throw new Error("Gagal memulai koneksi (PeerJS returned null). Coba Refresh.");
                         }

                         this.call = call;
                         
                         // Wait for Stream
                         this.call.on('stream', (remoteStream) => {
                             this.callState = 'active';
                             this.startTimer();
                             this.playAudio(remoteStream);
                         });
                         
                         this.call.on('close', () => {
                             this.endCall(false);
                         });
                         
                         this.call.on('error', (err) => {
                             console.error("Call Error:", err);
                             alert("Koneksi Terputus: " + err.type);
                             this.endCall();
                         });
                         
                         // Timeout if no answer in 30s
                         setTimeout(() => {
                             if(this.callState === 'calling') {
                                 // Don't alert if already connected/ended
                                 if(this.call && this.call.open) return; 
                                 
                                 alert("Tidak ada jawaban.");
                                 this.endCall();
                             }
                         }, 30000);

                    } catch (err) {
                        console.error(err);
                        alert(err.message || err);
                        this.endCall();
                    }
                },
                
                // --- INCOMING CALL ANSWER ---
                async answerCall() {
                    if (!this.call) return;
                    
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        this.localStream = stream;
                        
                        this.call.answer(stream); // Connect
                        this.callState = 'active';
                        this.startTimer();
                        
                        this.call.on('stream', (remoteStream) => {
                             this.playAudio(remoteStream);
                        });
                        
                    } catch (err) {
                        alert("Gagal menjawab: " + err);
                        this.endCall();
                    }
                },

                // --- END / HANGUP ---
                endCall(sendSignal = true) {
                    if (this.call) this.call.close();
                    if (this.localStream) this.localStream.getTracks().forEach(t => t.stop());
                    
                    this.callState = 'idle';
                    this.stopTimer();
                    this.call = null;
                    this.localStream = null;
                    
                    if(sendSignal) this.sendSystemMessage('[[CALL:END]]');
                },

                playAudio(stream) {
                    const audio = new Audio();
                    audio.srcObject = stream;
                    audio.autoplay = true;
                    // audio.controls = true; // Debug
                    
                    // Critical for some browsers (Safari/Mobile)
                    document.body.appendChild(audio);
                    
                    audio.play().catch(error => {
                        console.error("Audio Play Error:", error);
                        // Interact to unblock?
                        if(error.name === 'NotAllowedError') {
                            alert("Browser memblokir audio otomatis. Klik 'Jawab' atau interaksi dengan layar.");
                        }
                    });
                    
                    this.remoteAudio = audio; // Track to remove later
                },

                startTimer() {
                    this.timerSeconds = 0;
                    this.timerInterval = setInterval(() => {
                        this.timerSeconds++;
                        const mins = Math.floor(this.timerSeconds / 60).toString().padStart(2, '0');
                        const secs = (this.timerSeconds % 60).toString().padStart(2, '0');
                        this.callTimer = `${mins}:${secs}`;
                    }, 1000);
                },

                stopTimer() {
                    if(this.timerInterval) clearInterval(this.timerInterval);
                    this.callTimer = '00:00';
                },
                
                // --- UTILS ---
                async sendSystemMessage(text) {
                     await fetch(`/shuttle/chat/send/${this.bookingId}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: text })
                    });
                    this.fetchMessages(false);
                },

                fetchMessages(showLoading = true) {
                    if(showLoading) this.loading = true;
                    fetch(`/shuttle/chat/fetch/${this.bookingId}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.messages = data.messages;
                                if(data.current_user_id) this.currentUserId = data.current_user_id;
                            }
                        })
                        .catch(err => console.error(err))
                        .finally(() => { if(showLoading) this.loading = false; });
                },

                sendMessage() {
                    const text = this.newMessage.trim();
                    if (!text) return;
                    this.sending = true;
                    fetch(`/shuttle/chat/send/${this.bookingId}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: text })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.newMessage = '';
                            this.fetchMessages(false);
                        }
                    })
                    .finally(() => this.sending = false);
                },

                scrollToBottom() {
                    const container = document.getElementById('messages-container');
                    container.scrollTop = container.scrollHeight;
                },

                formatTime(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                }
            }
        }
    </script>
</body>
</html>
