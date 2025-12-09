<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>GuestNote - Registrasi Tamu</title>
    
    <meta name="theme-color" content="#1E3A8A">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/192x192.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        .input-group:focus-within svg { color: #2563EB; }
        .input-group:focus-within input, .input-group:focus-within select, .input-group:focus-within textarea { border-color: #2563EB; ring: 1px; }
        .compact-input { padding-top: 0.55rem; padding-bottom: 0.55rem; font-size: 0.9rem; } /* Input agak tipis di desktop */
        .compact-label { font-size: 0.7rem; margin-bottom: 0.1rem; }
        #other-purpose-container, #signature-container { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        
        /* Scrollbar cantik untuk form jika konten terlalu panjang di layar kecil laptop */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen w-full flex items-center justify-center p-0 lg:p-4 overflow-x-hidden">

    <div class="bg-white w-full max-w-5xl min-h-screen lg:min-h-0 lg:h-auto lg:max-h-[95vh] lg:rounded-2xl shadow-none lg:shadow-2xl overflow-hidden flex flex-col lg:flex-row">
        
        <div class="bg-[#1E3A8A] w-full lg:w-5/12 p-6 text-white flex flex-col justify-center items-center gap-6 relative overflow-hidden text-center flex-shrink-0">
            
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/></pattern></defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col items-center">
                <div class="bg-white/20 p-2.5 rounded-xl backdrop-blur-sm mb-3 inline-block shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight mb-1">PT. Maju Mundur</h1>
                <p class="text-blue-200 text-xs font-medium uppercase tracking-wide">Guest Registration System</p>
                
                <div class="h-1 w-10 bg-blue-500 rounded-full mt-3 mb-3 hidden lg:block"></div>
                
                <p class="text-blue-100/80 text-[11px] leading-relaxed max-w-xs mx-auto hidden lg:block">
                    "Selamat datang. Silakan lengkapi data kunjungan Anda."
                </p>
            </div>

            <div class="relative z-10 w-full max-w-xs hidden lg:block">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-3 rounded-xl shadow-sm">
                    <p class="text-[9px] uppercase tracking-widest text-blue-300 mb-0.5">WAKTU SAAT INI</p>
                    <div class="text-3xl font-mono font-bold tracking-tighter text-white" id="clock">00:00</div>
                    <div class="text-[10px] text-blue-100 mt-1 bg-blue-900/40 py-0.5 px-2 rounded-full inline-block">
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-7/12 p-5 lg:p-8 flex flex-col bg-white rounded-t-3xl lg:rounded-none -mt-4 lg:mt-0 relative z-20 overflow-y-auto custom-scroll">
            
            <div class="flex justify-between items-center mb-4 lg:mb-3 flex-shrink-0">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">Isi Buku Tamu <span class="text-lg">✍️</span></h2>
                <div class="text-[10px] text-gray-400 italic bg-gray-50 px-2 py-0.5 rounded border border-gray-100">* Wajib diisi</div>
            </div>

            <form action="{{ route('guest.store') }}" method="POST" id="guestForm" class="flex flex-col gap-3 lg:gap-2.5 h-full">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 lg:gap-4">
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Nama Lengkap *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
                            <input type="text" name="name" required class="w-full pl-9 pr-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="Sesuai KTP...">
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Asal Instansi *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></span>
                            <input type="text" name="institute" required class="w-full pl-9 pr-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="PT / Pribadi">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 lg:gap-4">
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">No HP / WA *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></span>
                            <input type="number" name="phone" required class="w-full pl-9 pr-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="0812...">
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Email <span class="text-gray-400 font-normal lowercase">(opsional)</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 00-2-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></span>
                            <input type="email" name="email" class="w-full pl-9 pr-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="email@...">
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <label class="block text-gray-600 font-bold uppercase compact-label">Alamat <span class="text-gray-400 font-normal lowercase">(opsional)</span></label>
                    <input type="text" name="address" class="w-full px-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="Alamat lengkap...">
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 lg:gap-4">
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Tujuan Kunjungan *</label>
                        <div class="relative">
                            <select name="purpose" id="purposeSelect" onchange="toggleOtherInput()" required class="w-full px-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition appearance-none compact-input cursor-pointer">
                                <option value="" disabled selected>- Pilih -</option>
                                <option value="Rapat/Pertemuan">Rapat / Pertemuan</option>
                                <option value="Wawancara Kerja">Wawancara Kerja</option>
                                <option value="Mengantar/Menjemput">Mengantar / Menjemput</option>
                                <option value="Pengiriman Barang">Pengiriman Barang (Kurir)</option>
                                <option value="Pelayanan Informasi">Pelayanan Informasi</option>
                                <option value="Lainnya">Lainnya (Jelaskan)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Bertemu Siapa *</label>
                        <input type="text" name="target_person" required class="w-full px-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="Nama Staff...">
                    </div>
                </div>

                <div id="other-purpose-container" class="hidden">
                    <label class="block text-gray-600 font-bold uppercase compact-label text-blue-600">Detail Keperluan *</label>
                    <input type="text" id="other_purpose_input" class="w-full px-3 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:bg-white transition compact-input" placeholder="Tuliskan...">
                </div>

                <div class="flex flex-col flex-grow mt-1" id="signature-wrapper">
                    <div class="flex justify-between items-center mb-1">
                        <label class="block text-gray-600 font-bold uppercase compact-label">Tanda Tangan Digital *</label>
                        <button type="button" id="clear" class="text-[10px] bg-gray-100 hover:bg-red-100 text-gray-500 hover:text-red-600 px-2 py-0.5 rounded transition flex items-center gap-1">Reset</button>
                    </div>
                    <div id="signature-container" class="border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 relative hover:border-blue-400 transition cursor-crosshair overflow-hidden h-28 lg:h-32 touch-none">
                        <canvas id="signature-pad" class="w-full h-full"></canvas>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-20 text-gray-400 text-[10px] font-bold tracking-widest uppercase">Area Tanda Tangan</div>
                    </div>
                    <input type="hidden" name="signature" id="signature-input">
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 lg:py-2.5 rounded-xl shadow-md hover:shadow-lg transform active:scale-95 transition duration-200 flex justify-center items-center gap-2 mt-3 lg:mt-1 mb-8 lg:mb-0">
                    <span id="btnText" class="text-sm">Simpan Data</span>
                    <svg id="loadingSpinner" class="animate-spin h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        // PWA Register
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js');
            });
        }

        // Clock
        setInterval(() => {
            const now = new Date();
            const el = document.getElementById('clock');
            if(el) el.innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
        }, 1000);

        // Logic Lainnya
        function toggleOtherInput() {
            const select = document.getElementById('purposeSelect');
            const otherContainer = document.getElementById('other-purpose-container');
            const otherInput = document.getElementById('other_purpose_input');

            if (select.value === 'Lainnya') {
                otherContainer.classList.remove('hidden');
                otherInput.setAttribute('required', 'required');
                otherInput.focus();
            } else {
                otherContainer.classList.add('hidden');
                otherInput.removeAttribute('required');
                otherInput.value = '';
            }
            setTimeout(resizeCanvas, 200);
        }

        // Signature Pad
        const canvas = document.getElementById('signature-pad');
        const signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgba(255,255,255,0)', minWidth: 1, maxWidth: 2.5 });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }
        window.addEventListener("resize", resizeCanvas);
        setTimeout(resizeCanvas, 500);

        document.getElementById('clear').addEventListener('click', () => signaturePad.clear());

        // Submit
        document.getElementById('guestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const select = document.getElementById('purposeSelect');
            if (select.value === 'Lainnya') {
                const otherVal = document.getElementById('other_purpose_input').value;
                const option = select.querySelector("option[value='Lainnya']");
                option.value = "Lainnya: " + otherVal;
                option.selected = true;
            }

            if (signaturePad.isEmpty()) {
                Swal.fire({ icon: 'warning', title: 'Tanda Tangan Kosong', text: 'Mohon tanda tangan.', confirmButtonColor: '#2563EB' });
                return;
            }

            document.getElementById('signature-input').value = signaturePad.toDataURL('image/png');
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            document.getElementById('btnText').innerText = "Menyimpan...";
            document.getElementById('loadingSpinner').classList.remove('hidden');
            this.submit();
        });

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Terima Kasih!', text: "{{ session('success') }}", showConfirmButton: false, timer: 2500, iconColor: '#10B981' });
        @endif
    </script>
</body>
</html>