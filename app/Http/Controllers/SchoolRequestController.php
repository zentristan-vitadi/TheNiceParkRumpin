<?php

namespace App\Http\Controllers;

use App\Enums\SchoolRequestStatus;
use App\Http\Requests\StoreSchoolRequestRequest;
use App\Http\Requests\UpdateSchoolRequestRequest;
use App\Models\SchoolPackage;
use App\Models\SchoolRequest;
use App\Services\ParticipantFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SchoolRequestController extends Controller
{
    public function __construct(
        protected ParticipantFileService $participantService
    ) {}

    public function index(Request $request): View
    {
        $requests = SchoolRequest::with(['package', 'order'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('school-requests.index', compact('requests'));
    }

    public function create(Request $request): View
    {
        $packages = SchoolPackage::where('is_active', true)->orderBy('price_per_person')->get();
        $selectedPackageId = (int) $request->query('package_id', $packages->first()?->id ?? 0);

        return view('school-requests.create', compact('packages', 'selectedPackageId'));
    }

    public function store(StoreSchoolRequestRequest $request): RedirectResponse
    {
        $package = SchoolPackage::where('id', $request->school_package_id)
            ->where('is_active', true)
            ->firstOrFail();

        // Parse and validate participants
        $parsed = $this->participantService->parseAndValidate($request->file('participant_file'));

        // Validate minimum participants according to package
        if ($parsed['count'] < $package->min_participants) {
            throw ValidationException::withMessages([
                'participant_file' => "Jumlah peserta yang terdeteksi ({$parsed['count']} orang) kurang dari batas minimum paket {$package->name} (minimal {$package->min_participants} peserta).",
            ]);
        }

        // Store letter in private local disk
        $letterPath = $request->file('letter_file')->store('school-letters', 'local');

        $schoolRequest = SchoolRequest::create([
            'user_id' => $request->user()->id,
            'school_package_id' => $package->id,
            'school_name' => $request->school_name,
            'pic_name' => $request->pic_name,
            'pic_phone' => $request->pic_phone,
            'visit_date' => $request->visit_date,
            'participants' => $parsed['participants'],
            'participant_count' => $parsed['count'],
            'letter_file' => $letterPath,
            'status' => SchoolRequestStatus::Pending,
        ]);

        return redirect()->route('school-requests.show', $schoolRequest)
            ->with('success', 'Pengajuan rombongan sekolah berhasil dikirim! Menunggu persetujuan admin/staf operasional.');
    }

    public function show(Request $request, SchoolRequest $schoolRequest): View
    {
        if ($schoolRequest->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan ini.');
        }

        $schoolRequest->load(['package', 'order.items', 'reviewer']);

        return view('school-requests.show', compact('schoolRequest'));
    }

    public function edit(Request $request, SchoolRequest $schoolRequest): View
    {
        if ($schoolRequest->user_id !== $request->user()->id || ! $schoolRequest->isPending()) {
            abort(403, 'Pengajuan ini tidak dapat diedit karena sudah diproses atau ditinjau.');
        }

        $packages = SchoolPackage::where('is_active', true)->orderBy('price_per_person')->get();

        return view('school-requests.edit', compact('schoolRequest', 'packages'));
    }

    public function update(UpdateSchoolRequestRequest $request, SchoolRequest $schoolRequest): RedirectResponse
    {
        if ($schoolRequest->user_id !== $request->user()->id || ! $schoolRequest->isPending()) {
            abort(403, 'Pengajuan ini tidak dapat diedit.');
        }

        $package = SchoolPackage::where('id', $request->school_package_id)
            ->where('is_active', true)
            ->firstOrFail();

        $updateData = [
            'school_package_id' => $package->id,
            'school_name' => $request->school_name,
            'pic_name' => $request->pic_name,
            'pic_phone' => $request->pic_phone,
            'visit_date' => $request->visit_date,
        ];

        // Process new letter file if uploaded
        if ($request->hasFile('letter_file')) {
            if ($schoolRequest->letter_file && Storage::disk('local')->exists($schoolRequest->letter_file)) {
                Storage::disk('local')->delete($schoolRequest->letter_file);
            }
            $updateData['letter_file'] = $request->file('letter_file')->store('school-letters', 'local');
        }

        // Process new participant file if uploaded
        if ($request->hasFile('participant_file')) {
            $parsed = $this->participantService->parseAndValidate($request->file('participant_file'));

            if ($parsed['count'] < $package->min_participants) {
                throw ValidationException::withMessages([
                    'participant_file' => "Jumlah peserta yang terdeteksi ({$parsed['count']} orang) kurang dari batas minimum paket {$package->name} (minimal {$package->min_participants} peserta).",
                ]);
            }

            $updateData['participants'] = $parsed['participants'];
            $updateData['participant_count'] = $parsed['count'];
        } else {
            // Check existing participant count against potential new package min
            if ($schoolRequest->participant_count < $package->min_participants) {
                throw ValidationException::withMessages([
                    'school_package_id' => "Jumlah peserta saat ini ({$schoolRequest->participant_count} orang) kurang dari batas minimum paket {$package->name} ({$package->min_participants} peserta). Unggah file peserta baru yang sesuai.",
                ]);
            }
        }

        $schoolRequest->update($updateData);

        return redirect()->route('school-requests.show', $schoolRequest)
            ->with('success', 'Perubahan pengajuan rombongan berhasil disimpan.');
    }

    public function destroy(Request $request, SchoolRequest $schoolRequest): RedirectResponse
    {
        if ($schoolRequest->user_id !== $request->user()->id || ! $schoolRequest->isPending()) {
            abort(403, 'Pengajuan ini tidak dapat dibatalkan.');
        }

        if ($schoolRequest->letter_file && Storage::disk('local')->exists($schoolRequest->letter_file)) {
            Storage::disk('local')->delete($schoolRequest->letter_file);
        }

        $schoolRequest->delete();

        return redirect()->route('school-requests.index')
            ->with('success', 'Pengajuan rombongan sekolah berhasil dibatalkan dan dihapus.');
    }

    public function template(): Response
    {
        $csv = $this->participantService->generateTemplateCsv();

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-daftar-peserta-rombongan.csv"',
        ]);
    }

    public function preview(Request $request): JsonResponse
    {
        $request->validate([
            'participant_file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:2048'],
            'package_id' => ['nullable', 'exists:school_packages,id'],
        ]);

        try {
            $parsed = $this->participantService->parseAndValidate($request->file('participant_file'));
            $minRequired = 0;
            if ($request->package_id) {
                $package = SchoolPackage::find($request->package_id);
                $minRequired = $package?->min_participants ?? 0;
            }

            return response()->json([
                'success' => true,
                'count' => $parsed['count'],
                'min_required' => $minRequired,
                'meets_minimum' => $parsed['count'] >= $minRequired,
                'preview' => array_slice($parsed['participants'], 0, 10),
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first('participant_file') ?? 'File tidak valid.',
            ], 422);
        }
    }

    public function letter(Request $request, SchoolRequest $schoolRequest): StreamedResponse
    {
        $user = $request->user();
        if ($schoolRequest->user_id !== $user->id && ! $user->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh dokumen ini.');
        }

        if (! Storage::disk('local')->exists($schoolRequest->letter_file)) {
            abort(404, 'File surat pengajuan tidak ditemukan di server.');
        }

        $filename = 'surat-pengajuan-'.Str::slug($schoolRequest->school_name).'.'.pathinfo($schoolRequest->letter_file, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($schoolRequest->letter_file, $filename);
    }
}
