<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Garuda Sakti Motor</title>
    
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
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111111; }
        ::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #dc2626; }
    </style>
</head>
<body class="bg-darkBg text-white antialiased selection:bg-red-600 selection:text-white min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-[#111111]/95 backdrop-blur-md border-b border-darkBorder">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Kiri: Logo -->
                <a href="/" class="text-xl sm:text-2xl font-black tracking-tight flex items-center gap-2 group text-white">
                    <span class="group-hover:text-red-500 transition-colors">Garuda Sakti Motor</span>
                    <span class="w-2 h-2 rounded-full bg-red-600"></span>
                </a>

                <!-- Kanan: Tombol Kembali & Profil -->
                <div class="flex items-center gap-4">
                    <a href="/" class="text-xs font-semibold text-gray-400 hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Ke Landing Page
                    </a>

                    @auth
                        <div class="flex items-center gap-3 bg-darkCard border border-darkBorder pl-2 pr-4 py-1.5 rounded-full">
                            <div class="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center text-white font-bold text-xs overflow-hidden border border-red-400">
                                <img id="nav-avatar-img" src="{{ Auth::user()->avatar ?? 'https://placehold.co/100x100/dc2626/ffffff?text=' . strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}" alt="Avatar" class="w-full h-full object-cover">
                            </div>
                            <span id="nav-user-name" class="text-sm font-semibold text-white">{{ Auth::user()->name }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-xs font-semibold text-gray-400 hover:text-red-500 transition-colors">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT: HALAMAN PROFIL & KELOLA KENDARAAN -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="mb-8">
            <span class="text-red-500 font-bold uppercase tracking-widest text-xs">AREA PELANGGAN</span>
            <h1 class="text-3xl font-black text-white mt-1">Profil & Kendaraan Saya</h1>
            <p class="text-sm text-gray-400 mt-1">Kelola informasi pribadi, foto profil, dan daftar mobil Anda untuk mempermudah booking servis.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KIRI: KARTU PROFIL & UPLOAD FOTO -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-darkCard border border-darkBorder p-6 rounded-2xl text-center">
                    <div class="relative w-28 h-28 mx-auto mb-4">
                        <div class="w-full h-full rounded-full bg-red-600 flex items-center justify-center text-3xl font-black text-white overflow-hidden border-2 border-red-500 shadow-lg shadow-red-900/30">
                            <img id="main-avatar-img" src="{{ Auth::user()->avatar ?? 'https://placehold.co/200x200/dc2626/ffffff?text=' . strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}" alt="Profile" class="w-full h-full object-cover">
                        </div>
                        <label for="avatar-upload" title="Ganti Foto Profil" class="absolute bottom-0 right-0 w-9 h-9 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center cursor-pointer border-2 border-darkCard shadow-md transition-colors">
                            <i class="fa-solid fa-camera text-sm text-white"></i>
                        </label>
                        <input type="file" id="avatar-upload" accept="image/*" class="hidden" onchange="handleImageUpload(event)">
                    </div>

                    <h2 id="profile-display-name" class="text-lg font-bold text-white">{{ Auth::user()->name ?? 'Pelanggan' }}</h2>
                    <p id="profile-display-email" class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->email ?? '' }}</p>
                    <span class="inline-block mt-3 px-3 py-1 bg-red-950/60 border border-red-800/40 rounded-full text-[11px] font-semibold text-red-400">
                        Member Garuda Sakti
                    </span>
                </div>

                <!-- Navigasi Tab Profil -->
                <div class="bg-darkCard border border-darkBorder p-3 rounded-2xl space-y-1">
                    <button onclick="switchTab('profile')" id="btn-profile" class="profile-tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-red-600 text-white font-semibold text-sm transition-all text-left">
                        <i class="fa-solid fa-user w-5 text-center"></i>
                        <span>Informasi Akun</span>
                    </button>
                    <button onclick="switchTab('vehicles')" id="btn-vehicles" class="profile-tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left">
                        <i class="fa-solid fa-car w-5 text-center"></i>
                        <span>Kendaraan Saya</span>
                    </button>
                    <button onclick="switchTab('history')" id="btn-history" class="profile-tab-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-[#222222] font-medium text-sm transition-all text-left">
                        <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                        <span>Riwayat Servis</span>
                    </button>
                </div>
            </div>

            <!-- KANAN: KONTEN FORM -->
            <div class="lg:col-span-2">
                
                <!-- TAB 1: INFORMASI AKUN -->
                <div id="tab-profile" class="tab-pane bg-darkCard border border-darkBorder p-6 sm:p-8 rounded-2xl space-y-6">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Edit Informasi Akun</h3>
                        <p class="text-xs text-gray-400">Perbarui nama lengkap dan nomor WhatsApp aktif Anda</p>
                    </div>

                    <form onsubmit="saveProfileData(event)" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1">NAMA LENGKAP</label>
                            <input type="text" id="input-name" value="{{ Auth::user()->name ?? '' }}" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-xl px-4 py-3 text-white text-sm focus:outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">EMAIL</label>
                                <input type="email" id="input-email" value="{{ Auth::user()->email ?? '' }}" required class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-xl px-4 py-3 text-white text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-1">NOMOR WHATSAPP</label>
                                <input type="text" id="input-phone" value="{{ Auth::user()->phone ?? '' }}" placeholder="0812xxxxxxxx" class="w-full bg-[#222222] border border-[#2d2d2d] focus:border-red-600 rounded-xl px-4 py-3 text-white text-sm focus:outline-none">
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-900/30 text-sm transition-all">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: KENDARAAN SAYA (Full CRUD ke Database) -->
                <div id="tab-vehicles" class="tab-pane hidden bg-darkCard border border-darkBorder p-6 sm:p-8 rounded-2xl space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-white mb-1">Daftar Kendaraan</h3>
                            <p class="text-xs text-gray-400">Simpan mobil Anda agar otomatis terisi saat booking servis</p>
                        </div>
                        <button onclick="toggleAddVehicleForm()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-colors">
                            + Tambah Mobil
                        </button>
                    </div>

                    <!-- Form Tambah Kendaraan -->
                    <form id="add-vehicle-form" onsubmit="addNewVehicle(event)" class="hidden bg-[#202020] border border-[#333] p-5 rounded-xl space-y-4">
                        <h4 class="text-sm font-bold text-white">Tambah Kendaraan Baru</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <input type="text" id="v-name" placeholder="Merk / Model (cth: Honda HRV)" required class="bg-[#161616] border border-[#2a2a2a] focus:border-red-600 rounded-lg px-3 py-2 text-xs text-white focus:outline-none">
                            <input type="text" id="v-nopol" placeholder="Nopol (cth: B 1234 XYZ)" required class="bg-[#161616] border border-[#2a2a2a] focus:border-red-600 rounded-lg px-3 py-2 text-xs text-white focus:outline-none">
                            <input type="number" id="v-year" placeholder="Tahun (cth: 2022)" required class="bg-[#161616] border border-[#2a2a2a] focus:border-red-600 rounded-lg px-3 py-2 text-xs text-white focus:outline-none">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="toggleAddVehicleForm()" class="px-4 py-2 text-xs text-gray-400 hover:text-white">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg">Simpan Mobil</button>
                        </div>
                    </form>

                    <!-- List Kendaraan Tersimpan -->
                    <div id="vehicle-container" class="space-y-3"></div>
                </div>

                <!-- TAB 3: RIWAYAT SERVIS (Dari Database) -->
                <div id="tab-history" class="tab-pane hidden bg-darkCard border border-darkBorder p-6 sm:p-8 rounded-2xl space-y-6">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-1">Riwayat Booking & Servis</h3>
                        <p class="text-xs text-gray-400">Daftar pengerjaan servis mobil Anda di Garuda Sakti Motor</p>
                    </div>

                    <div class="space-y-3">
                        @forelse($user->bookings as $booking)
                            <div class="bg-[#202020] border border-[#2f2f2f] p-4 rounded-xl flex items-center justify-between">
                                <div>
                                    @if($booking->status === 'menunggu')
                                        <span class="px-2.5 py-0.5 bg-amber-950 text-amber-400 border border-amber-800/40 rounded-full text-[10px] font-bold">Menunggu Konfirmasi</span>
                                    @elseif($booking->status === 'antre')
                                        <span class="px-2.5 py-0.5 bg-blue-950 text-blue-400 border border-blue-800/40 rounded-full text-[10px] font-bold">Dalam Antrean</span>
                                    @elseif($booking->status === 'dikerjakan')
                                        <span class="px-2.5 py-0.5 bg-orange-950 text-orange-400 border border-orange-800/40 rounded-full text-[10px] font-bold">Sedang Dikerjakan</span>
                                    @elseif($booking->status === 'selesai')
                                        <span class="px-2.5 py-0.5 bg-emerald-950 text-emerald-400 border border-emerald-800/40 rounded-full text-[10px] font-bold">Selesai</span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-red-950 text-red-400 border border-red-800/40 rounded-full text-[10px] font-bold">Ditolak</span>
                                    @endif

                                    <h4 class="font-bold text-white text-sm mt-1.5">{{ $booking->service_package }}</h4>
                                    <p class="text-xs text-gray-400">{{ $booking->vehicle_name }} ({{ $booking->nopol }}) • Tanggal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</p>
                                </div>
                                <span class="text-xs font-mono font-bold text-red-500">{{ $booking->booking_code }}</span>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500 text-xs">
                                Belum ada riwayat booking servis. Silakan booking melalui halaman utama!
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-darkBorder bg-[#0d0d0d] py-6 text-center text-xs text-gray-500">
        <p>Garuda Sakti Motor 2026© - Hak Cipta Dilindungi</p>
    </footer>

    <!-- JAVASCRIPT LOGIC TERHUBUNG KE DATABASE LARAVEL -->
    <script>
        const csrfToken = "{{ csrf_token() }}";
        let userVehicles = @json($user->vehicles);

        document.addEventListener('DOMContentLoaded', () => {
            renderVehicleList();
        });

        // Switch Tab Navigation
        function switchTab(tabName) {
            document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.profile-tab-btn').forEach(btn => {
                btn.classList.remove('bg-red-600', 'text-white');
                btn.classList.add('text-gray-400', 'hover:text-white', 'hover:bg-[#222222]');
            });

            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
            const activeBtn = document.getElementById(`btn-${tabName}`);
            activeBtn.classList.remove('text-gray-400', 'hover:text-white', 'hover:bg-[#222222]');
            activeBtn.classList.add('bg-red-600', 'text-white');
        }

        // Upload Foto Profil ke Database & Storage
        async function handleImageUpload(e) {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('avatar', file);

            try {
                const res = await fetch('/profil/avatar', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: formData
                });
                const data = await res.json();
                if (res.ok) {
                    document.getElementById('main-avatar-img').src = data.avatar_url;
                    document.getElementById('nav-avatar-img').src = data.avatar_url;
                    showNotification(data.message);
                } else {
                    showNotification(data.message || 'Gagal mengunggah foto!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // Simpan Profil ke Database
        async function saveProfileData(e) {
            e.preventDefault();
            const name = document.getElementById('input-name').value;
            const email = document.getElementById('input-email').value;
            const phone = document.getElementById('input-phone').value;

            try {
                const res = await fetch('/profil/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ name, email, phone })
                });
                const data = await res.json();
                if (res.ok) {
                    document.getElementById('profile-display-name').innerText = name;
                    document.getElementById('profile-display-email').innerText = email;
                    document.getElementById('nav-user-name').innerText = name;
                    showNotification(data.message);
                } else {
                    showNotification(data.message || 'Gagal memperbarui profil!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // Render List Kendaraan dari Database
        function renderVehicleList() {
            const container = document.getElementById('vehicle-container');
            if (!container) return;

            if (userVehicles.length === 0) {
                container.innerHTML = `<div class="text-center py-6 text-gray-500 text-xs">Belum ada mobil terdaftar. Klik "+ Tambah Mobil" di atas.</div>`;
                return;
            }

            container.innerHTML = userVehicles.map(v => `
                <div class="flex items-center justify-between bg-[#202020] border border-[#2f2f2f] p-4 rounded-xl">
                    <div>
                        <p class="text-sm font-bold text-white">${v.name} <span class="text-xs font-normal text-gray-400">(${v.year})</span></p>
                        <p class="text-xs font-mono text-red-400 mt-0.5">${v.nopol}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        ${v.is_default ? 
                            `<span class="px-3 py-1 bg-emerald-950 text-emerald-400 border border-emerald-800/40 rounded-full text-xs font-bold">Utama</span>` : 
                            `<button onclick="setDefaultVehicle(${v.id})" class="text-xs text-gray-400 hover:text-white border border-[#333] px-3 py-1 rounded-lg transition-colors">Jadikan Utama</button>`
                        }
                        <button onclick="deleteVehicle(${v.id})" title="Hapus Mobil" class="w-8 h-8 rounded-lg bg-red-950/40 hover:bg-red-600 text-red-400 hover:text-white flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function toggleAddVehicleForm() {
            document.getElementById('add-vehicle-form').classList.toggle('hidden');
        }

        // Tambah Kendaraan Baru ke Database
        async function addNewVehicle(e) {
            e.preventDefault();
            const name = document.getElementById('v-name').value;
            const nopol = document.getElementById('v-nopol').value;
            const year = document.getElementById('v-year').value;

            try {
                const res = await fetch('/profil/vehicle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ name, nopol, year })
                });
                const data = await res.json();
                if (res.ok) {
                    userVehicles.push(data.vehicle);
                    renderVehicleList();
                    e.target.reset();
                    toggleAddVehicleForm();
                    showNotification(data.message);
                } else {
                    showNotification(data.message || 'Gagal menambah mobil!', 'error');
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // Set Kendaraan Utama ke Database
        async function setDefaultVehicle(id) {
            try {
                const res = await fetch(`/profil/vehicle/${id}/default`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                if (res.ok) {
                    userVehicles.forEach(v => v.is_default = (v.id === id));
                    renderVehicleList();
                    showNotification(data.message);
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        // Hapus Kendaraan dari Database
        async function deleteVehicle(id) {
            try {
                const res = await fetch(`/profil/vehicle/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                if (res.ok) {
                    userVehicles = userVehicles.filter(v => v.id !== id);
                    if (userVehicles.length > 0 && !userVehicles.some(v => v.is_default)) {
                        userVehicles[0].is_default = true;
                    }
                    renderVehicleList();
                    showNotification(data.message);
                }
            } catch (err) {
                showNotification('Terjadi kesalahan koneksi!', 'error');
            }
        }

        function showNotification(msg, type = 'success') {
            const banner = document.createElement('div');
            banner.className = `fixed bottom-6 right-6 z-50 ${type === 'success' ? 'bg-red-600' : 'bg-amber-600'} text-white px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3 text-xs font-semibold border border-white/10`;
            banner.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} text-base"></i> <span>${msg}</span>`;
            document.body.appendChild(banner);
            setTimeout(() => banner.remove(), 3500);
        }
    </script>
</body>
</html>