<x-admin-layout>
    <x-slot name="header">
        Pemindai QR Gerbang Masuk
    </x-slot>

    @push('styles')
        @vite('resources/css/gate.css')
    @endpush

    <div id="gate"
         class="gate"
         data-check-url="{{ route('admin.gate.check', [], false) }}"
         data-confirm-url="{{ route('admin.gate.confirm', [], false) }}">

        <p class="gate__summary">
            <span>
                Masuk hari ini:
                <strong id="gate-order-count">{{ $orderCount }}</strong> order,
                <strong id="gate-visitor-count">{{ $visitorCount }}</strong> pengunjung.
            </span>
            <a href="{{ route('admin.gate.entries') }}">Lihat daftar &rarr;</a>
        </p>

        <div class="gate__camera">
            <video id="gate-video" playsinline muted></video>
        </div>

        <p id="gate-cam-error" class="gate__error" role="alert" hidden></p>

        <div class="gate__actions">
            <button type="button" id="gate-start" class="gate__btn gate__btn--primary">
                <i class="fa-solid fa-camera"></i>
                <span>Mulai pindai</span>
            </button>
            <button type="button" id="gate-switch" class="gate__btn gate__btn--secondary" hidden>
                <i class="fa-solid fa-camera-rotate"></i>
                <span>Ganti kamera</span>
            </button>
            <button type="button" id="gate-flash" class="gate__btn gate__btn--secondary" hidden>
                Senter
            </button>
        </div>

        <form id="gate-manual" class="gate__manual" autocomplete="off">
            <label for="gate-code">Atau masukkan kode booking manual</label>
            <div class="gate__manual-row">
                <input id="gate-code" type="text" maxlength="50" placeholder="NPR-20261130-A8K2QX" required>
                <button type="submit" class="gate__btn gate__btn--secondary">Periksa</button>
            </div>
        </form>

        <section id="gate-result" class="gate-result" aria-live="polite" hidden></section>
    </div>

    @push('scripts')
        @vite('resources/js/gate.js')
    @endpush
</x-admin-layout>
