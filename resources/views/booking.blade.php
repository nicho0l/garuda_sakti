<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Servis - Garuda Sakti Motor</title>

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
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111111;
            color: #ffffff;
        }
    </style>
</head>
<body class="bg-darkBg text-white antialiased min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-40 bg-[#111111]/95 backdrop-blur-md border-b border-darkBorder">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="text-xl sm:text-2xl font-black tracking-tight flex items-center gap-2 text-white hover:text-red-500 transition-colors">
                <span>Garuda Sakti Motor</span>
                <span class="w-2 h-2 rounded-full bg-red-600"></span>
            </a>

            <div class="flex items-center gap-4">
                <a href="/" class="text-xs sm:text-sm font-semibold text-gray-300 hover:text-white flex items-center gap-2 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
                @auth
                    <a href="{{ route('profil') }}" class="hidden sm:inline-flex items-center gap-2 bg-darkCard border border-darkBorder hover:border-red-600/60 px-4 py-2 rounded-full text-xs font-semibold text-white transition-all">
                        <i class="fa-solid fa-user text-red-500"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN BOOKING -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <span class="inline-block text-xs font-bold uppercase tracking-widest text-red-400 bg-red-950/60 border border-red-800/40 px-3 py-1 rounded-full mb-2">
                Reservasi Online Bengkel
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Booking Jadwal Servis</h1>
            <p class="text-sm text-gray-400 mt-1">Pilih tanggal pada kalender serta slot jam yang masih tersedia. Slot berstatus penuh otomatis tidak dapat dipilih.</p>
        </div>

        <form onsubmit="submitBookingPage(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- KOLOM KIRI: KALENDER TANGGAL & PILIHAN SLOT JAM -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Kalender Bulanan -->
                <div class="bg-darkCard border border-darkBorder rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h2 class="text-lg font-bold text-white">1. Pilih Tanggal Servis</h2>
                            <p id="selected-date-label" class="text-xs text-red-400 font-semibold mt-0.5">-</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="changeMonth(-1)" class="w-9 h-9 rounded-xl bg-[#222222] hover:bg-[#2c2c2c] border border-[#333] flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </button>
                            <span id="calendar-month-year" class="text-sm font-bold text-white min-w-[130px] text-center"></span>
                            <button type="button" onclick="changeMonth(1)" class="w-9 h-9 rounded-xl bg-[#222222] hover:bg-[#2c2c2c] border border-[#333] flex items-center justify-center text-gray-300 hover:text-white transition-colors">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Nama Hari -->
                    <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] font-bold text-gray-500 uppercase mb-2">
                        <div>Min</div>
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div>Sab</div>
                    </div>

                    <!-- Grid Tanggal -->
                    <div id="calendar-grid" class="grid grid-cols-7 gap-1.5"></div>

                    <input type="hidden" id="booking-date-input" required>
                </div>

                <!-- Pilihan Slot Jam -->
                <div class="bg-darkCard border border-darkBorder rounded-2xl p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-lg font-bold text-white">2. Pilih Jam Kedatangan</h2>
                            <p class="text-xs text-gray-400">Jam yang sudah terbooking akan tampil sebagai <span class="text-red-400 font-semibold">Penuh</span></p>
                        </div>
                        <div class="flex items-center gap-4 text-[11px] text-gray-400">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Tersedia</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-600"></span> Penuh</span>
                        </div>
                    </div>

                    <div id="time-slots-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
                    <input type="hidden" id="booking-time-input" required>
                </div>
            </div>

            <!-- KOLOM KANAN: DETAIL LAYANAN, KENDARAAN & KONFIRMASI -->
            <div class="lg:col-span-5">
                <div class="bg-darkCard border border-darkBorder rounded-2xl p-6 space-y-5 sticky top-28">
                    <div class="border-b border-darkBorder pb-4">
                        <h2 class="text-lg font-bold text-white">3. Data Pelanggan & Kendaraan</h2>
                        <p class="text-xs text-gray-400">Lengkapi detail layanan sebelum konfirmasi jadwal</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Paket Layanan / Promo</label>
                        <select id="booking-package" required class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-3 text-sm text-white focus:outline-none">
                            @php
                                $presetPackages = [
                                    $selectedPackage,
                                    'Servis Umum',
                                    'Ganti Oli',
                                    'Servis Berkala',
                                    'Tune Up',
                                    'Servis Rem',
                                    'Spooring & Balancing',
                                    'AC Service',
                                    'Aki & Kelistrikan',
                                ];
                                foreach ($services as $srv) {
                                    $presetPackages[] = $srv->name;
                                }
                                foreach ($promos as $prm) {
                                    $presetPackages[] = $prm->title . ' - ' . $prm->badge;
                                }
                                $uniquePackages = array_values(array_unique(array_filter($presetPackages)));
                            @endphp
                            @foreach($uniquePackages as $pkg)
                                <option value="{{ $pkg }}" {{ $pkg === $selectedPackage ? 'selected' : '' }}>{{ $pkg }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($vehicles->count() > 0)
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Pilih Mobil Tersimpan</label>
                        <select onchange="fillVehicleFromSelect(this)" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none">
                            @foreach($vehicles as $v)
                                <option value="{{ $v->name }}|{{ $v->nopol }}" {{ $v->is_default ? 'selected' : '' }}>
                                    {{ $v->name }} ({{ $v->nopol }}) {{ $v->is_default ? '- Utama' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Nama Pemilik</label>
                            <input type="text" id="booking-name" value="{{ $user->name ?? '' }}" required placeholder="Nama lengkap" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">No. WhatsApp</label>
                            <input type="text" id="booking-phone" value="{{ $user->phone ?? '' }}" required placeholder="08xxxxxxxxxx" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Merk / Model Mobil</label>
                            <input type="text" id="booking-vehicle" value="{{ $defaultVehicle->name ?? '' }}" required placeholder="Contoh: Honda HRV" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Nomor Polisi</label>
                            <input type="text" id="booking-nopol" value="{{ $defaultVehicle->nopol ?? '' }}" required placeholder="B 1234 XYZ" class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2.5 text-sm text-white uppercase focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1.5 uppercase">Catatan Keluhan (Opsional)</label>
                        <textarea id="booking-notes" rows="2" placeholder="Contoh: Ganti oli mesin + cek rem depan..." class="w-full bg-[#222222] border border-[#333] focus:border-red-600 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none"></textarea>
                    </div>

                    <div class="bg-[#1e1e1e] border border-[#2d2d2d] rounded-xl p-4 text-xs space-y-1.5">
                        <div class="flex justify-between text-gray-400">
                            <span>Tanggal Dipilih</span>
                            <span id="summary-date" class="font-bold text-white">-</span>
                        </div>
                        <div class="flex justify-between text-gray-400">
                            <span>Jam Dipilih</span>
                            <span id="summary-time" class="font-bold text-red-400">Belum dipilih</span>
                        </div>
                    </div>

                    <button type="submit" id="submit-booking-btn" class="w-full py-3.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-900/40 active:scale-[0.99] transition-all text-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Konfirmasi Booking Servis</span>
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>
        const csrfToken = "{{ csrf_token() }}";
        const availableSlots = [
            '08:30 WIB',
            '10:00 WIB',
            '11:30 WIB',
            '13:00 WIB',
            '14:30 WIB',
            '16:00 WIB'
        ];

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        let currentYear = today.getFullYear();
        let currentMonth = today.getMonth();
        let selectedDateStr = formatDateISO(today);
        let selectedTimeStr = '';
        let takenSlotsForDate = [];

        document.addEventListener('DOMContentLoaded', async () => {
            renderCalendar();
            await selectDate(selectedDateStr);
        });

        function formatDateISO(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function formatReadableDate(isoStr) {
            const [y, m, d] = isoStr.split('-').map(Number);
            const dt = new Date(y, m - 1, d);
            return dt.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear -= 1;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear += 1;
            }
            renderCalendar();
        }

        function renderCalendar() {
            const grid = document.getElementById('calendar-grid');
            const label = document.getElementById('calendar-month-year');
            label.innerText = `${monthNames[currentMonth]} ${currentYear}`;
            grid.innerHTML = '';

            const firstDayOfMonth = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

            for (let i = 0; i < firstDayOfMonth; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'h-11 rounded-xl bg-transparent';
                grid.appendChild(emptyCell);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cellDate = new Date(currentYear, currentMonth, day);
                cellDate.setHours(0, 0, 0, 0);
                const iso = formatDateISO(cellDate);
                const isPast = cellDate < today;
                const isSelected = iso === selectedDateStr;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerText = day;

                if (isPast) {
                    btn.disabled = true;
                    btn.className = 'h-11 rounded-xl text-xs font-medium text-gray-600 bg-[#141414] border border-[#1f1f1f] cursor-not-allowed';
                } else if (isSelected) {
                    btn.className = 'h-11 rounded-xl text-xs font-bold text-white bg-red-600 border border-red-400 shadow-lg shadow-red-900/40 transition-all';
                } else {
                    btn.className = 'h-11 rounded-xl text-xs font-semibold text-gray-200 bg-[#202020] hover:bg-[#2a2a2a] border border-[#2e2e2e] hover:border-red-600/50 transition-all';
                    btn.onclick = () => selectDate(iso);
                }

                grid.appendChild(btn);
            }
        }

        async function selectDate(isoStr) {
            selectedDateStr = isoStr;
            selectedTimeStr = '';
            document.getElementById('booking-date-input').value = isoStr;
            document.getElementById('booking-time-input').value = '';

            const readable = formatReadableDate(isoStr);
            document.getElementById('selected-date-label').innerText = readable;
            document.getElementById('summary-date').innerText = readable;
            document.getElementById('summary-time').innerText = 'Belum dipilih';

            renderCalendar();
            await loadBookedSlots(isoStr);
        }

        async function loadBookedSlots(isoStr) {
            const slotsContainer = document.getElementById('time-slots-grid');
            slotsContainer.innerHTML = `<div class="col-span-full text-xs text-gray-400 py-3">Memeriksa ketersediaan slot jam...</div>`;

            try {
                const res = await fetch(`/booking/slots?date=${encodeURIComponent(isoStr)}`);
                const data = await res.json();
                takenSlotsForDate = Array.isArray(data.taken_slots) ? data.taken_slots : [];
            } catch (err) {
                takenSlotsForDate = [];
            }

            renderTimeSlots();
        }

        function renderTimeSlots() {
            const slotsContainer = document.getElementById('time-slots-grid');
            slotsContainer.innerHTML = '';

            availableSlots.forEach(slot => {
                const isTaken = takenSlotsForDate.includes(slot);
                const isSelected = slot === selectedTimeStr;

                const btn = document.createElement('button');
                btn.type = 'button';

                if (isTaken) {
                    btn.disabled = true;
                    btn.className = 'p-3.5 rounded-xl border border-red-900/50 bg-red-950/30 text-red-400/80 cursor-not-allowed flex items-center justify-between text-xs font-semibold';
                    btn.innerHTML = `<span>${slot}</span><span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-red-950 text-red-400 border border-red-800/40">Penuh</span>`;
                } else if (isSelected) {
                    btn.className = 'p-3.5 rounded-xl border border-emerald-400 bg-emerald-600 text-white shadow-lg shadow-emerald-900/40 flex items-center justify-between text-xs font-bold transition-all';
                    btn.innerHTML = `<span>${slot}</span><span class="text-[10px] uppercase font-bold">Dipilih</span>`;
                    btn.onclick = () => chooseTimeSlot(slot);
                } else {
                    btn.className = 'p-3.5 rounded-xl border border-[#2f2f2f] bg-[#202020] hover:border-emerald-500/60 hover:bg-[#262626] text-gray-200 flex items-center justify-between text-xs font-semibold transition-all';
                    btn.innerHTML = `<span>${slot}</span><span class="text-[10px] text-emerald-400 font-semibold">Tersedia</span>`;
                    btn.onclick = () => chooseTimeSlot(slot);
                }

                slotsContainer.appendChild(btn);
            });
        }

        function chooseTimeSlot(slot) {
            selectedTimeStr = slot;
            document.getElementById('booking-time-input').value = slot;
            document.getElementById('summary-time').innerText = slot;
            renderTimeSlots();
        }

        function fillVehicleFromSelect(selectEl) {
            const [vName, vNopol] = selectEl.value.split('|');
            if (vName) document.getElementById('booking-vehicle').value = vName;
            if (vNopol) document.getElementById('booking-nopol').value = vNopol;
        }

        async function submitBookingPage(e) {
            e.preventDefault();

            const booking_date = document.getElementById('booking-date-input').value;
            const booking_time = document.getElementById('booking-time-input').value;
            const basePackage = document.getElementById('booking-package').value;
            const customer_name = document.getElementById('booking-name').value;
            const customer_phone = document.getElementById('booking-phone').value;
            const vehicle_name = document.getElementById('booking-vehicle').value;
            const nopol = document.getElementById('booking-nopol').value;
            const notes = document.getElementById('booking-notes').value.trim();

            if (!booking_date) {
                showToast('Silakan pilih tanggal servis pada kalender terlebih dahulu.', 'error');
                return;
            }
            if (!booking_time) {
                showToast('Silakan pilih slot jam kedatangan yang tersedia.', 'error');
                return;
            }

            const service_package = notes ? `${basePackage} (${notes})` : basePackage;
            const submitBtn = document.getElementById('submit-booking-btn');
            submitBtn.disabled = true;

            try {
                const res = await fetch('/booking', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        customer_name,
                        customer_phone,
                        vehicle_name,
                        nopol,
                        service_package,
                        booking_date,
                        booking_time
                    })
                });

                const data = await res.json();
                if (res.ok) {
                    showToast(data.message, 'success');
                    await loadBookedSlots(booking_date);
                } else {
                    showToast(data.message || 'Gagal menyimpan booking!', 'error');
                    if (res.status === 422) {
                        await loadBookedSlots(booking_date);
                    }
                }
            } catch (err) {
                showToast('Terjadi kesalahan koneksi!', 'error');
            } finally {
                submitBtn.disabled = false;
            }
        }

        function showToast(msg, type = 'success') {
            const banner = document.createElement('div');
            banner.className = `fixed bottom-6 right-6 z-50 ${type === 'success' ? 'bg-emerald-600' : 'bg-red-600'} text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 text-xs sm:text-sm font-semibold border border-white/10`;
            banner.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'} text-base"></i> <span>${msg}</span>`;
            document.body.appendChild(banner);
            setTimeout(() => banner.remove(), 4000);
        }
    </script>
</body>
</html>