<x-app-layout>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Dashboard Admin
            </h2>
            <div style="background: white; padding: 5px 15px; border-radius: 20px; border: 1px solid #ddd; font-size: 14px; color: #555; display: flex; align-items: center; gap: 8px;">
                <span>📅 {{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                <span style="border-left: 1px solid #ccc; height: 14px; display: inline-block;"></span>
                <span style="font-family: monospace; font-weight: bold; color: #2563EB;">
                    🕒 <span id="header-clock">{{ now()->format('H:i:s') }}</span> WIB
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" style="background-color: #f3f4f4; min-height: 100vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="rounded-xl shadow-lg p-6 text-white transform hover:-translate-y-1 transition" style="background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%);">
                    <p class="text-xs font-bold uppercase opacity-80">Total Kunjungan</p>
                    <h3 class="text-4xl font-extrabold mt-1">{{ $guests->count() }} Orang</h3>
                </div>

                <div class="rounded-xl shadow-lg p-6 text-white transform hover:-translate-y-1 transition" style="background: linear-gradient(135deg, #10B981 0%, #047857 100%);">
                    <p class="text-xs font-bold uppercase opacity-80">Tamu Hari Ini</p>
                    <h3 class="text-4xl font-extrabold mt-1">{{ $guests->filter(fn($g) => $g->check_in->isToday())->count() }} Orang</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 py-12">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 lg:col-span-2">
                    <h3 class="font-bold text-gray-700 mb-4">📊 Statistik Kunjungan (7 Hari)</h3>
                    <div style="height: 300px; width: 100%;">
                        <canvas id="visitChart"></canvas>
                    </div>
                </div>

                <div class="flex flex-col gap-6 h-full">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 text-center flex-grow flex flex-col justify-center">
                        <h3 class="font-bold text-gray-700 mb-6 border-b border-gray-100 pb-2">AKTIVITAS TERBANYAK</h3>
                        <div class="space-y-6">
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Top Keperluan</p>
                                <p class="text-xl font-extrabold text-blue-600">
                                    {{ $guests->mode('purpose') ? Str::limit($guests->mode('purpose')[0], 20) : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 text-center">
                        <div class="bg-green-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Laporan Lengkap</h4>
                        <p class="text-xs text-gray-500 mb-4">Unduh data tamu dalam format Excel.</p>
                        <button type="button" onclick="exportToExcel()" class="w-full bg-gray-800 text-white py-2 rounded-lg text-sm font-bold">
                            <span>Download .xlsx</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-white">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg flex items-center">
                            📋 Log Kunjungan Tamu
                            <span class="ml-3 bg-gray-800 text-white text-[10px] px-2.5 py-1 rounded-md font-bold tracking-wide shadow-sm">
                                Data: {{ $guests->count() }}
                            </span>
                        </h3>
                    </div>
                    <div class="relative w-full md:w-72">
                        <input type="text" id="searchInput" placeholder="Cari Nama / Instansi..." 
                            class="w-full pl-4 pr-10 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="guestTable" class="w-full text-left border-collapse border border-gray-200">
                    <thead class="bg-gray-100 text-gray-600 text-xs uppercase font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-center w-16 border-r border-b border-gray-200">No</th>
                            <th class="px-6 py-4 text-left border-r border-b border-gray-200">Identitas Tamu</th>
                            <th class="px-6 py-4 text-left border-r border-b border-gray-200">Kontak</th>
                            <th class="px-6 py-4 text-left border-r border-b border-gray-200">Keperluan</th>
                            <th class="px-6 py-4 text-center border-r border-b border-gray-200">Waktu Masuk</th>
                            <th class="px-6 py-4 text-center border-b border-gray-200 w-32">TTD</th>
                            <th class="px-6 py-4 text-center border-b border-gray-200">Aksi</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-gray-200 bg-white text-sm">
                        @forelse($guests->sortByDesc('created_at') as $index => $guest)
                        <tr class="hover:bg-blue-50/20 transition duration-200 group">
                            
                            <td class="px-6 py-4 text-center font-bold text-gray-500 border-r border-gray-200">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 border-r border-gray-200">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-gray-900 text-base truncate max-w-[180px]" title="{{ $guest->name }}">
                                            {{ $guest->name }}
                                        </span>
                                        
                                        @if($guest->updated_at != $guest->created_at)
                                            <div class="group relative cursor-help">
                                                <span class="text-[10px] bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded border border-yellow-200 font-semibold flex items-center gap-1">
                                                    ✏️ Diedit
                                                </span>
                                                <div class="absolute bottom-full left-0 mb-1 hidden group-hover:block w-32 bg-gray-800 text-white text-[10px] p-2 rounded z-50 text-center shadow-lg">
                                                    Diupdate:<br>{{ $guest->updated_at->format('d/m H:i') }}
                                                    <div class="absolute top-full left-2 -mt-1 border-4 border-transparent border-t-gray-800"></div>
                                                </div>
                                            </div>
                                        @endif
                                        </div>
                                    <div class="flex items-center gap-2 text-gray-600 text-xs">
                                        <span class="text-purple-600 bg-purple-100 p-0.5 rounded flex-shrink-0 text-[10px]">🏢</span> 
                                        <span class="font-medium uppercase tracking-wide truncate max-w-[150px]">{{ $guest->institute }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 border-r border-gray-200">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center gap-2 text-gray-700 font-medium text-xs">
                                        <span class="text-blue-600 bg-blue-100 p-0.5 rounded flex-shrink-0 text-[10px]">📞</span> 
                                        {{ $guest->phone }}
                                    </div>
                                    @if($guest->email)
                                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                                            <span class="text-orange-600 bg-orange-100 p-0.5 rounded flex-shrink-0 text-[10px]">✉️</span> 
                                            {{ Str::limit($guest->email, 20) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 border-r border-gray-200">
                                <div class="flex flex-col items-start gap-1.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ Str::limit($guest->purpose, 25) }}
                                    </span>
                                    <div class="text-xs text-gray-500">
                                        Bertemu: <span class="font-bold text-gray-800">{{ Str::limit($guest->target_person, 15) }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center border-r border-gray-200">
                                <div class="flex flex-col items-center">
                                    <span class="font-bold text-gray-800 text-sm bg-gray-100 px-2 py-0.5 rounded border border-gray-200">
                                        {{ $guest->check_in->format('H:i') }} <span class="text-[10px] text-gray-500">WIB</span>
                                    </span>
                                    <span class="text-[10px] text-gray-400 mt-1">
                                        {{ $guest->check_in->format('d M Y') }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center align-middle border-r border-gray-200">
                                @if($guest->signature)
                                    <div class="flex justify-center items-center h-full"> <div class="relative z-0 hover:z-50 transition-all duration-200 ease-in-out transform hover:scale-[2.5] inline-block cursor-zoom-in group bg-white shadow-sm rounded p-1 border border-gray-200">
                                            <img src="{{ asset('signatures/' . $guest->signature) }}" alt="TTD"
                                                class="h-7 w-auto object-contain block mx-auto"> </div>
                                    </div>
                                @else
                                    <span class="text-[10px] text-gray-300">-</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center border-gray-200 align-middle">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="{{ route('guests.edit', $guest->id) }}" class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 p-2 rounded-lg transition shadow-sm" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>

                                    <form action="{{ route('guests.destroy', $guest->id) }}" method="POST" onsubmit="confirmDelete(event)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-100 text-red-600 hover:bg-red-200 p-2 rounded-lg transition shadow-sm" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 border-t border-gray-200">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <p class="text-sm italic">Belum ada data tamu.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. Export Excel
        function exportToExcel() {
            var table = document.getElementById("guestTable");
            if(table){
                var wb = XLSX.utils.table_to_book(table, {sheet: "Data Tamu"});
                XLSX.writeFile(wb, "Laporan_Tamu_" + new Date().toISOString().slice(0,10) + ".xlsx");
            } else {
                alert("Tabel data tidak ditemukan!");
            }
        }

        // 2. Chart Logic
        const labelsData = {!! json_encode($chartLabels) !!};
        const visitsData = {!! json_encode($chartData) !!};

        const ctx = document.getElementById('visitChart');
        if(ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelsData,
                    datasets: [{
                        label: 'Total Tamu',
                        data: visitsData,
                        backgroundColor: '#3B82F6',
                        borderRadius: 4,
                        barThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
                }
            });
        }

        // 3. Search Filter
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            document.querySelectorAll('#guestTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
            });
        });

        // 4. Clock
        setInterval(() => {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            const el = document.getElementById('header-clock');
            if(el) el.innerText = timeString;
        }, 1000);

        // 5. TOAST & DELETE ALERT (SweetAlert2)
        
        // --- TOAST SUKSES ---
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        // --- KONFIRMASI HAPUS (POPUP MERAH) ---
        function confirmDelete(event) {
            event.preventDefault(); // Mencegah form submit langsung
            const form = event.target; // Ambil form yang sedang disubmit
            
            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: "Data akan hilang permanen dan tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Lanjutkan submit manual jika user klik Ya
                }
            })
        }
    </script>
</x-app-layout>