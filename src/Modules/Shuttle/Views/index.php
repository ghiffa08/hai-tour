<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PWA -->
    <link rel="manifest" href="<?= $baseUrl ?>/manifest.json">
    <meta name="theme-color" content="#1d4ed8">
    <title><?= $title ?? 'HAITOUR Travel' ?></title>
    <!-- Local CSS with cache bust -->
    <link href="<?= $baseUrl ?>/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <!-- Local AlpineJS -->
    <script defer src="<?= $baseUrl ?>/js/alpine.js"></script>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .header-bg {
            background-color: #1d4ed8;
        }

        /* Blue base like reference */
    </style>
    <script>
      // Service Worker Temporarily Disabled for Debugging
      // if ('serviceWorker' in navigator) {
      //   window.addEventListener('load', () => {
      //     navigator.serviceWorker.register('<?= $baseUrl ?>/sw.js');
      //   });
      // }
      
      // Force unregister existing SW
      if ('serviceWorker' in navigator) {
          navigator.serviceWorker.getRegistrations().then(function(registrations) {
              for(let registration of registrations) {
                  registration.unregister();
              }
          });
      }
    </script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col" x-data="{ menuOpen: false }">

    <!-- Header Area Container -->
    <div class="header-bg pb-24 rounded-b-[2rem] shadow-lg relative overflow-hidden">
        
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-10 -mt-10 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-5 rounded-full -ml-8 -mb-8 pointer-events-none"></div>

        <!-- Top Bar (Navbar) -->
        <!-- Z-50 to sit above Menu Overlay. Transparent bg so Menu Red shows through. -->
        <div class="max-w-md mx-auto px-4 h-16 flex items-center justify-between text-white relative z-50">
            <!-- Left Icon: Profile/Avatar or Login -->
            <?php if(isset($_SESSION['user_id']) && !empty($_SESSION['user_avatar'])): ?>
                <!-- User Avatar (Logged In) -->
                <a href="/shuttle/history" class="w-10 h-10 -ml-2 rounded-full overflow-hidden border-2 border-white/50 hover:border-white transition flex items-center justify-center">
                    <img src="<?= htmlspecialchars($_SESSION['user_avatar']) ?>" alt="Profile" class="w-full h-full object-cover">
                </a>
            <?php elseif(isset($_SESSION['user_id'])): ?>
                <!-- User Initials (Logged In, No Avatar) -->
                <a href="/shuttle/history" class="w-10 h-10 -ml-2 rounded-full bg-white/20 flex items-center justify-center font-bold text-sm border-2 border-white/50 hover:border-white transition">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                </a>
            <?php else: ?>
                <!-- Guest (Login Icon) -->
                <a href="/auth/login" class="w-10 p-2 -ml-2 flex items-center justify-start transition hover:opacity-80">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
            <?php endif; ?>
            
            <!-- Logo (Centered) -->
            <div class="flex-grow flex justify-center items-center">
                <svg class="w-8 h-8 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                </svg>
                <span class="font-brand tracking-widest text-2xl italic">HAITOUR</span>
            </div>

            <!-- Menu Button -->
            <button @click="menuOpen = !menuOpen" class="w-10 p-2 -mr-2 flex items-center justify-end transition hover:opacity-80">
                <svg x-show="!menuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="menuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Status Bar Link -->
        <div class="max-w-md mx-auto px-4 mt-2 relative z-10">
            <a href="/shuttle/history" class="bg-black/20 backdrop-blur-sm rounded-lg p-3 flex justify-between items-center text-white text-sm cursor-pointer hover:bg-black/30 transition">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    <div>
                        <div class="font-bold text-xs">Sudah Reservasi Online?</div>
                        <div class="text-[10px] opacity-90">Yuk cek status reservasi kamu disini.</div>
                    </div>
                </div>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Menu Overlay (Sibling to Header, Fixed Z-40) -->
    <!-- Using inline styles to ensure background works even if tailwind classes aren't built -->
    <div x-show="menuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-full"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-full"
         class="fixed top-0 left-0 right-0 z-40 shadow-2xl text-white font-bold text-center rounded-b-[2rem] border-b-4 border-blue-900"
         style="background-color: #1d4ed8; padding-top: 6rem; padding-bottom: 2rem;">
         
        <a href="/" class="block py-4 border-b border-dashed border-white/20 hover:bg-white/10 transition text-lg">Kembali Ke Awal</a>
        <a href="/shuttle/history" class="block py-4 border-b border-dashed border-white/20 hover:bg-white/10 transition text-lg">Pesanan Saya</a>
        <a href="/shuttle/chat/inbox" class="block py-4 border-b border-dashed border-white/20 hover:bg-white/10 transition text-lg">Inbox</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/shuttle/history" class="block py-4 border-b border-dashed border-white/20 hover:bg-white/10 transition text-lg">Profil Saya</a>
            <a href="/auth/logout" class="block py-4 hover:bg-white/10 transition text-lg">Logout (<?= $_SESSION['user_name'] ?? 'User' ?>)</a>
        <?php else: ?>
            <a href="/auth/login" class="block py-4 hover:bg-white/10 transition text-lg">Akun Saya / Login</a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <main class="flex-grow max-w-md mx-auto w-full px-4 -mt-20 relative z-30 space-y-6" x-data="bookingForm()">

        <!-- Booking Card OR Driver Panel -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
            <?php if(isset($_SESSION['role_id']) && $_SESSION['role_id'] == 4): ?>
                <!-- Driver View -->
                <div class="text-center py-6">
                    <div class="bg-blue-100 text-blue-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M9 7h12m-3 4H9m7-4H9m4 5v-3m2 3v-3" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Halo, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Driver') ?>!</h2>
                    <p class="text-gray-600 mb-6">Anda masuk sebagai Supir. Silakan akses panel supir untuk melihat jadwal dan manifest penumpang.</p>
                    
                    <a href="/driver" class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition shadow-lg mb-3">
                        Buka Driver Console
                    </a>
                    <a href="/driver/inbox" class="inline-block w-full bg-white border border-gray-300 text-gray-700 font-bold py-3 px-6 rounded-xl hover:bg-gray-50 transition">
                        Cek Pesan Masuk
                    </a>
                </div>
            <?php else: ?>
                <!-- Customer Booking Form -->
                <form action="/shuttle/search" method="GET" class="space-y-6">

                    <!-- Origin -->
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Dari</label>
                        <div class="flex items-center border-b border-gray-200 pb-2">
                            <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <select name="origin" x-model="origin" @change="fetchDestinations()" class="w-full bg-transparent font-bold text-gray-900 outline-none text-base">
                                <option value="">Pilih Kota Asal</option>
                                <?php foreach ($origins as $city): ?>
                                    <option value="<?= $city ?>"><?= $city ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Destination -->
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Ke</label>
                        <div class="flex items-center border-b border-gray-200 pb-2">
                            <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                            </svg>
                            <select name="destination" x-model="destination" class="w-full bg-transparent font-bold text-gray-900 outline-none text-base" :disabled="!origin">
                                <option value="">Pilih Tujuan</option>
                                <template x-for="dest in destinations" :key="dest">
                                    <option :value="dest" x-text="dest"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <!-- Date & Toggle Container -->
                    <div class="space-y-4">
                        <!-- Pergi & Toggle Row -->
                        <div class="flex items-center justify-between">
                             <div class="flex-grow">
                                <label class="text-xs text-gray-500 mb-1 block">Pergi</label>
                                <div class="flex items-center border-b border-gray-200 pb-2 mr-4">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <input type="date" name="date" class="w-full bg-transparent font-bold text-gray-900 outline-none text-sm" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>">
                                </div>
                            </div>

                            <div class="shrink-0 flex flex-col items-end">
                                <span class="text-[10px] text-gray-500 mb-1">Pulang Pergi?</span>
                                <div class="relative inline-block w-10 align-middle select-none transition duration-200 ease-in">
                                    <input type="checkbox" name="round_trip" id="toggle" x-model="isRoundTrip" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300" />
                                    <label for="toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-300 cursor-pointer"></label>
                                </div>
                            </div>
                        </div>

                        <!-- Pulang Row (Conditional) -->
                        <div x-show="isRoundTrip" x-transition.opacity class="w-full">
                            <label class="text-xs text-gray-500 mb-1 block">Pulang</label>
                            <div class="flex items-center border-b border-gray-200 pb-2">
                                 <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <input type="date" name="return_date" class="w-full bg-transparent font-bold text-gray-900 outline-none text-sm" min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                    </div>

                    <style>
                        .toggle-checkbox:checked {
                            right: 0;
                            border-color: #1d4ed8;
                        }
                        .toggle-checkbox:checked+.toggle-label {
                            background-color: #1d4ed8;
                        }
                        .toggle-checkbox {
                            right: 50%;
                            transition: all 0.2s;
                        }
                    </style>

                    <!-- Submit -->
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-xl text-base px-6 py-4 text-center shadow-lg transform transition hover:scale-[1.02] flex items-center justify-center">
                        Cari Jadwal
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Help Banner -->
        <div class="bg-blue-50 rounded-2xl shadow p-4 flex items-center justify-between border border-blue-100">
            <div>
                <h3 class="font-bold text-blue-600 text-lg">Kamu Butuh Bantuan?</h3>
                <p class="text-xs text-gray-500 mb-3">Tanya admin kami di menu HAITOUR Chat Center.</p>
                <button class="border border-gray-800 text-gray-800 rounded-full px-4 py-1.5 text-xs font-bold flex items-center hover:bg-gray-50">
                    Klik di sini <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
            <img src="<?= $baseUrl ?>/images/cs_avatar.jpg" class="w-24 h-24 object-cover rounded-full -mr-4 border-4 border-white shadow-lg">
        </div>

        <!-- Points Section -->
        <div>
            <div class="text-center mb-4">
                <h3 class="font-bold text-gray-900 text-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-800 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    Pilih Point Shuttle
                </h3>
            </div>

            <div class="grid grid-cols-4 gap-4 text-center">
                <!-- Mock Icons -->
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-1 text-2xl">🏙️</div>
                    <span class="text-xs font-medium text-gray-600">Tangerang</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-1 text-2xl">🗽</div>
                    <span class="text-xs font-medium text-gray-600">Jakarta</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-1 text-2xl">⛲</div>
                    <span class="text-xs font-medium text-gray-600">Cibubur</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-1 text-2xl">🏭</div>
                    <span class="text-xs font-medium text-gray-600">Karawang</span>
                </div>
            </div>
        </div>

    </main>

    <script>
        function bookingForm() {
            return {
                origin: '',
                destination: '',
                destinations: [],
                isRoundTrip: false,
                destinations: [],

                async fetchDestinations() {
                    if (!this.origin) {
                        this.destinations = [];
                        return;
                    }
                    try {
                        const res = await fetch(`/shuttle/getDestinations?origin=${encodeURIComponent(this.origin)}`);
                        this.destinations = await res.json();
                    } catch (e) {
                        console.error(e);
                    }
                }
            }
        }
    </script>
</body>

</html>