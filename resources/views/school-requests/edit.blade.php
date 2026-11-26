<x-app-layout>
    <div class="py-12 bg-brand-light min-h-screen" x-data="schoolRequestEditForm()">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Navigation Back -->
            <div class="mb-6">
                <a href="{{ route('school-requests.show', $schoolRequest) }}"
                   class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Detail Pengajuan
                </a>
            </div>

            <!-- Header -->
            <div class="mb-8">
                <span class="inline-block px-3 py-1 bg-amber-100 text-amber-800 text-xs font-semibold rounded-full uppercase tracking-wider mb-2">
                    Ubah Pengajuan
                </span>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-dark">
                    Perbarui Formulir Rombongan Sekolah
                </h1>
                <p class="text-sm text-brand-muted mt-1">
                    Anda dapat memperbarui informasi sebelum pengajuan disetujui atau ditolak oleh staf.
                </p>
            </div>

            <!-- Error Notification -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Terdapat kesalahan pada input Anda:
                    </div>
                    <ul class="list-disc list-inside space-y-1 ml-5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('school-requests.update', $schoolRequest) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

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
                                       {{ old('school_package_id', $schoolRequest->school_package_id) == $pkg->id ? 'checked' : '' }}>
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
                            <input type="text" id="school_name" name="school_name"
                                   value="{{ old('school_name', $schoolRequest->school_name) }}"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>

                        <div>
                            <label for="pic_name" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Nama PIC / Koordinator <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="pic_name" name="pic_name"
                                   value="{{ old('pic_name', $schoolRequest->pic_name) }}"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>

                        <div>
                            <label for="pic_phone" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                No. Telepon / WhatsApp PIC <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" id="pic_phone" name="pic_phone"
                                   value="{{ old('pic_phone', $schoolRequest->pic_phone) }}"
                                   required
                                   class="w-full rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Jadwal & Berkas -->
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-brand-border">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-white text-xs font-bold flex items-center justify-center">3</span>
                        <h2 class="font-heading text-lg font-bold text-brand-dark">Jadwal & Berkas Persyaratan</h2>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="visit_date" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Rencana Tanggal Kunjungan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="visit_date" name="visit_date"
                                   value="{{ old('visit_date', $schoolRequest->visit_date->format('Y-m-d')) }}"
                                   min="{{ now()->addDays(config('park.school_min_days', 7))->format('Y-m-d') }}"
                                   max="{{ now()->addDays(config('park.max_booking_days', 90))->format('Y-m-d') }}"
                                   required
                                   class="w-full sm:w-72 rounded-xl border-gray-200 text-sm focus:border-brand-primary focus:ring-brand-primary py-2.5">
                        </div>

                        <!-- Surat Permohonan Resmi -->
                        <div class="pt-4 border-t border-gray-100">
                            <label for="letter_file" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                                Surat Permohonan Resmi Sekolah (Opsional, unggah jika ingin mengganti)
                            </label>
                            <input type="file" id="letter_file" name="letter_file"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="block w-full text-xs text-brand-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-brand-dark hover:file:bg-gray-200">
                            <p class="text-xs text-brand-muted mt-1.5">
                                File saat ini: <a href="{{ route('school-requests.letter', $schoolRequest) }}" class="text-brand-primary underline">Unduh surat yang terpasang</a>
                            </p>
                        </div>

                        <!-- File Excel Daftar Peserta -->
                        <div class="pt-4 border-t border-gray-100">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <label for="participant_file" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark">
                                    Daftar Nama Peserta (Opsional, unggah jika ingin memperbarui)
                                </label>
                                <a href="{{ route('school-requests.template') }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary hover:underline">
                                    Unduh Format Template Peserta (.csv)
                                </a>
                            </div>

                            <input type="file" id="participant_file" name="participant_file"
                                   accept=".xlsx,.csv,.txt"
                                   class="block w-full text-xs text-brand-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-primary file:text-white hover:file:bg-brand-primary/90">
                            <p class="text-xs text-brand-muted mt-1.5">
                                Saat ini terdaftar: <strong>{{ $schoolRequest->participant_count }} orang</strong>. Jika tidak diunggah ulang, data peserta sebelumnya tetap digunakan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('school-requests.show', $schoolRequest) }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-brand-dark text-sm font-semibold rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-8 py-3 bg-brand-primary hover:bg-brand-primary/90 text-white text-sm font-bold rounded-xl shadow-soft transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function schoolRequestEditForm() {
            return {
                selectedPackageId: {{ old('school_package_id', $schoolRequest->school_package_id) }},
                minParticipants: {{ $packages->firstWhere('id', old('school_package_id', $schoolRequest->school_package_id))?->min_participants ?? 20 }},
                pricePerPerson: {{ $packages->firstWhere('id', old('school_package_id', $schoolRequest->school_package_id))?->price_per_person ?? 0 }},

                onPackageChange(id, min, price) {
                    this.selectedPackageId = id;
                    this.minParticipants = min;
                    this.pricePerPerson = price;
                }
            }
        }
    </script>
</x-app-layout>
