<x-app-layout>
    <x-slot name="title">
        Pemesanan Tiket Umum - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16"
         x-data="{
            visitDate: '{{ old('visit_date', date('Y-m-d')) }}',
            fastLanePrice: {{ $fastLanePrice }},
            tickets: {
                @foreach($tickets as $t)
                    {{ $t->id }}: {
                        id: {{ $t->id }},
                        name: '{{ addslashes($t->name) }}',
                        price: {{ (float)$t->price }},
                        qty: {{ old('tickets.' . $t->id . '.quantity', ($t->id == $preselectedTicketId ? 1 : 0)) }},
                        fastLaneQty: {{ old('tickets.' . $t->id . '.fast_lane_qty', 0) }}
                    },
                @endforeach
            },
            changeQty(id, delta) {
                let current = this.tickets[id].qty;
                let next = Math.max(0, current + delta);
                let totalOther = this.totalTicketCount() - current;
                if (totalOther + next > {{ $maxTicketsPerOrder }}) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Batas Tiket!',
                        text: 'Maksimal pemesanan tiket umum adalah {{ $maxTicketsPerOrder }} tiket.',
                        confirmButtonColor: '#1E6B3B',
                        confirmButtonText: 'OK',
                    });
                    return;
                }
                this.tickets[id].qty = next;
                if (this.tickets[id].fastLaneQty > next) {
                    this.tickets[id].fastLaneQty = next;
                }
            },
            changeFastLane(id, delta) {
                let current = this.tickets[id].fastLaneQty;
                let max = this.tickets[id].qty;
                let next = Math.max(0, Math.min(max, current + delta));
                this.tickets[id].fastLaneQty = next;
            },
            totalTicketCount() {
                return Object.values(this.tickets).reduce((sum, t) => sum + (parseInt(t.qty) || 0), 0);
            },
            ticketSubtotal() {
                return Object.values(this.tickets).reduce((sum, t) => sum + ((parseInt(t.qty) || 0) * t.price), 0);
            },
            fastLaneSubtotal() {
                return Object.values(this.tickets).reduce((sum, t) => sum + ((parseInt(t.fastLaneQty) || 0) * this.fastLanePrice), 0);
            },
            estimatedTotal() {
                return this.ticketSubtotal() + this.fastLaneSubtotal();
            },
            formatRupiah(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }
         }">

        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-brand-muted mb-8">
            <a href="{{ url('/') }}" class="hover:text-brand-primary">Beranda</a>
            <span>/</span>
            <a href="{{ route('tickets.index') }}" class="hover:text-brand-primary">Katalog Tiket</a>
            <span>/</span>
            <span class="text-brand-ink font-medium">Pemesanan Tiket Umum</span>
        </nav>

        <div class="mb-10">
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary inline-block mb-2">
                Jalur Tiket Umum
            </span>
            <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-brand-dark">
                Formulir Pemesanan Tiket
            </h1>
            <p class="text-sm text-brand-muted mt-2">
                Pilih tanggal kunjungan dan jumlah tiket yang Anda butuhkan. Tersedia jalur antrean cepat (Fast Lane).
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-8 p-4 rounded-2xl bg-[#FBE9E7] border border-brand-danger/30 text-brand-danger text-sm flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation mt-0.5 text-base shrink-0"></i>
                <div class="space-y-1">
                    <p class="font-semibold">Mohon periksa kembali formulir Anda:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            @csrf

            <!-- Left: Inputs (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- 1. Tanggal Kunjungan -->
                <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-soft-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-brand-border">
                        <div class="w-8 h-8 rounded-full bg-brand-tertiary text-brand-primary font-bold flex items-center justify-center text-sm">
                            1
                        </div>
                        <h2 class="font-heading font-bold text-lg text-brand-dark">
                            Pilih Tanggal Kunjungan
                        </h2>
                    </div>

                    <div>
                        <label for="visit_date" class="block text-sm font-medium text-brand-dark mb-1.5">
                            Tanggal Kedatangan <span class="text-brand-danger">*</span>
                        </label>
                        <input type="date" name="visit_date" id="visit_date" required
                               x-model="visitDate"
                               min="{{ date('Y-m-d') }}"
                               max="{{ date('Y-m-d', strtotime('+' . $maxBookingDays . ' days')) }}"
                               class="w-full sm:max-w-md rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
                        <p class="text-xs text-brand-muted mt-2">
                            Tiket hanya berlaku pada tanggal kedatangan yang dipilih. Pemesanan dibuka hingga {{ $maxBookingDays }} hari ke depan.
                        </p>
                        <x-input-error :messages="$errors->get('visit_date')" class="mt-1.5 text-xs text-brand-danger" />
                    </div>
                </div>

                <!-- 2. Pilih Tiket & Fast Lane Stepper -->
                <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-soft-sm">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-brand-border">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-brand-tertiary text-brand-primary font-bold flex items-center justify-center text-sm">
                                2
                            </div>
                            <h2 class="font-heading font-bold text-lg text-brand-dark">
                                Jumlah Tiket & Tambahan Fast Lane
                            </h2>
                        </div>
                        <span class="text-xs text-brand-muted hidden sm:inline">Maks. {{ $maxTicketsPerOrder }} tiket / pesanan</span>
                    </div>

                    <div class="space-y-6 divide-y divide-brand-border">
                        @foreach($tickets as $ticket)
                            <div class="pt-6 first:pt-0">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <h3 class="font-heading font-bold text-base text-brand-dark">
                                            {{ $ticket->name }}
                                        </h3>
                                        <p class="text-xs text-brand-muted mt-0.5 line-clamp-2 max-w-md">
                                            {{ $ticket->description ?: 'Akses penuh ke taman dan playground.' }}
                                        </p>
                                        <div class="flex items-baseline gap-1 mt-1.5">
                                            <span class="text-xs font-semibold text-brand-dark">Rp</span>
                                            <span class="font-heading font-bold text-lg text-brand-primary">
                                                {{ number_format($ticket->price, 0, ',', '.') }}
                                            </span>
                                            <span class="text-[11px] text-brand-muted">/ orang</span>
                                        </div>
                                    </div>

                                    <!-- Stepper Tiket Reguler -->
                                    <div class="flex items-center gap-3 self-end sm:self-center">
                                        <button type="button"
                                                @click="changeQty({{ $ticket->id }}, -1)"
                                                :disabled="tickets[{{ $ticket->id }}].qty <= 0"
                                                class="w-9 h-9 rounded-xl border border-brand-border flex items-center justify-center text-brand-dark hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                                            <i class="fa-solid fa-minus text-xs"></i>
                                        </button>

                                        <input type="number"
                                               name="tickets[{{ $ticket->id }}][quantity]"
                                               x-model.number="tickets[{{ $ticket->id }}].qty"
                                               readonly
                                               class="w-12 text-center font-heading font-bold text-base border-0 p-0 text-brand-dark focus:ring-0">

                                        <button type="button"
                                                @click="changeQty({{ $ticket->id }}, 1)"
                                                class="w-9 h-9 rounded-xl border border-brand-border flex items-center justify-center text-brand-dark hover:bg-gray-100 transition-colors">
                                            <i class="fa-solid fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Add-on Fast Lane -->
                                <div x-show="tickets[{{ $ticket->id }}].qty > 0"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 -translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="mt-4 p-4 rounded-2xl bg-brand-tertiary/40 border border-brand-secondary/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-bolt text-brand-secondary text-xs"></i>
                                            <span class="text-xs font-semibold text-brand-dark">Add-on Fast Lane</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-brand-secondary/20 text-brand-primary font-medium">Bebas Antre</span>
                                        </div>
                                        <p class="text-[11px] text-brand-muted mt-0.5">
                                            Jalur cepat khusus tanpa antre (+Rp {{ number_format($fastLanePrice, 0, ',', '.') }}/tiket)
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3 self-end sm:self-center">
                                        <button type="button"
                                                @click="changeFastLane({{ $ticket->id }}, -1)"
                                                :disabled="tickets[{{ $ticket->id }}].fastLaneQty <= 0"
                                                class="w-8 h-8 rounded-lg bg-white border border-brand-border flex items-center justify-center text-brand-dark hover:bg-gray-50 disabled:opacity-40 transition-colors">
                                            <i class="fa-solid fa-minus text-[10px]"></i>
                                        </button>

                                        <input type="number"
                                               name="tickets[{{ $ticket->id }}][fast_lane_qty]"
                                               x-model.number="tickets[{{ $ticket->id }}].fastLaneQty"
                                               readonly
                                               class="w-10 text-center font-semibold text-sm border-0 p-0 text-brand-primary bg-transparent focus:ring-0">

                                        <button type="button"
                                                @click="changeFastLane({{ $ticket->id }}, 1)"
                                                :disabled="tickets[{{ $ticket->id }}].fastLaneQty >= tickets[{{ $ticket->id }}].qty"
                                                class="w-8 h-8 rounded-lg bg-white border border-brand-border flex items-center justify-center text-brand-dark hover:bg-gray-50 disabled:opacity-40 transition-colors">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary Sticky (4 cols) -->
            <div class="lg:col-span-4 sticky top-28 space-y-6">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft-sm space-y-6">
                    <h3 class="font-heading font-bold text-lg text-brand-dark pb-3 border-b border-brand-border">
                        Ringkasan Pesanan
                    </h3>

                    <div class="space-y-3 text-sm">
                        <!-- Tanggal -->
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-brand-muted">Tanggal Kunjungan</span>
                            <span class="font-semibold text-brand-dark" x-text="visitDate || '-'"></span>
                        </div>

                        <!-- Jumlah Tiket -->
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-brand-muted">Total Tiket</span>
                            <span class="font-semibold text-brand-dark">
                                <span x-text="totalTicketCount()"></span> tiket
                            </span>
                        </div>

                        <!-- Subtotal Tiket -->
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-brand-muted">Subtotal Tiket</span>
                            <span class="font-semibold text-brand-dark">
                                Rp <span x-text="formatRupiah(ticketSubtotal())"></span>
                            </span>
                        </div>

                        <!-- Subtotal Fast Lane -->
                        <div class="flex justify-between items-center text-xs" x-show="fastLaneSubtotal() > 0">
                            <span class="text-brand-muted">Add-on Fast Lane</span>
                            <span class="font-semibold text-brand-primary">
                                +Rp <span x-text="formatRupiah(fastLaneSubtotal())"></span>
                            </span>
                        </div>

                        <!-- Diskon info -->
                        @if($activeDiscounts->isNotEmpty())
                            <div class="pt-2 text-[11px] text-brand-secondary flex items-center gap-1.5">
                                <i class="fa-solid fa-tag"></i>
                                <span>Diskon otomatis akan dihitung di server pada halaman checkout.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Total Estimasi -->
                    <div class="pt-4 border-t border-brand-border flex items-baseline justify-between">
                        <span class="font-heading font-bold text-sm text-brand-dark">Total Biaya</span>
                        <div class="text-right">
                            <div class="flex items-baseline gap-1">
                                <span class="text-xs font-semibold text-brand-dark">Rp</span>
                                <span class="font-heading font-extrabold text-2xl text-brand-primary">
                                    <span x-text="formatRupiah(estimatedTotal())"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            :disabled="totalTicketCount() < 1"
                            class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-brand-ink bg-brand-accent hover:bg-brand-accent-dark disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-sm">
                        Lanjut ke Pembayaran &rarr;
                    </button>

                    <p class="text-[11px] text-brand-muted text-center leading-relaxed">
                        Dengan melanjutkan, Anda menyetujui ketentuan pemesanan tiket The Nice Park Rumpin.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
