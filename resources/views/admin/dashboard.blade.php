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
                                        <div id="action-{{ $b->id }}" class="flex items-center justify-center gap-2">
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
                        <h2 class="text-lg font-bold text-white">Antrean Servis Aktif</h2>
                        <p class="text-xs text-gray-400">Kendaraan yang sedang mengantre atau dalam proses pengerjaan mekanik</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-[#1c1c1c] text-gray-400 text-xs uppercase tracking-wider border-b border-[#262626]">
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
                                <tr class="hover:bg-[#1a1a1a] transition-colors">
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
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">Tidak ada kendaraan dalam antrean aktif saat ini.</td>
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
                                    <th class="px-6 py-4">Layanan</th>
                                    <th class="px-6 py-4">Status Bayar</th>
                                    <th class="px-6 py-4">Nominal (Rp)</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#262626]">
                                @forelse($completedBookings as $cb)
                                <tr class="hover:bg-[#1a1a1a] transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-red-500">{{ $cb->booking_code }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-white">{{ $cb->customer_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $cb->vehicle_name }} ({{ $cb->nopol }})</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-200">{{ $cb->service_package }}</td>
                                    <td class="px-6 py-4">
                                        @if(($cb->payment_status ?? 'belum_lunas') === 'lunas')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-400 border border-emerald-800/40">Lunas</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-950 text-amber-400 border border-amber-800/40">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="number" id="price-{{ $cb->id }}" value="{{ $cb->total_price }}" placeholder="cth: 350000" class="w-36 bg-[#222222] border border-[#333] focus:border-red-600 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none">
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button onclick="savePayment({{ $cb->id }})" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition-all">
                                            Bayar & Lunas
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada servis berstatus selesai.</td>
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
        async function savePayment(id) {
            const priceInput = document.getElementById(`price-${id}`);
            const total_price = priceInput ? priceInput.value : 0;
            if (!total_price || total_price <= 0) {
                showAdminToast('Masukkan nominal biaya servis yang valid!', 'error');
                return;
            }
            try {
                const res = await fetch(`/admin/booking/${id}/payment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ total_price })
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