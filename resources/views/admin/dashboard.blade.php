<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Garuda Sakti Motor</title>
    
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111111;
            color: #ffffff;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #2e2e2e; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #dc2626; }
    </style>
</head>
<body class="bg-darkBg text-white antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR MENU -->
    <aside class="w-64 bg-[#141414] border-r border-darkBorder flex flex-col justify-between hidden md:flex shrink-0">
        <div>
            <!-- Logo Header -->
            <div class="h-20 flex items-center gap-2 px-6 border-b border-darkBorder">
                <span class="text-lg font-black tracking-tight text-white">Garuda Sakti</span>
                <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
            </div>

            <!-- Menu List -->
            <div class="p-4 space-y-6 overflow-y-auto">
                <div>
                    <p class="text-[10px] font-bold tracking-widest text-gray-500 uppercase px-3 mb-2">ADMIN</p>
                    <nav class="space-y-1">
                        <!-- Ringkasan -->
                        <button onclick="switchTab('ringkasan')" id="nav-ringkasan" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm transition-all text-left">
                            <i class="fa-solid fa-border-all w-5 text-center"></i>
                            <span>Ringkasan</span>
                        </button>

                        <!-- Booking Masuk -->
                        <button onclick="switchTab('booking')" id="nav-booking" class="sidebar-nav w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-inbox w-5 text-center group-hover:text-red-500 transition-colors"></i>
                                <span>Booking Masuk</span>
                            </div>
                            <span class="bg-red-950 text-red-400 text-xs font-bold px-2 py-0.5 rounded-full border border-red-800/40">{{ $pendingCount }}</span>
                        </button>

                        <!-- Antrean Servis -->
                        <button onclick="switchTab('antrean')" id="nav-antrean" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <i class="fa-solid fa-list-check w-5 text-center group-hover:text-red-500 transition-colors"></i>
                            <span>Antrean Servis</span>
                        </button>

                        <!-- Pembayaran -->
                        <button onclick="switchTab('pembayaran')" id="nav-pembayaran" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <i class="fa-regular fa-credit-card w-5 text-center group-hover:text-red-500 transition-colors"></i>
                            <span>Pembayaran</span>
                        </button>
                    </nav>
                </div>

                <div>
                    <p class="text-[10px] font-bold tracking-widest text-gray-500 uppercase px-3 mb-2">KELOLA</p>
                    <nav class="space-y-1">
                        <!-- Pelanggan -->
                        <button onclick="switchTab('pelanggan')" id="nav-pelanggan" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <i class="fa-solid fa-users w-5 text-center group-hover:text-red-500 transition-colors"></i>
                            <span>Pelanggan</span>
                        </button>

                        <!-- Layanan & Promo -->
                        <button onclick="switchTab('layanan')" id="nav-layanan" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <i class="fa-solid fa-wrench w-5 text-center group-hover:text-red-500 transition-colors"></i>
                            <span>Layanan & Promo</span>
                        </button>

                        <!-- Pengaturan -->
                        <button onclick="switchTab('pengaturan')" id="nav-pengaturan" class="sidebar-nav w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left group">
                            <i class="fa-solid fa-gear w-5 text-center group-hover:text-red-500 transition-colors"></i>
                            <span>Pengaturan</span>
                        </button>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Admin Profile & Logout -->
        <div class="p-4 border-t border-darkBorder space-y-2">
            <a href="/" class="flex items-center gap-3 px-3 py-2 text-xs text-gray-400 hover:text-white transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Lihat Landing Page</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-red-950/40 hover:bg-red-600 text-red-400 hover:text-white font-semibold text-sm transition-all">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                    <span>Logout Admin</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Header -->
        <header class="h-20 bg-[#141414] border-b border-darkBorder flex items-center justify-between px-6 sm:px-8 shrink-0">
            <div>
                <h1 id="page-title" class="text-xl font-bold text-white">Ringkasan Bengkel</h1>
                <p class="text-xs text-gray-400">Panel Kontrol Admin Garuda Sakti Motor</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 bg-darkCard border border-darkBorder px-4 py-2 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-red-600 flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-xs font-bold text-white leading-none">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-red-500 font-semibold uppercase mt-0.5">Admin Bengkel</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Tab Content -->
        <main class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-8">
            
            <!-- TAB 1: RINGKASAN & BOOKING MASUK (DARI DATABASE) -->
            <div id="content-ringkasan" class="tab-content space-y-8">
                
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Booking Masuk</p>
                            <i class="fa-solid fa-inbox text-red-500 text-lg"></i>
                        </div>
                        <h3 class="text-3xl font-black text-white">{{ $pendingCount }}</h3>
                        <p class="text-[11px] text-amber-500 mt-2"><i class="fa-solid fa-clock"></i> Membutuhkan konfirmasi</p>
                    </div>

                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Antrean Hari Ini</p>
                            <i class="fa-solid fa-list-check text-red-500 text-lg"></i>
                        </div>
                        <h3 class="text-3xl font-black text-white">{{ $activeQueueCount }}</h3>
                        <p class="text-[11px] text-emerald-400 mt-2"><i class="fa-solid fa-circle-check"></i> Antre & Dikerjakan</p>
                    </div>

                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pelanggan</p>
                            <i class="fa-solid fa-users text-red-500 text-lg"></i>
                        </div>
                        <h3 class="text-3xl font-black text-white">{{ $totalCustomers }}</h3>
                        <p class="text-[11px] text-gray-400 mt-2">Akun pelanggan terdaftar</p>
                    </div>

                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Booking</p>
                            <i class="fa-solid fa-calendar-check text-red-500 text-lg"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white">{{ $bookings->count() }}</h3>
                        <p class="text-[11px] text-emerald-400 mt-2"><i class="fa-solid fa-database"></i> Tersimpan di database</p>
                    </div>
                </div>

                <!-- Tabel Booking Masuk Terbaru -->
                <div class="bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-[#262626] flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-white">Daftar Booking Servis Masuk</h2>
                            <p class="text-xs text-gray-400">Kelola persetujuan booking dan status pengerjaan bengkel</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                    <th class="px-6 py-4">Kode</th>
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Kendaraan</th>
                                    <th class="px-6 py-4">Paket Layanan</th>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#262626]">
                                @forelse($bookings as $b)
                                <tr id="row-{{ $b->id }}" class="hover:bg-[#1a1a1a] transition-colors {{ $b->status === 'ditolak' ? 'opacity-40' : '' }}">
                                    <td class="px-6 py-4 font-mono font-bold text-red-500">{{ $b->booking_code }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-white">{{ $b->customer_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $b->customer_phone }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-white">{{ $b->vehicle_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $b->nopol }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-200">{{ $b->service_package }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-white">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-400">{{ $b->booking_time }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span id="badge-{{ $b->id }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold 
                                            {{ $b->status === 'menunggu' ? 'bg-amber-950 text-amber-400 border border-amber-800/40' : '' }}
                                            {{ $b->status === 'antre' ? 'bg-blue-950 text-blue-400 border border-blue-800/40' : '' }}
                                            {{ $b->status === 'dikerjakan' ? 'bg-orange-950 text-orange-400 border border-orange-800/40' : '' }}
                                            {{ $b->status === 'selesai' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800/40' : '' }}
                                            {{ $b->status === 'ditolak' ? 'bg-red-950 text-red-400 border border-red-800/40' : '' }}">
                                            {{ ucfirst($b->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div id="action-{{ $b->id }}" class="flex flex-wrap items-center justify-center gap-2">
                                            @php
                                                $waConfirm = \App\Helpers\WhatsAppHelper::confirmBookingUrl($b, $setting ?? null);
                                                $waDone = \App\Helpers\WhatsAppHelper::serviceDoneUrl($b, $setting ?? null);
                                                $waReceipt = \App\Helpers\WhatsAppHelper::paidReceiptUrl($b, $setting ?? null);
                                            @endphp

                                            {{-- Tombol Status Booking --}}
                                            @if($b->status === 'menunggu')
                                                <button onclick="updateBookingStatus({{ $b->id }}, 'antre')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition-all shadow-md">
                                                    <i class="fa-solid fa-check mr-1"></i> Konfirmasi
                                                </button>
                                                <button onclick="updateBookingStatus({{ $b->id }}, 'ditolak')" class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-600/30 rounded-lg text-xs font-semibold transition-all">
                                                    <i class="fa-solid fa-xmark mr-1"></i> Tolak
                                                </button>
                                            @elseif($b->status === 'antre')
                                                <button onclick="updateBookingStatus({{ $b->id }}, 'dikerjakan')" class="px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-xs font-semibold transition-all">
                                                    Mulai Kerjakan
                                                </button>
                                            @elseif($b->status === 'dikerjakan')
                                                <button onclick="updateBookingStatus({{ $b->id }}, 'selesai')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition-all">
                                                    Tandai Selesai
                                                </button>
                                            @else
                                                <span class="text-xs text-gray-500 font-medium">{{ ucfirst($b->status) }}</span>
                                            @endif

                                            {{-- Tombol WA Konfirmasi Booking --}}
                                            @if($waConfirm)
                                                <a href="{{ $waConfirm }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-500/15 text-emerald-300 border border-emerald-500/40 text-xs font-semibold hover:bg-emerald-500/25 transition">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                    <span>WA Konfirmasi</span>
                                                </a>
                                            @else
                                                <button type="button" disabled title="Nomor WhatsApp pelanggan belum diisi"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-zinc-800/80 text-zinc-500 border border-zinc-700/60 text-xs font-medium cursor-not-allowed">
                                                    <span>WA Kosong</span>
                                                </button>
                                            @endif

                                            {{-- Tombol WA Notifikasi Servis Selesai --}}
                                            @if(in_array($b->status, ['antre', 'dikerjakan', 'selesai']) && $waDone)
                                                <a href="{{ $waDone }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-500/15 text-sky-300 border border-sky-500/40 text-xs font-semibold hover:bg-sky-500/25 transition">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                    <span>WA Selesai</span>
                                                </a>
                                            @endif

                                            {{-- Tombol WA Kirim Struk Lunas --}}
                                            @if($b->payment_status === 'lunas' && $waReceipt)
                                                <a href="{{ $waReceipt }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-500/15 text-red-300 border border-red-500/40 text-xs font-semibold hover:bg-red-500/25 transition">
                                                    <i class="fa-solid fa-receipt"></i>
                                                    <span>WA Struk</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada data booking masuk di database.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: ANTREAN SERVIS (STATUS: ANTREE & DIKERJAKAN) -->
            <div id="content-antrean" class="tab-content hidden space-y-6">
                <div class="bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-[#262626]">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-bold text-white">Antrean Servis Aktif</h2>
                                <p class="text-xs text-gray-400">Kendaraan yang sedang mengantre atau dalam proses pengerjaan mekanik (reset harian 1-100)</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-orange-950/70 text-orange-300 border border-orange-700/40">
                                Dikerjakan: {{ $queueBookings->where('status', 'dikerjakan')->count() }} / 5 Slot
                            </span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                    <th class="px-6 py-4">No. Antre</th>
                                    <th class="px-6 py-4">Kode</th>
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Kendaraan</th>
                                    <th class="px-6 py-4">Paket Layanan</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#262626]">
                                @forelse($queueBookings as $qb)
                                @php
                                    $qNum = $qb->queue_number ? '#' . str_pad((string) $qb->queue_number, 2, '0', STR_PAD_LEFT) : '--';
                                @endphp
                                <tr class="hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4 font-mono font-black text-amber-400">{{ $qNum }}</td>
                                    <td class="px-6 py-4 font-mono font-bold text-red-500">{{ $qb->booking_code }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-white">{{ $qb->customer_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $qb->customer_phone }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-white">{{ $qb->vehicle_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $qb->nopol }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-200">{{ $qb->service_package }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $qb->status === 'antre' ? 'bg-blue-950 text-blue-400 border border-blue-800/40' : 'bg-orange-950 text-orange-400 border border-orange-800/40' }}">
                                            {{ ucfirst($qb->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($qb->status === 'antre')
                                            <button onclick="updateBookingStatus({{ $qb->id }}, 'dikerjakan')" class="px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-xs font-semibold transition-all">
                                                Mulai Kerjakan
                                            </button>
                                        @elseif($qb->status === 'dikerjakan')
                                            <button onclick="updateBookingStatus({{ $qb->id }}, 'selesai')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition-all">
                                                Tandai Selesai
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500 text-sm">Tidak ada kendaraan dalam antrean aktif saat ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PELANGGAN TERDAFTAR -->
            <div id="content-pelanggan" class="tab-content hidden space-y-6">
                <div class="bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-[#262626]">
                        <h2 class="text-lg font-bold text-white">Daftar Pelanggan Terdaftar</h2>
                        <p class="text-xs text-gray-400">Data akun pelanggan, jumlah mobil tersimpan, dan riwayat booking</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                    <th class="px-6 py-4">Pelanggan</th>
                                    <th class="px-6 py-4">Kontak</th>
                                    <th class="px-6 py-4 text-center">Jumlah Mobil</th>
                                    <th class="px-6 py-4 text-center">Total Booking</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#262626]">
                                @forelse($customers as $cust)
                                <tr class="hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $cust->avatar ?? 'https://placehold.co/80x80/dc2626/ffffff?text=' . strtoupper(substr($cust->name, 0, 1)) }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover border border-[#333]">
                                            <div>
                                                <p class="font-semibold text-white">{{ $cust->name }}</p>
                                                <p class="text-xs text-gray-400">{{ $cust->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-300 text-xs">{{ $cust->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center font-bold text-white">{{ $cust->vehicles_count ?? 0 }}</td>
                                    <td class="px-6 py-4 text-center font-bold text-red-400">{{ $cust->bookings_count ?? 0 }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada akun pelanggan terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: PEMBAYARAN & REKAP KEUANGAN -->
            <div id="content-pembayaran" class="tab-content hidden space-y-6">
                <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pemasukan Lunas</p>
                        <h3 class="text-3xl font-black text-emerald-400 mt-1">Rp{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <i class="fa-solid fa-sack-dollar text-3xl text-emerald-500"></i>
                </div>

                <div class="bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-[#262626]">
                        <h2 class="text-lg font-bold text-white">Transaksi Servis Selesai</h2>
                        <p class="text-xs text-gray-400">Input biaya servis dan konfirmasi status pembayaran pelanggan</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                    <th class="px-6 py-4">Kode</th>
                                    <th class="px-6 py-4">Pelanggan & Mobil</th>
                                    <th class="px-6 py-4">Part &amp; Jasa</th>
                                    <th class="px-6 py-4">Status Bayar</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#262626]">
                                @forelse($completedBookings as $cb)
                                @php
                                    $rawItems = $cb->invoice_items ?? [];
                                    $items = is_string($rawItems) ? json_decode($rawItems, true) : (is_array($rawItems) ? $rawItems : []);
                                    $isPaid = ($cb->payment_status ?? 'belum_lunas') === 'lunas';
                                    $cashierPayload = [
                                        'id'             => $cb->id,
                                        'code'           => $cb->booking_code,
                                        'customer'       => $cb->customer_name,
                                        'vehicle'        => $cb->vehicle_name,
                                        'nopol'          => $cb->nopol,
                                        'package'        => $cb->service_package,
                                        'total_price'    => (float) ($cb->total_price ?? 0),
                                        'payment_status' => $cb->payment_status ?? 'belum_lunas',
                                        'payment_method' => $cb->payment_method ?? 'Tunai',
                                        'invoice_items'  => $items,
                                        'invoice_url'    => route('admin.booking.invoice', $cb->id),
                                        'wa_done_url'    => \App\Helpers\WhatsAppHelper::serviceDoneUrl($cb, $setting ?? null),
                                    ];
                                @endphp
                                <tr class="hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-red-500">{{ $cb->booking_code }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-white">{{ $cb->customer_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $cb->vehicle_name }} ({{ $cb->nopol }})</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-200 text-xs space-y-1">
                                        @if(!empty($items))
                                            @foreach($items as $it)
                                                <div class="flex items-center justify-between gap-2 bg-[#1c1c1c] border border-[#2a2a2a] px-2.5 py-1 rounded-lg">
                                                    <span class="truncate">{{ strtoupper($it['type'] ?? 'jasa') }} - {{ $it['name'] ?? '-' }} x{{ $it['qty'] ?? 1 }}</span>
                                                    <span class="font-mono text-gray-300 shrink-0">Rp{{ number_format((float)($it['subtotal'] ?? 0), 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                            <div class="flex items-center justify-between pt-1 px-1 text-[11px] font-bold text-emerald-400">
                                                <span>Total</span>
                                                <span class="font-mono">Rp{{ number_format((float)($cb->total_price ?? 0), 0, ',', '.') }}</span>
                                            </div>
                                        @else
                                            <p class="text-gray-200">{{ $cb->service_package }}</p>
                                            <p class="text-[11px] text-gray-400 font-mono">Total: Rp{{ number_format((float)($cb->total_price ?? 0), 0, ',', '.') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($isPaid)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-400 border border-emerald-800/40 whitespace-nowrap shrink-0">Lunas</span>
                                            <p class="text-[10px] text-gray-400 mt-1 whitespace-nowrap">{{ $cb->payment_method ?? 'Tunai' }}</p>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-950 text-amber-400 border border-amber-800/40 whitespace-nowrap shrink-0">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($isPaid)
                                            <div class="inline-flex flex-col items-center gap-1.5">
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-950/70 text-emerald-300 border border-emerald-700/40 rounded-lg text-xs font-semibold whitespace-nowrap shrink-0">
                                                    <i class="fa-solid fa-lock text-[11px]"></i>
                                                    <span>Terkunci Lunas</span>
                                                </span>
                                                <a href="{{ route('admin.booking.invoice', $cb->id) }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1 px-2.5 py-1 bg-[#222222] hover:bg-[#2c2c2c] text-gray-200 border border-[#363636] rounded-lg text-[11px] font-medium whitespace-nowrap transition">
                                                    <i class="fa-solid fa-print"></i>
                                                    <span>Invoice</span>
                                                </a>
                                            </div>
                                        @else
                                            <button type="button" data-booking="{{ json_encode($cashierPayload) }}" onclick="openCashierModal(JSON.parse(this.dataset.booking))" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold whitespace-nowrap transition-all">
                                                Mode Kasir
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada servis berstatus selesai.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 5: KELOLA LAYANAN & PROMO (CRUD KE DATABASE) -->
            <div id="content-layanan" class="tab-content hidden space-y-8">
                <!-- Bagian Layanan Bengkel -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl space-y-4">
                        <div>
                            <h2 class="text-base font-bold text-white">Tambah Layanan Baru</h2>
                            <p class="text-xs text-gray-400">Akan langsung tampil di bagian Layanan Kami</p>
                        </div>
                        <form onsubmit="addService(event)" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">NAMA LAYANAN</label>
                                <input type="text" id="srv-name" placeholder="cth: Spooring & Balancing" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 mb-1">DURASI</label>
                                    <input type="text" id="srv-duration" placeholder="cth: 1 jam" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 mb-1">HARGA MULAI (RP)</label>
                                    <input type="number" id="srv-price" placeholder="250000" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                                </div>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl transition-all">
                                <i class="fa-solid fa-plus mr-1"></i> Simpan Layanan
                            </button>
                        </form>
                    </div>

                    <div class="lg:col-span-2 bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                        <div class="p-6 border-b border-[#262626]">
                            <h2 class="text-base font-bold text-white">Daftar Layanan Aktif</h2>
                            <p class="text-xs text-gray-400">Kelola paket servis yang tersedia di landing page</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                        <th class="px-6 py-3.5">Layanan</th>
                                        <th class="px-6 py-3.5">Durasi</th>
                                        <th class="px-6 py-3.5">Harga</th>
                                        <th class="px-6 py-3.5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#262626]">
                                    @forelse($services as $srv)
                                    <tr class="hover:bg-[#1a1a1a] transition-colors">
                                        <td class="px-6 py-3.5 font-semibold text-white">{{ $srv->name }}</td>
                                        <td class="px-6 py-3.5 text-gray-400 text-xs">{{ $srv->duration }}</td>
                                        <td class="px-6 py-3.5 font-bold text-white">Rp{{ number_format($srv->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-3.5 text-center">
                                            <button onclick="deleteService({{ $srv->id }})" class="px-3 py-1.5 bg-red-950/60 hover:bg-red-600 text-red-400 hover:text-white border border-red-800/40 rounded-lg text-xs font-semibold transition-all">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-6 text-center text-gray-500 text-xs">Belum ada layanan di database.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bagian Promo Spesial -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-[#161616] border border-[#262626] p-6 rounded-2xl space-y-4">
                        <div>
                            <h2 class="text-base font-bold text-white">Tambah Promo Baru</h2>
                            <p class="text-xs text-gray-400">Akan langsung tampil di bagian Penawaran Spesial</p>
                        </div>
                        <form onsubmit="addPromo(event)" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">BADGE PROMO</label>
                                <input type="text" id="prm-badge" placeholder="cth: DISKON 20% atau GRATIS" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">JUDUL PROMO</label>
                                <input type="text" id="prm-title" placeholder="cth: Servis Berkala Akhir Tahun" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">DESKRIPSI / SYARAT</label>
                                <input type="text" id="prm-desc" placeholder="cth: Berlaku hingga 31 Desember 2026" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl transition-all">
                                <i class="fa-solid fa-plus mr-1"></i> Simpan Promo
                            </button>
                        </form>
                    </div>

                    <div class="lg:col-span-2 bg-[#161616] border border-[#262626] rounded-2xl overflow-hidden">
                        <div class="p-6 border-b border-[#262626]">
                            <h2 class="text-base font-bold text-white">Daftar Promo Aktif</h2>
                            <p class="text-xs text-gray-400">Kelola promo yang muncul di landing page</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
                                        <th class="px-6 py-3.5">Badge</th>
                                        <th class="px-6 py-3.5">Judul & Deskripsi</th>
                                        <th class="px-6 py-3.5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#262626]">
                                    @forelse($promos as $prm)
                                    <tr class="hover:bg-[#1a1a1a] transition-colors">
                                        <td class="px-6 py-3.5">
                                            <span class="px-2.5 py-1 bg-red-950 text-red-400 border border-red-800/40 rounded-lg text-xs font-bold">{{ $prm->badge }}</span>
                                        </td>
                                        <td class="px-6 py-3.5">
                                            <p class="font-semibold text-white">{{ $prm->title }}</p>
                                            <p class="text-xs text-gray-400">{{ $prm->description }}</p>
                                        </td>
                                        <td class="px-6 py-3.5 text-center">
                                            <button onclick="deletePromo({{ $prm->id }})" class="px-3 py-1.5 bg-red-950/60 hover:bg-red-600 text-red-400 hover:text-white border border-red-800/40 rounded-lg text-xs font-semibold transition-all">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-6 text-center text-gray-500 text-xs">Belum ada promo aktif di database.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 6: PENGATURAN BENGKEL -->
            <div id="content-pengaturan" class="tab-content hidden space-y-6">
                <div class="bg-[#161616] border border-[#262626] p-6 sm:p-8 rounded-2xl max-w-3xl">
                    <h2 class="text-lg font-bold text-white mb-1">Pengaturan Profil & Kontak Bengkel</h2>
                    <p class="text-xs text-gray-400 mb-6">Perubahan yang disimpan akan langsung muncul pada bagian Tentang Kami & Footer di Landing Page</p>

                    <form onsubmit="saveSettings(event)" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1.5">NAMA BENGKEL</label>
                                <input type="text" id="set-name" value="{{ $setting->workshop_name ?? 'Garuda Sakti Motor' }}" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1.5">JAM OPERASIONAL</label>
                                <input type="text" id="set-hours" value="{{ $setting->operational_hours ?? 'Senin - Minggu: 08.00 - 17.00 WIB' }}" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1.5">ALAMAT LENGKAP BENGKEL</label>
                            <textarea id="set-address" rows="2" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">{{ $setting->address ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1.5">TELEPON / WHATSAPP</label>
                                <input type="text" id="set-phone" value="{{ $setting->phone ?? '085716851004' }}" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1.5">EMAIL RESMI</label>
                                <input type="email" id="set-email" value="{{ $setting->email ?? 'garudasaktimotor@gmail.com' }}" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1.5">INSTAGRAM</label>
                                <input type="text" id="set-ig" value="{{ $setting->instagram ?? '@garudasaktimotor' }}" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-lg px-4 py-2.5 text-xs text-white focus:outline-none">
                            </div>
                        </div>

                        <div class="pt-3">
                            <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl shadow-lg shadow-red-900/30 transition-all">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PLACEHOLDER CONTENT FOR OTHER TABS -->
            <div id="content-placeholder" class="hidden bg-[#161616] border border-[#262626] p-12 rounded-2xl text-center">
                <i class="fa-solid fa-screwdriver-wrench text-4xl text-red-500 mb-4"></i>
                <h2 id="placeholder-title" class="text-2xl font-bold text-white mb-2">Halaman Sedang Dikembangkan</h2>
                <p class="text-gray-400 text-sm max-w-md mx-auto mb-6">Fitur manajemen detail untuk menu ini siap dihubungkan dengan database transaksi Laravel Anda.</p>
                <button onclick="switchTab('ringkasan')" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl text-xs transition-all">
                    Kembali ke Ringkasan
                </button>
            </div>

        </main>
    </div>

    <!-- MODAL MODE KASIR (INPUT ITEM + KEMBALIAN + CETAK CONTINUOUS FORM) -->
    <div id="cashier-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-3xl bg-[#161616] border border-[#2b2b2b] rounded-2xl shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
            <div class="px-6 py-4 bg-[#1b1b1b] border-b border-[#2b2b2b] flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-red-400">Mode Kasir &amp; Checkout</span>
                    <h3 id="cashier-title" class="text-lg font-bold text-white">Transaksi Servis</h3>
                    <p id="cashier-subtitle" class="text-xs text-gray-400">-</p>
                </div>
                <button type="button" onclick="closeCashierModal()" class="w-9 h-9 rounded-xl bg-[#242424] hover:bg-[#303030] text-gray-300 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                <!-- Quick-Add Sparepart / Jasa Umum -->
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase mb-2">Quick-Add Item Umum</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="addCashierRow('Oli Mesin 4L', 'part', 1, 320000)" class="px-3 py-1.5 rounded-lg bg-[#222] hover:bg-[#2c2c2c] border border-[#333] text-xs text-gray-200">+ Oli Mesin (320rb)</button>
                        <button type="button" onclick="addCashierRow('Filter Oli', 'part', 1, 65000)" class="px-3 py-1.5 rounded-lg bg-[#222] hover:bg-[#2c2c2c] border border-[#333] text-xs text-gray-200">+ Filter Oli (65rb)</button>
                        <button type="button" onclick="addCashierRow('Jasa Tune Up', 'jasa', 1, 250000)" class="px-3 py-1.5 rounded-lg bg-[#222] hover:bg-[#2c2c2c] border border-[#333] text-xs text-gray-200">+ Jasa Tune Up (250rb)</button>
                        <button type="button" onclick="addCashierRow('', 'part', 1, 0)" class="px-3 py-1.5 rounded-lg bg-red-950/50 hover:bg-red-900/60 border border-red-800/40 text-xs text-red-300 font-semibold">+ Baris Manual</button>
                    </div>
                </div>

                <!-- Tabel Item Kasir -->
                <div class="border border-[#262626] rounded-xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#1e1e1e] text-gray-400 uppercase">
                            <tr>
                                <th class="px-3 py-2.5">Uraian Item</th>
                                <th class="px-3 py-2.5 w-24">Jenis</th>
                                <th class="px-3 py-2.5 w-20">Qty</th>
                                <th class="px-3 py-2.5 w-32">Harga</th>
                                <th class="px-3 py-2.5 w-12 text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="cashier-items-body" class="divide-y divide-[#262626] bg-[#141414]"></tbody>
                    </table>
                </div>

                <!-- Metode Bayar & Kalkulasi Kembalian -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#1c1c1c] border border-[#2a2a2a] p-4 rounded-xl">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Metode Bayar</label>
                        <select id="cashier-payment-method" onchange="calculateCashierChange()" class="w-full bg-[#242424] border border-[#363636] rounded-lg px-3 py-2 text-xs text-white">
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet / QRIS">E-Wallet / QRIS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Uang Diterima (Rp)</label>
                        <input type="number" id="cashier-paid-amount" oninput="calculateCashierChange()" placeholder="0" class="w-full bg-[#242424] border border-[#363636] rounded-lg px-3 py-2 text-xs text-white">
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="text-[11px] text-gray-400">Kembalian</span>
                        <span id="cashier-change-display" class="text-base font-black text-emerald-400">Rp 0</span>
                    </div>
                </div>

                <!-- Total Akhir -->
                <div class="flex items-center justify-between pt-2">
                    <span class="text-sm font-semibold text-gray-300">Total Tagihan</span>
                    <span id="cashier-grand-total" class="text-2xl font-black text-white">Rp 0</span>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#1b1b1b] border-t border-[#2b2b2b] flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <a id="cashier-wa-done-btn" href="#" target="_blank" rel="noopener noreferrer" class="hidden px-3.5 py-2 rounded-xl bg-sky-500/15 text-sky-300 border border-sky-500/40 text-xs font-semibold">
                        WA Selesai
                    </a>
                    <a id="cashier-invoice-btn" href="#" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-xl bg-[#262626] hover:bg-[#323232] text-gray-200 border border-[#3a3a3a] text-xs font-semibold">
                        <i class="fa-solid fa-print mr-1"></i> Cetak Continuous Form
                    </a>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeCashierModal()" class="px-4 py-2 rounded-xl bg-[#262626] text-gray-300 text-xs font-medium">Tutup</button>
                    <button type="button" id="btn-submit-cashier" onclick="submitCashierModal()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        Bayar &amp; Kunci Lunas
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC ADMIN DASHBOARD -->
    <script>
        function switchTab(tab) {
            const navs = document.querySelectorAll('.sidebar-nav');
            navs.forEach(btn => {
                btn.classList.remove('bg-red-600', 'text-white', 'font-semibold');
                btn.classList.add('text-gray-400', 'hover:text-white', 'hover:bg-[#222222]');
            });

            const activeBtn = document.getElementById(`nav-${tab}`);
            if (activeBtn) {
                activeBtn.classList.remove('text-gray-400', 'hover:text-white', 'hover:bg-[#222222]');
                activeBtn.classList.add('bg-red-600', 'text-white', 'font-semibold');
            }

            const titleMap = {
                'ringkasan': 'Ringkasan Bengkel',
                'booking': 'Booking Masuk Pelanggan',
                'antrean': 'Antrean Servis Bengkel',
                'pembayaran': 'Riwayat Pembayaran & Transaksi',
                'pelanggan': 'Data Pelanggan Terdaftar',
                'layanan': 'Kelola Layanan & Promo',
                'pengaturan': 'Pengaturan Sistem Bengkel'
            };
            document.getElementById('page-title').innerText = titleMap[tab] || 'Dashboard Admin';

            // Sembunyikan semua konten tab dulu
            document.getElementById('content-ringkasan').classList.add('hidden');
            document.getElementById('content-antrean').classList.add('hidden');
            document.getElementById('content-pelanggan').classList.add('hidden');
            document.getElementById('content-pembayaran').classList.add('hidden');
            document.getElementById('content-layanan').classList.add('hidden');
            document.getElementById('content-pengaturan').classList.add('hidden');
            document.getElementById('content-placeholder').classList.add('hidden');

            if (tab === 'ringkasan' || tab === 'booking') {
                document.getElementById('content-ringkasan').classList.remove('hidden');
            } else if (tab === 'antrean') {
                document.getElementById('content-antrean').classList.remove('hidden');
            } else if (tab === 'pelanggan') {
                document.getElementById('content-pelanggan').classList.remove('hidden');
            } else if (tab === 'pembayaran') {
                document.getElementById('content-pembayaran').classList.remove('hidden');
            } else if (tab === 'layanan') {
                document.getElementById('content-layanan').classList.remove('hidden');
            } else if (tab === 'pengaturan') {
                document.getElementById('content-pengaturan').classList.remove('hidden');
            } else {
                document.getElementById('content-placeholder').classList.remove('hidden');
                document.getElementById('placeholder-title').innerText = titleMap[tab];
            }
        }

        // Actions Booking ke Database
        async function updateBookingStatus(id, status) {
            try {
                const res = await fetch(`/admin/booking/${id}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status })
                });
                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Simpan Biaya & Tandai Lunas ke Database
        async function savePayment(id, customPayload = null) {
            const priceInput = document.getElementById(`price-${id}`);
            const total_price = customPayload ? customPayload.total_price : (priceInput ? priceInput.value : 0);
            if (!total_price || total_price <= 0) {
                showAdminToast('Masukkan nominal biaya servis yang valid!', 'error');
                return;
            }
            try {
                const payload = customPayload ? customPayload : { total_price };
                const res = await fetch(`/admin/booking/${id}/payment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    showAdminToast(data.message || 'Pembayaran berhasil disimpan!', 'success');
                    setTimeout(() => window.location.reload(), 700);
                } else {
                    showAdminToast(data.message || 'Gagal menyimpan pembayaran!', 'error');
                }
            } catch (err) {
                console.error(err);
                showAdminToast('Terjadi kesalahan koneksi!', 'error');
            }
        }

        let currentCashierBooking = null;

        function openCashierModal(bookingData) {
            if (bookingData.payment_status === 'lunas') {
                showAdminToast('Transaksi ini sudah LUNAS dan terkunci.', 'error');
                return;
            }
            currentCashierBooking = bookingData;
            document.getElementById('cashier-title').innerText = `Mode Kasir ${bookingData.code}`;
            document.getElementById('cashier-subtitle').innerText = `${bookingData.customer} • ${bookingData.vehicle} (${bookingData.nopol})`;
            document.getElementById('cashier-payment-method').value = bookingData.payment_method || 'Tunai';
            document.getElementById('cashier-paid-amount').value = bookingData.total_price || '';
            document.getElementById('cashier-invoice-btn').href = bookingData.invoice_url || '#';

            const waDoneBtn = document.getElementById('cashier-wa-done-btn');
            if (bookingData.wa_done_url) {
                waDoneBtn.href = bookingData.wa_done_url;
                waDoneBtn.classList.remove('hidden');
            } else {
                waDoneBtn.classList.add('hidden');
            }

            const tbody = document.getElementById('cashier-items-body');
            tbody.innerHTML = '';
            if (Array.isArray(bookingData.invoice_items) && bookingData.invoice_items.length > 0) {
                bookingData.invoice_items.forEach(it => {
                    addCashierRow(it.name || '', it.type || 'jasa', it.qty || 1, it.price || 0);
                });
            } else {
                addCashierRow(bookingData.package || 'Servis Kendaraan', 'jasa', 1, bookingData.total_price || 0);
            }

            const submitBtn = document.getElementById('btn-submit-cashier');
            submitBtn.disabled = false;
            submitBtn.innerText = 'Bayar & Kunci Lunas';

            document.getElementById('cashier-modal').classList.remove('hidden');
        }

        function closeCashierModal() {
            document.getElementById('cashier-modal').classList.add('hidden');
            currentCashierBooking = null;
        }

        function addCashierRow(name = '', type = 'part', qty = 1, price = 0) {
            const tbody = document.getElementById('cashier-items-body');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-2 py-2"><input type="text" value="${name}" placeholder="Nama jasa / sparepart" class="c-name w-full bg-[#222] border border-[#333] rounded-lg px-2.5 py-1.5 text-white"></td>
                <td class="px-2 py-2">
                    <select class="c-type w-full bg-[#222] border border-[#333] rounded-lg px-2 py-1.5 text-white">
                        <option value="jasa" ${type === 'jasa' ? 'selected' : ''}>Jasa</option>
                        <option value="part" ${type === 'part' ? 'selected' : ''}>Part</option>
                    </select>
                </td>
                <td class="px-2 py-2"><input type="number" min="1" value="${qty}" oninput="recalcCashierTotal()" class="c-qty w-full bg-[#222] border border-[#333] rounded-lg px-2 py-1.5 text-white"></td>
                <td class="px-2 py-2"><input type="number" min="0" value="${price}" oninput="recalcCashierTotal()" class="c-price w-full bg-[#222] border border-[#333] rounded-lg px-2 py-1.5 text-white"></td>
                <td class="px-2 py-2 text-center"><button type="button" onclick="this.closest('tr').remove(); recalcCashierTotal();" class="text-red-400 hover:text-red-300"><i class="fa-solid fa-trash"></i></button></td>
            `;
            tbody.appendChild(tr);
            recalcCashierTotal();
        }

        function recalcCashierTotal() {
            let total = 0;
            document.querySelectorAll('#cashier-items-body tr').forEach(tr => {
                const qty = parseFloat(tr.querySelector('.c-qty')?.value || 0);
                const price = parseFloat(tr.querySelector('.c-price')?.value || 0);
                total += Math.max(0, qty) * Math.max(0, price);
            });
            document.getElementById('cashier-grand-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
            calculateCashierChange(total);
            return total;
        }

        function calculateCashierChange(totalOverride = null) {
            const total = totalOverride !== null ? totalOverride : recalcCashierTotal();
            const method = document.getElementById('cashier-payment-method').value;
            const paid = parseFloat(document.getElementById('cashier-paid-amount').value || 0);
            const changeEl = document.getElementById('cashier-change-display');

            if (method !== 'Tunai') {
                changeEl.innerText = 'Non-Tunai';
                return;
            }
            const change = Math.max(0, paid - total);
            changeEl.innerText = 'Rp ' + change.toLocaleString('id-ID');
        }

        async function submitCashierModal() {
            if (!currentCashierBooking) return;
            const items = [];
            document.querySelectorAll('#cashier-items-body tr').forEach(tr => {
                const name = tr.querySelector('.c-name').value.trim();
                const type = tr.querySelector('.c-type').value;
                const qty = parseInt(tr.querySelector('.c-qty').value || 1, 10);
                const price = parseFloat(tr.querySelector('.c-price').value || 0);
                if (name) {
                    items.push({ name, type, qty, price, subtotal: qty * price });
                }
            });

            const total_price = items.reduce((acc, it) => acc + it.subtotal, 0);
            const payment_method = document.getElementById('cashier-payment-method').value;

            if (items.length === 0 || total_price <= 0) {
                showAdminToast('Tambahkan minimal 1 item dengan nominal valid.', 'error');
                return;
            }

            const btn = document.getElementById('btn-submit-cashier');
            btn.disabled = true;
            await savePayment(currentCashierBooking.id, {
                total_price,
                payment_method,
                invoice_items: items
            });
            btn.disabled = false;
        }

        // Tambah Layanan Baru ke Database
        async function addService(e) {
            e.preventDefault();
            const name = document.getElementById('srv-name').value;
            const duration = document.getElementById('srv-duration').value;
            const price = document.getElementById('srv-price').value;

            try {
                const res = await fetch('/admin/services', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name, duration, price })
                });
                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Hapus Layanan dari Database
        async function deleteService(id) {
            try {
                const res = await fetch(`/admin/services/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Tambah Promo Baru ke Database
        async function addPromo(e) {
            e.preventDefault();
            const badge = document.getElementById('prm-badge').value;
            const title = document.getElementById('prm-title').value;
            const description = document.getElementById('prm-desc').value;

            try {
                const res = await fetch('/admin/promos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ badge, title, description })
                });
                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Hapus Promo dari Database
        async function deletePromo(id) {
            try {
                const res = await fetch(`/admin/promos/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Simpan Pengaturan Bengkel ke Database
        async function saveSettings(e) {
            e.preventDefault();
            const workshop_name = document.getElementById('set-name').value;
            const operational_hours = document.getElementById('set-hours').value;
            const address = document.getElementById('set-address').value;
            const phone = document.getElementById('set-phone').value;
            const email = document.getElementById('set-email').value;
            const instagram = document.getElementById('set-ig').value;

            try {
                const res = await fetch('/admin/settings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ workshop_name, operational_hours, address, phone, email, instagram })
                });
                const data = await res.json();
                if (res.ok) {
                    showAdminToast(data.message || 'Pengaturan berhasil disimpan!', 'success');
                    setTimeout(() => window.location.reload(), 700);
                } else {
                    showAdminToast(data.message || 'Gagal menyimpan pengaturan!', 'error');
                }
            } catch (err) {
                console.error(err);
                showAdminToast('Terjadi kesalahan koneksi!', 'error');
            }
        }

        function showAdminToast(msg, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed bottom-6 right-6 z-50 ${type === 'success' ? 'bg-emerald-600 shadow-emerald-950/60' : 'bg-red-600 shadow-red-950/60'} text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 text-xs font-semibold border border-white/10`;
            toast.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} text-base"></i> <span>${msg}</span>`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3500);
        }
    </script>
</body>
</html>