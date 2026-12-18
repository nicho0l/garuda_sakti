<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garuda Sakti Motor - Bengkel Mobil Terpercaya</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkBg: '#111111',
                        darkCard: '#181818',
                        darkBorder: '#262626',
                        brandRed: '#dc2626',
                        brandRedDark: '#991b1b',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111111;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #111111;
        }
        ::-webkit-scrollbar-thumb {
            background: #2a2a2a;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #dc2626;
        }

        /* Scroll Entrance Animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Floating Animation */
        @keyframes float {
            0% { transform: translateY(0px) rotate(12deg); }
            50% { transform: translateY(-15px) rotate(10deg); }
            100% { transform: translateY(0px) rotate(12deg); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* Pulse Glow Animation */
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.08); }
        }
        .animate-pulse-glow {
            animation: pulseGlow 4s ease-in-out infinite;
        }

        /* Card Glow Hover */
        .hover-glow {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-glow:hover {
            border-color: rgba(220, 38, 38, 0.6);
            box-shadow: 0 10px 30px -10px rgba(220, 38, 38, 0.2);
            transform: translateY(-4px);
        }

        /* Animated Underline for Nav */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #dc2626;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-darkBg text-white antialiased selection:bg-red-600 selection:text-white">

    <!-- NAVBAR -->
    <nav id="navbar" class="absolute top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-white/5 bg-gradient-to-b from-black/80 via-black/40 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Kiri: Logo -->
                <div class="flex items-center gap-3">
                    <a href="#beranda" class="text-xl sm:text-2xl font-black tracking-tight flex items-center gap-2 group text-white">
                        <span class="text-white group-hover:text-red-500 transition-colors duration-300">Garuda Sakti Motor</span>
                        <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                    </a>
                </div>

                <!-- Tengah: Menu Navigasi -->
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="#beranda" class="nav-link text-white hover:text-red-500 transition-colors">Beranda</a>
                    <a href="#layanan" class="nav-link text-white hover:text-red-500 transition-colors">Layanan</a>
                    <a href="#promo" class="nav-link text-white hover:text-red-500 transition-colors">Booking</a>
                    <a href="#tentang" class="nav-link text-white hover:text-red-500 transition-colors">Tentang Kami</a>
                </div>

                <!-- Kanan: Profil User / Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <!-- Link mengarah langsung ke halaman profil (logins.blade.php) -->
                        <a href="{{ route('profil') }}" class="flex items-center gap-3 bg-darkCard border border-darkBorder pl-2 pr-4 py-1.5 rounded-full hover:border-red-600/60 hover:bg-[#222222] transition-all cursor-pointer group">
                            <div class="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center text-white font-bold text-xs overflow-hidden border border-red-400 shrink-0">
                                <img src="{{ Auth::user()->avatar ?? 'https://placehold.co/100x100/dc2626/ffffff?text=' . strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}" alt="Profile" class="w-full h-full object-cover">
                            </div>
                            <span class="text-sm font-semibold text-white group-hover:text-red-400 transition-colors leading-none">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-gray-400 group-hover:text-red-400 group-hover:translate-x-0.5 transition-all ml-1"></i>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-xs font-semibold text-gray-400 hover:text-red-500 transition-colors">
                                Logout
                            </button>
                        </form>
                    @else
                        <button onclick="openModal('daftar')" class="px-5 py-2.5 text-sm font-semibold text-white hover:text-red-500 transition-colors">
                            Daftar
                        </button>
                        <button onclick="openModal('login')" class="px-6 py-2.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-lg shadow-red-600/30 active:scale-95 transition-all">
                            Login
                        </button>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-white hover:text-red-500 focus:outline-none p-2 transition-colors">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-[#161616]/95 backdrop-blur-xl border-b border-darkBorder px-6 pt-4 pb-6 space-y-4">
            <a href="#beranda" class="block text-base font-medium text-white hover:text-red-500 transition-colors">Beranda</a>
            <a href="#layanan" class="block text-base font-medium text-white hover:text-red-500 transition-colors">Layanan</a>
            <a href="#promo" class="block text-base font-medium text-white hover:text-red-500 transition-colors">Booking</a>
            <a href="#tentang" class="block text-base font-medium text-white hover:text-red-500 transition-colors">Tentang Kami</a>
            <div class="pt-4 flex flex-col gap-3 border-t border-darkBorder">
                @auth
                    <a href="{{ route('profil') }}" class="flex items-center gap-3 bg-darkCard border border-darkBorder hover:border-red-600/50 p-3 rounded-xl w-full transition-all">
                        <div class="w-10 h-10 rounded-full bg-red-600 flex items-center justify-center text-white font-bold text-sm overflow-hidden border border-red-400">
                            <img src="{{ Auth::user()->avatar ?? 'https://placehold.co/100x100/dc2626/ffffff?text=' . strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}" alt="Profile" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-red-500">Lihat Profil & Kendaraan →</p>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full py-2.5 text-center text-sm font-semibold text-gray-400 hover:text-red-500 border border-darkBorder rounded-lg">
                            Logout
                        </button>
                    </form>
                @else
                    <button onclick="openModal('daftar')" class="w-full py-2.5 text-center text-sm font-semibold text-white hover:text-red-500 border border-darkBorder rounded-lg transition-colors">Daftar</button>
                    <button onclick="openModal('login')" class="w-full py-2.5 text-center text-sm font-semibold text-white bg-red-600 rounded-lg shadow-md shadow-red-600/30">Login</button>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="beranda" class="relative min-h-screen flex items-center pt-28 pb-16 overflow-hidden bg-darkBg">
        <!-- Ambient Radial Glow -->
        <div class="absolute top-1/4 -left-20 w-96 h-96 bg-red-600/10 rounded-full blur-[120px] pointer-events-none animate-pulse-glow"></div>
        <div class="absolute bottom-10 right-10 w-[500px] h-[500px] bg-red-900/10 rounded-full blur-[150px] pointer-events-none"></div>

        <!-- Diagonal Red Accents Right -->
        <div class="absolute right-0 top-0 bottom-0 w-full lg:w-1/2 overflow-hidden pointer-events-none opacity-30 lg:opacity-100">
            <div class="absolute -right-32 -top-20 w-[850px] h-[120%] bg-gradient-to-bl from-red-900/50 via-red-950/20 to-transparent skew-x-12 animate-float"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 mb-6 px-3.5 py-1.5 rounded-full bg-red-950/60 border border-red-800/40 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                    <span class="text-red-400 font-semibold tracking-widest text-xs uppercase">BENGKEL MOBIL TERPERCAYA</span>
                </div>

                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-[1.1] mb-6">
                    Servis tepat.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-red-400 to-red-600">Tanpa antre lama.</span>
                </h1>

                <p class="text-base sm:text-lg text-gray-400 mb-10 leading-relaxed font-light max-w-2xl">
                    Booking servis online, pantau status pengerjaan, dan dapatkan harga transparan. Mekanik bersertifikat, garansi pengerjaan 30 hari.
                </p>

                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('booking.create', ['paket' => 'Servis Umum']) }}" class="px-8 py-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-xl shadow-red-600/30 hover:shadow-red-600/50 active:scale-95 transition-all duration-200 flex items-center gap-3 group">
                        <span>Booking Servis</span>
                        <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#layanan" class="px-8 py-4 bg-darkCard hover:bg-darkBorder text-gray-200 border border-darkBorder font-semibold rounded-lg hover:text-white transition-all duration-200">
                        Lihat Layanan
                    </a>
                </div>

                <!-- Papan Live Antrean (Maks. 5 Unit Dikerjakan, Nomor Harian 1-100) -->
                <div class="mt-10 bg-darkCard/90 border border-darkBorder rounded-2xl p-5 backdrop-blur-md">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <h2 class="text-sm font-bold text-white uppercase tracking-wider">Sedang Dikerjakan (Live)</h2>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span>Slot: <strong id="live-slot-counter" class="text-white">0 / 5</strong></span>
                            <span>Menunggu: <strong id="live-waiting-counter" class="text-amber-400">0</strong></span>
                        </div>
                    </div>

                    <div id="live-working-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <div class="p-3.5 rounded-xl bg-[#141414] border border-dashed border-[#2b2b2b] text-xs text-gray-500 text-center">
                            Memuat antrean...
                        </div>
                    </div>

                    <div id="live-waiting-strip" class="mt-3 pt-3 border-t border-darkBorder/70 flex flex-wrap items-center gap-2 text-xs text-gray-400">
                        <span class="text-[11px] font-semibold text-gray-500 uppercase">Antrean Menunggu:</span>
                        <span class="text-gray-500">-</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS / PROGRESS & RATING SECTION -->
    <section class="py-14 bg-darkBg border-y border-darkBorder relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 reveal">
                <div class="bg-darkCard border border-darkBorder p-7 rounded-2xl hover-glow group">
                    <p class="text-sm text-gray-400 mb-2 font-medium">Pelanggan puas</p>
                    <h3 class="text-3xl sm:text-4xl font-black text-white group-hover:text-red-500 transition-colors">4.800+</h3>
                </div>
                <div class="bg-darkCard border border-darkBorder p-7 rounded-2xl hover-glow group">
                    <p class="text-sm text-gray-400 mb-2 font-medium">Pengalaman</p>
                    <h3 class="text-3xl sm:text-4xl font-black text-white group-hover:text-red-500 transition-colors">12 tahun</h3>
                </div>
                <div class="bg-darkCard border border-darkBorder p-7 rounded-2xl hover-glow group">
                    <p class="text-sm text-gray-400 mb-2 font-medium">Garansi servis</p>
                    <h3 class="text-3xl sm:text-4xl font-black text-white group-hover:text-red-500 transition-colors">30 hari</h3>
                </div>
                <div class="bg-darkCard border border-darkBorder p-7 rounded-2xl hover-glow group">
                    <p class="text-sm text-gray-400 mb-2 font-medium">Rating</p>
                    <h3 class="text-3xl sm:text-4xl font-black text-white group-hover:text-red-500 transition-colors">4,9 / 5</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- PROMO SECTION -->
    <section id="promo" class="py-24 bg-darkBg relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 reveal">
                <span class="text-red-500 font-bold uppercase tracking-widest text-xs">PROMO</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white mt-1">Penawaran Spesial</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 reveal">
                @forelse($promos as $promo)
                <div class="relative bg-gradient-to-br from-[#7f1d1d]/90 via-[#450a0a]/90 to-[#181818] border border-red-900/50 rounded-2xl p-8 sm:p-10 overflow-hidden shadow-2xl hover-glow group">
                    <div class="relative z-10">
                        <span class="inline-block bg-red-600 text-white font-black text-2xl sm:text-3xl px-4 py-1.5 rounded-lg mb-4 shadow-lg shadow-red-900/40">{{ $promo->badge }}</span>
                        <h3 class="text-2xl font-bold text-white mb-2">{{ $promo->title }}</h3>
                        <p class="text-gray-300 text-sm mb-8 font-light">{{ $promo->description }}</p>
                        <a href="{{ route('booking.create', ['paket' => $promo->title . ' - ' . $promo->badge]) }}" class="inline-block px-6 py-3 bg-transparent hover:bg-white/10 text-white border border-white/30 hover:border-white font-semibold rounded-lg transition-all text-sm active:scale-95">
                            Booking sekarang
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-500 text-sm">
                    Belum ada promo aktif saat ini.
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- LAYANAN KAMI SECTION -->
    <section id="layanan" class="py-24 bg-darkBg border-t border-darkBorder">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-12 gap-4 reveal">
                <h2 class="text-3xl sm:text-4xl font-black text-white">Layanan Kami</h2>
                <button onclick="openAllServicesModal()" class="px-5 py-2.5 bg-darkCard hover:bg-darkBorder border border-darkBorder text-gray-300 hover:text-white text-sm font-semibold rounded-lg transition-all active:scale-95">
                    Semua layanan
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 reveal">
                @forelse($services as $service)
                <a href="{{ route('booking.create', ['paket' => $service->name]) }}" class="bg-darkCard border border-darkBorder p-6 rounded-2xl hover-glow cursor-pointer transition-all flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 bg-red-950/60 border border-red-900/50 rounded-xl flex items-center justify-center text-red-500 mb-5 group-hover:scale-110 group-hover:bg-red-600 group-hover:text-white transition-all duration-300">
                            <i class="fa-solid {{ $service->icon ?? 'fa-screwdriver-wrench' }} text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-1 group-hover:text-red-500 transition-colors">{{ $service->name }}</h3>
                        <p class="text-xs text-gray-400 mb-6 font-light">Durasi {{ $service->duration }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Mulai</p>
                        <p class="text-xl font-extrabold text-white">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @empty
                <div class="col-span-full text-center py-8 text-gray-500 text-sm">
                    Belum ada layanan yang ditambahkan.
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ABOUT US SECTION -->
    <section id="tentang" class="py-24 bg-[#141414] border-t border-darkBorder relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal">
                <div>
                    <span class="text-red-500 font-bold uppercase tracking-widest text-xs">TENTANG KAMI</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white mt-1 mb-6">{{ $setting->workshop_name ?? 'Garuda Sakti Motor' }}</h2>
                    <p class="text-gray-300 leading-relaxed mb-8 font-light">
                        Bengkel mobil profesional yang mengutamakan transparansi, kecepatan pengerjaan, dan kualitas suku cadang orisinil. Didukung oleh mekanik berpengalaman bersertifikat resmi serta peralatan diagnostik modern.
                    </p>
                    <div class="space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-red-950/60 border border-red-900/50 flex items-center justify-center text-red-500 shrink-0 mt-1">
                                <i class="fa-solid fa-location-dot text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Alamat Bengkel</h4>
                                <p class="text-gray-400 text-sm font-light">{{ $setting->address ?? 'Perum Harapan Kita, Jl. Pawon Raya No.14-16, Bencongan, Kec. Karawaci, Kabupaten Tangerang, Banten 15810' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-red-950/60 border border-red-900/50 flex items-center justify-center text-red-500 shrink-0 mt-1">
                                <i class="fa-solid fa-clock text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Jam Operasional</h4>
                                <p class="text-gray-400 text-sm font-light">{{ $setting->operational_hours ?? 'Senin - Minggu: 08.00 - 17.00 WIB' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-darkCard border border-darkBorder p-8 rounded-2xl shadow-2xl">
                    <h3 class="text-xl font-bold text-white mb-6">Hubungi & Ikuti Kami</h3>
                    <div class="space-y-4">
                        <a href="tel:{{ $setting->phone ?? '085716851004' }}" class="flex items-center gap-4 p-4 rounded-xl bg-darkBg border border-darkBorder hover:border-red-600/50 transition-all group">
                            <div class="w-10 h-10 rounded-lg bg-red-950/50 flex items-center justify-center text-red-500">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Telepon / WhatsApp</p>
                                <p class="text-sm font-semibold text-white group-hover:text-red-500 transition-colors">{{ $setting->phone ?? '085716851004' }}</p>
                            </div>
                        </a>

                        <a href="https://instagram.com/{{ ltrim($setting->instagram ?? 'garudasaktimotor', '@') }}" target="_blank" class="flex items-center gap-4 p-4 rounded-xl bg-darkBg border border-darkBorder hover:border-red-600/50 transition-all group">
                            <div class="w-10 h-10 rounded-lg bg-red-950/50 flex items-center justify-center text-red-500">
                                <i class="fa-brands fa-instagram"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Instagram</p>
                                <p class="text-sm font-semibold text-white group-hover:text-red-500 transition-colors">{{ $setting->instagram ?? '@garudasaktimotor' }}</p>
                            </div>
                        </a>

                        <a href="mailto:{{ $setting->email ?? 'garudasaktimotor@gmail.com' }}" class="flex items-center gap-4 p-4 rounded-xl bg-darkBg border border-darkBorder hover:border-red-600/50 transition-all group">
                            <div class="w-10 h-10 rounded-lg bg-red-950/50 flex items-center justify-center text-red-500">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Email</p>
                                <p class="text-sm font-semibold text-white group-hover:text-red-500 transition-colors">{{ $setting->email ?? 'garudasaktimotor@gmail.com' }}</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#0e0e0e] border-t border-darkBorder pt-16 pb-12 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-xl font-black text-white">Garuda Sakti Motor</span>
                        <span class="w-2 h-2 bg-red-600 rounded-full inline-block"></span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6 font-light">
                        Solusi perawatan & perbaikan kendaraan modern dengan standar pelayanan tertinggi.
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="https://instagram.com/garudasaktimotor" target="_blank" class="w-9 h-9 rounded-full bg-darkCard border border-darkBorder hover:border-red-600 hover:bg-red-600 text-gray-400 hover:text-white flex items-center justify-center transition-all duration-200">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="tel:085716851004" class="w-9 h-9 rounded-full bg-darkCard border border-darkBorder hover:border-red-600 hover:bg-red-600 text-gray-400 hover:text-white flex items-center justify-center transition-all duration-200">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="mailto:garudasaktimotor@gmail.com" class="w-9 h-9 rounded-full bg-darkCard border border-darkBorder hover:border-red-600 hover:bg-red-600 text-gray-400 hover:text-white flex items-center justify-center transition-all duration-200">
                            <i class="fa-solid fa-envelope"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Menu Utama</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="#beranda" class="hover:text-red-500 transition-colors">Beranda</a></li>
                        <li><a href="#layanan" class="hover:text-red-500 transition-colors">Layanan</a></li>
                        <li><a href="#promo" class="hover:text-red-500 transition-colors">Promo & Booking</a></li>
                        <li><a href="#tentang" class="hover:text-red-500 transition-colors">Tentang Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Layanan Populer</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="{{ route('booking.create', ['paket' => 'Ganti Oli']) }}" class="hover:text-red-500 transition-colors">Ganti Oli</a></li>
                        <li><a href="{{ route('booking.create', ['paket' => 'Servis Berkala']) }}" class="hover:text-red-500 transition-colors">Servis Berkala</a></li>
                        <li><a href="{{ route('booking.create', ['paket' => 'Tune Up']) }}" class="hover:text-red-500 transition-colors">Tune Up</a></li>
                        <li><a href="{{ route('booking.create', ['paket' => 'AC Service']) }}" class="hover:text-red-500 transition-colors">AC Service</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Informasi Kontak</h4>
                    <ul class="space-y-3.5 text-sm text-gray-400 font-light">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-red-500 mt-1"></i>
                            <span>Perum Harapan Kita, Jl. Pawon Raya No.14-16, Bencongan, Kec. Karawaci, Kabupaten Tangerang, Banten 15810</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-red-500"></i>
                            <a href="tel:085716851004" class="hover:text-white transition-colors">085716851004</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-red-500"></i>
                            <a href="mailto:garudasaktimotor@gmail.com" class="hover:text-white transition-colors">garudasaktimotor@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-darkBorder pt-8 text-center">
                <p class="text-xs font-medium text-gray-400 tracking-wide">
                    Garuda Sakti Motor 2026©
                </p>
            </div>
        </div>
    </footer>

    <!-- MODAL CONTAINER (POPUP LOGIN, DAFTAR & BOOKING) -->
    <div id="app-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md hidden transition-all duration-300">
        <div class="relative w-full max-w-md bg-[#161616] border border-[#282828] rounded-2xl p-6 sm:p-8 shadow-2xl overflow-y-auto max-h-[90vh]">
            <button onclick="closeModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white text-lg w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/10 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div id="modal-content"></div>
        </div>
    </div>

    <!-- JAVASCRIPT INTERACTIVITY & ANIMATION LOGIC -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Scroll Reveal Animation (Intersection Observer)
            const revealElements = document.querySelectorAll('.reveal');
            const revealOnScroll = () => {
                const windowHeight = window.innerHeight;
                revealElements.forEach(el => {
                    const elementTop = el.getBoundingClientRect().top;
                    if (elementTop < windowHeight - 80) {
                        el.classList.add('active');
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); // Trigger on load

            // Mobile Menu Toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            // Dynamic Navbar Scroll Transition
            const navbar = document.getElementById('navbar');
            if (navbar) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 30) {
                        navbar.classList.remove('absolute', 'bg-gradient-to-b');
                        navbar.classList.add('fixed', 'bg-[#111111]/95', 'shadow-2xl', 'backdrop-blur-md', 'border-white/10');
                    } else {
                        navbar.classList.remove('fixed', 'bg-[#111111]/95', 'shadow-2xl', 'backdrop-blur-md', 'border-white/10');
                        navbar.classList.add('absolute', 'bg-gradient-to-b');
                    }
                });
            }

            // Live Queue Board polling (setiap 10 detik)
            fetchLiveQueue();
            setInterval(fetchLiveQueue, 10000);
        });

        async function fetchLiveQueue() {
            const grid = document.getElementById('live-working-grid');
            const slotCounter = document.getElementById('live-slot-counter');
            const waitingCounter = document.getElementById('live-waiting-counter');
            const waitingStrip = document.getElementById('live-waiting-strip');
            if (!grid) return;

            try {
                const res = await fetch('/live-queue', { cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();

                const working = Array.isArray(data.working_queues) ? data.working_queues : [];
                const maxSlots = data.max_slots || 5;

                if (slotCounter) slotCounter.innerText = `${working.length} / ${maxSlots}`;
                if (waitingCounter) waitingCounter.innerText = data.waiting_count ?? 0;

                const cards = [];
                for (let i = 0; i < maxSlots; i++) {
                    const item = working[i];
                    if (item) {
                        cards.push(`
                            <div class="p-3.5 rounded-xl bg-[#191919] border border-orange-500/40 flex flex-col justify-between gap-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-sm font-black text-orange-400">${item.queue_label}</span>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-orange-950 text-orange-300 border border-orange-800/40">Dikerjakan</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-white truncate">${item.nopol_masked}</p>
                                    <p class="text-[11px] text-gray-400 truncate">${item.service_package}</p>
                                </div>
                            </div>
                        `);
                    } else {
                        cards.push(`
                            <div class="p-3.5 rounded-xl bg-[#141414] border border-dashed border-[#2a2a2a] flex flex-col items-center justify-center text-center min-h-[92px]">
                                <span class="text-[11px] font-semibold text-gray-500">Slot #${i + 1} Kosong</span>
                                <span class="text-[10px] text-gray-600 mt-0.5">Siap dipanggil</span>
                            </div>
                        `);
                    }
                }
                grid.innerHTML = cards.join('');

                const waiting = Array.isArray(data.waiting_queues) ? data.waiting_queues : [];
                if (waitingStrip) {
                    if (waiting.length === 0) {
                        waitingStrip.innerHTML = `<span class="text-[11px] font-semibold text-gray-500 uppercase">Antrean Menunggu:</span><span class="text-xs text-gray-500">Tidak ada antrean menunggu</span>`;
                    } else {
                        const badges = waiting.map(w => `<span class="px-2 py-0.5 rounded bg-[#222] border border-[#333] font-mono text-[11px] text-amber-300">${w.queue_label} (${w.nopol_masked})</span>`).join('');
                        waitingStrip.innerHTML = `<span class="text-[11px] font-semibold text-gray-500 uppercase">Antrean Menunggu:</span>${badges}`;
                    }
                }
            } catch (err) {
                // Diamkan error polling sementara agar tidak mengganggu UI
            }
        }

        function openModal(type) {
            const modal = document.getElementById('app-modal');
            const content = document.getElementById('modal-content');
            if (!modal || !content) return;
            modal.classList.remove('hidden');

            if (type === 'login') {
                content.innerHTML = `
                    <h2 class="text-3xl font-extrabold text-white mb-1 tracking-tight">Masuk</h2>
                    <p class="text-sm text-gray-400 mb-6">Masuk untuk booking dan melihat riwayat servis.</p>
                    <form onsubmit="submitLogin(event)" class="space-y-4">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2 tracking-wider">EMAIL</label>
                            <input type="email" id="login-email" name="email" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-lg px-4 py-3 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2 tracking-wider">PASSWORD</label>
                            <input type="password" id="login-password" name="password" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-lg px-4 py-3 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-[#a81c24] hover:bg-red-700 text-white font-bold rounded-xl transition-all text-sm mt-2">
                            Masuk
                        </button>
                    </form>
                    <p class="text-center text-sm text-gray-400 mt-6">
                        Belum punya akun? <button onclick="openModal('daftar')" class="text-white font-semibold underline underline-offset-2 hover:text-red-500">Daftar</button>
                    </p>
                `;
            } else if (type === 'daftar') {
                content.innerHTML = `
                    <h2 class="text-3xl font-extrabold text-white mb-1 tracking-tight">Daftar Akun</h2>
                    <p class="text-sm text-gray-400 mb-6">Buat akun pelanggan untuk booking servis.</p>
                    <form onsubmit="submitRegister(event)" class="space-y-4">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2 tracking-wider">NAMA LENGKAP</label>
                            <input type="text" id="reg-name" name="name" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-lg px-4 py-3 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2 tracking-wider">EMAIL</label>
                            <input type="email" id="reg-email" name="email" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-lg px-4 py-3 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-2 tracking-wider">PASSWORD</label>
                            <input type="password" id="reg-password" name="password" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-lg px-4 py-3 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-[#a81c24] hover:bg-red-700 text-white font-bold rounded-xl transition-all text-sm mt-2">
                            Daftar
                        </button>
                    </form>
                    <p class="text-center text-sm text-gray-400 mt-6">
                        Sudah punya akun? <button onclick="openModal('login')" class="text-white font-semibold underline underline-offset-2 hover:text-red-500">Masuk</button>
                    </p>
                `;
            }
        }

        function openBookingModal(packageName) {
            const modal = document.getElementById('app-modal');
            const content = document.getElementById('modal-content');
            if (!modal || !content) return;
            modal.classList.remove('hidden');

            const userName = "{{ Auth::user()->name ?? '' }}";
            const userPhone = "{{ Auth::user()->phone ?? '' }}";
            @php
                $defaultVehicle = Auth::check() ? Auth::user()->vehicles()->where('is_default', true)->first() : null;
            @endphp
            const defaultVehicleName = "{{ $defaultVehicle->name ?? '' }}";
            const defaultNopol = "{{ $defaultVehicle->nopol ?? '' }}";
            const todayDate = new Date().toISOString().split('T')[0];

            content.innerHTML = `
                <div class="flex items-center justify-between border-b border-[#262626] pb-4 mb-5">
                    <div>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-red-400 bg-red-950/60 border border-red-800/40 px-2.5 py-1 rounded-md mb-1.5">Formulir Reservasi</span>
                        <h2 class="text-2xl font-extrabold text-white tracking-tight">Booking Servis</h2>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-red-950/60 border border-red-800/40 flex items-center justify-center text-red-500">
                        <i class="fa-solid fa-calendar-check text-lg"></i>
                    </div>
                </div>

                <div class="bg-[#1e1e1e] border border-[#2d2d2d] rounded-xl p-3.5 mb-5 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] text-gray-400">Paket Layanan Dipilih</p>
                        <p class="text-sm font-bold text-red-400">${packageName}</p>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-400 bg-emerald-950/60 border border-emerald-800/40 px-2.5 py-1 rounded-full shrink-0">
                        Garansi 30 Hari
                    </span>
                </div>

                <form onsubmit="handleFormSubmit(event, '${packageName}')" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">NAMA PEMILIK</label>
                            <input type="text" id="book-name" value="${userName}" required class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm transition-colors" placeholder="Nama lengkap">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">NO. WHATSAPP</label>
                            <input type="text" id="book-phone" value="${userPhone}" required class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm transition-colors" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">MERK / MODEL MOBIL</label>
                            <input type="text" id="book-vehicle" value="${defaultVehicleName}" required class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm transition-colors" placeholder="Honda HRV">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">NOMOR POLISI</label>
                            <input type="text" id="book-nopol" value="${defaultNopol}" required class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm uppercase transition-colors" placeholder="B 1234 XYZ">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">TANGGAL SERVIS</label>
                            <input type="date" id="book-date" value="${todayDate}" min="${todayDate}" required class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm transition-colors">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">JAM KEDATANGAN</label>
                            <select id="book-time" class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-white focus:outline-none text-sm transition-colors">
                                <option value="08:30 WIB">08:30 WIB</option>
                                <option value="10:00 WIB" selected>10:00 WIB</option>
                                <option value="13:00 WIB">13:00 WIB</option>
                                <option value="15:00 WIB">15:00 WIB</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 mb-1.5 tracking-wider">CATATAN / KELUHAN KENDARAAN (OPSIONAL)</label>
                        <textarea id="book-notes" rows="2" class="w-full bg-[#222222] border border-[#2f2f2f] focus:border-red-600 rounded-xl px-3.5 py-2 text-white focus:outline-none text-sm transition-colors" placeholder="Contoh: Bunyi kaki-kaki depan saat jalan rusak..."></textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-900/40 active:scale-[0.99] transition-all text-sm flex items-center justify-center gap-2 mt-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Konfirmasi Booking Sekarang</span>
                    </button>
                </form>
            `;
        }

        function openAllServicesModal() {
            window.location.href = "{{ route('booking.create', ['paket' => 'Konsultasi & Layanan Umum']) }}";
        }

        function closeModal() {
            const modal = document.getElementById('app-modal');
            if (modal) modal.classList.add('hidden');
        }

        async function handleFormSubmit(e, packageName) {
            e.preventDefault();
            const customer_name = document.getElementById('book-name').value;
            const customer_phone = document.getElementById('book-phone').value;
            const vehicle_name = document.getElementById('book-vehicle').value;
            const nopol = document.getElementById('book-nopol').value;
            const booking_date = document.getElementById('book-date').value;
            const booking_time = document.getElementById('book-time').value;
            const notes = document.getElementById('book-notes').value;

            const finalPackage = notes ? `${packageName} (${notes})` : packageName;

            try {
                const res = await fetch('/booking', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_name,
                        customer_phone,
                        vehicle_name,
                        nopol,
                        service_package: finalPackage,
                        booking_date,
                        booking_time
                    })
                });
                const data = await res.json();
                if (res.ok) {
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message || 'Gagal mengirim booking!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // AJAX Request Login
        async function submitLogin(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const res = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await res.json();
                if (res.ok) {
                    showNotification(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect_url || '/';
                    }, 1000);
                } else {
                    showNotification(data.message || 'Login gagal!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // AJAX Request Register
        async function submitRegister(e) {
            e.preventDefault();
            const name = document.getElementById('reg-name').value;
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;

            try {
                const res = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name, email, password })
                });

                const data = await res.json();
                if (res.ok) {
                    showNotification(data.message, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showNotification(data.message || 'Pendaftaran gagal!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        function showNotification(msg, type = 'success') {
            closeModal();
            const banner = document.createElement('div');
            banner.className = `fixed bottom-6 right-6 z-50 ${type === 'success' ? 'bg-red-600 shadow-red-900/50' : 'bg-amber-600 shadow-amber-900/50'} text-white px-6 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 text-sm font-semibold border border-white/10`;
            banner.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} text-lg"></i> <span>${msg}</span>`;
            document.body.appendChild(banner);
            setTimeout(() => banner.remove(), 4000);
        }
    </script>
</body>
</html>