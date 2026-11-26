<x-app-layout>
    <div class="py-12 bg-brand-light min-h-screen" x-data="schoolRequestForm()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Navigation Back -->
            <div class="mb-6">
                <a href="{{ route('school-requests.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Pengajuan
                </a>
            </div>

            <!-- Header -->
            <div class="mb-8">
                <span class="inline-block px-3 py-1 bg-brand-tertiary/60 text-brand-primary text-xs font-semibold rounded-full uppercase tracking-wider mb-2">
                    Layanan Edukasi & Rombongan
                </span>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-dark">
                    Formulir Pengajuan Paket Sekolah
                </h1>
                <p class="text-sm text-brand-muted mt-1">
                    Lengkapi data sekolah, rencana kunjungan, surat pengajuan resmi, dan daftar peserta rombongan.
                </p>
            </div>

            <!-- Error Notification -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Mohon periksa kembali formulir Anda:
                    </div>
                    <ul class="list-disc list-inside space-y-1 ml-5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('school-requests.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Section 1: Pilih Paket Edukasi -->
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-brand-border">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-white text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="font-heading text-lg font-bold text-brand-dark">Pilih Paket Edukasi</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($packages as $pkg)
                            <label class="relative flex flex-col p-4 rounded-xl border-2 cursor-pointer transition-all duration-200"
                                   :class="selectedPackageId == {{ $pkg->id }} ? 'border-brand-primary bg-emerald-50/40 shadow-soft-sm' : 'border-gray-200 hover:border-gray-300 bg-white'">
                                <input type="radio" name="school_package_id" value="{{ $pkg->id }}"
                                       class="sr-only"
                                       @change="onPackageChange({{ $pkg->id }}, {{ $pkg->min_participants }}, {{ $pkg->price_per_person }})"
                                       {{ old('school_package_id', $selectedPackageId) == $pkg->id ? 'checked' : '' }}>
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="font-bold text-brand-dark text-base">{{ $pkg->name }}</div>
                                        <div class="text-xs text-brand-muted mt-0.5">Min. {{ $pkg->min_participants }} peserta</div>
                                    </div>
                                    <span class="font-heading font-extrabold text-brand-primary text-base">
                                        Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-brand-muted">/org</span>
                                    </span>
                                </div>
                                @if (!empty($pkg->inclusions))
                                    <div class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap gap-1.5">
                                        @foreach (array_slice($pkg->inclusions, 0, 4) as $inc)
                                            <span class="inline-flex items-center text-[11px] px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">
                                                ✓ {{ $inc }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Section 2: Data Sekolah & PIC -->
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-brand-border">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-white text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="font-heading text-lg font-bold text-brand-dark">Data Sekolah & Penanggung Jawab</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="school_name" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Nama Sekolah / Instansi <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="school_name" name="school_name" value="{{ old('school_name') }}"
                                   placeholder="Contoh: SD Negeri 01 Cibinong"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>

                        <div>
                            <label for="pic_name" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Nama PIC / Koordinator <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', auth()->user()->name) }}"
                                   placeholder="Nama lengkap penanggung jawab"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>

                        <div>
                            <label for="pic_phone" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                No. Telepon / WhatsApp PIC <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" id="pic_phone" name="pic_phone" value="{{ old('pic_phone', auth()->user()->phone) }}"
                                   placeholder="Contoh: 081234567890"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Tanggal Kunjungan & Berkas Persyaratan -->
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-brand-border">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-white text-xs font-bold flex items-center justify-center">3</span>
                        <h2 class="font-heading text-lg font-bold text-brand-dark">Jadwal & Berkas Persyaratan</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Tanggal Kunjungan -->
                        <div>
                            <label for="visit_date" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Rencana Tanggal Kunjungan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="visit_date" name="visit_date"
                                   value="{{ old('visit_date', now()->addDays(config('park.school_min_days', 7))->format('Y-m-d')) }}"
                                   min="{{ now()->addDays(config('park.school_min_days', 7))->format('Y-m-d') }}"
                                   max="{{ now()->addDays(config('park.max_booking_days', 90))->format('Y-m-d') }}"
                                   required
                                   class="w-full sm:w-72 rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                            <p class="text-xs text-brand-muted mt-1.5">
                                ℹ️ Pengajuan rombongan wajib diajukan minimal <strong>H-{{ config('park.school_min_days', 7) }}</strong> sebelum hari kunjungan untuk koordinasi fasilitas dan instruktur edukasi.
                            </p>
                        </div>

                        <!-- Surat Permohonan Resmi -->
                        <div class="pt-4 border-t border-gray-100">
                            <label for="letter_file" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Surat Permohonan Resmi Sekolah <span class="text-rose-500">*</span>
                            </label>
                            <input type="file" id="letter_file" name="letter_file"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required
                                   class="block w-full text-xs text-brand-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-brand-dark hover:file:bg-gray-200">
                            <p class="text-xs text-brand-muted mt-1.5">
                                Format: PDF, JPG, atau PNG (Maksimal 2 MB). Surat berkop resmi sekolah bertandatangan kepala sekolah atau panitia pelaksana.
                            </p>
                        </div>

                        <!-- File Excel Daftar Peserta -->
                        <div class="pt-4 border-t border-gray-100">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <label for="participant_file" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark">
                                    Daftar Nama Peserta (Excel / CSV) <span class="text-rose-500">*</span>
                                </label>
                                <a href="{{ route('school-requests.template') }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Unduh Format Template Peserta (.csv)
                                </a>
                            </div>

                            <input type="file" id="participant_file" name="participant_file"
                                   accept=".xlsx,.csv,.txt"
                                   @change="handleFileUpload($event)"
                                   required
                                   class="block w-full text-xs text-brand-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-primary file:text-white hover:file:bg-brand-primary/90">
                            <p class="text-xs text-brand-muted mt-1.5">
                                Format: .xlsx atau .csv (Maksimal 2 MB, maks. {{ config('park.max_participants', 500) }} peserta). Kolom: <code>No, Nama Lengkap, Peran (Siswa/Guru/Pendamping)</code>.
                            </p>

                            <!-- Live Participant Validation & Preview State -->
                            <div x-show="loading" class="mt-4 p-4 rounded-xl bg-gray-50 border border-gray-200 text-xs text-brand-muted flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-brand-primary" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                Sedang memvalidasi format daftar peserta...
                            </div>

                            <div x-show="errorMessage" class="mt-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                                <span class="font-bold">Gagal Validasi File Peserta:</span>
                                <p x-text="errorMessage" class="mt-1"></p>
                            </div>

                            <div x-show="parsedData" class="mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-xs font-bold text-emerald-900">
                                            <span x-text="parsedData?.count"></span> Peserta Terdeteksi Valid
                                        </span>
                                    </div>
                                    <span class="text-xs px-2.5 py-1 rounded-full font-semibold"
                                          :class="parsedData?.meets_minimum ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900'"
                                          x-text="parsedData?.meets_minimum ? 'Memenuhi Kuota Minimal' : 'Kurang dari Kuota Min. (' + minParticipants + ' org)'">
                                    </span>
                                </div>

                                <div class="overflow-x-auto max-h-48 border border-emerald-200 rounded-lg bg-white">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 font-semibold">
                                            <tr>
                                                <th class="px-3 py-2">No</th>
                                                <th class="px-3 py-2">Nama Lengkap</th>
                                                <th class="px-3 py-2">Peran</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <template x-for="p in parsedData?.preview" :key="p.no">
                                                <tr>
                                                    <td class="px-3 py-1.5 text-gray-500" x-text="p.no"></td>
                                                    <td class="px-3 py-1.5 font-medium text-brand-dark" x-text="p.name"></td>
                                                    <td class="px-3 py-1.5 text-gray-600" x-text="p.role"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-[11px] text-brand-muted mt-2">
                                    Menampilkan cuplikan 10 peserta pertama. Seluruh data akan diverifikasi secara otomatis saat formulir dikirim.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('school-requests.index') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-brand-dark text-sm font-semibold rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-brand-primary hover:bg-brand-primary/90 text-white text-sm font-bold rounded-xl shadow-soft transition-all flex items-center gap-2">
                        <span>Kirim Pengajuan Rombongan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function schoolRequestForm() {
            return {
                selectedPackageId: {{ old('school_package_id', $selectedPackageId) }},
                minParticipants: {{ $packages->firstWhere('id', old('school_package_id', $selectedPackageId))?->min_participants ?? 20 }},
                pricePerPerson: {{ $packages->firstWhere('id', old('school_package_id', $selectedPackageId))?->price_per_person ?? 0 }},
                loading: false,
                errorMessage: null,
                parsedData: null,

                onPackageChange(id, min, price) {
                    this.selectedPackageId = id;
                    this.minParticipants = min;
                    this.pricePerPerson = price;
                    if (this.parsedData) {
                        this.parsedData.meets_minimum = this.parsedData.count >= this.minParticipants;
                    }
                },

                handleFileUpload(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    this.loading = true;
                    this.errorMessage = null;
                    this.parsedData = null;

                    const formData = new FormData();
                    formData.append('participant_file', file);
                    formData.append('package_id', this.selectedPackageId);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route('school-requests.preview') }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'File tidak valid.');
                        }
                        this.parsedData = data;
                        this.parsedData.meets_minimum = data.count >= this.minParticipants;
                    })
                    .catch(err => {
                        this.errorMessage = err.message;
                    })
                    .finally(() => {
                        this.loading = false;
                    });
                }
            }
        }
    </script>
</x-app-layout>
