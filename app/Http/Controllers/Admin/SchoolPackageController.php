<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchoolPackageRequest;
use App\Models\SchoolPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SchoolPackageController extends Controller
{
    public function index(): View
    {
        $packages = SchoolPackage::latest()->paginate(10);

        return view('admin.school-packages.index', compact('packages'));
    }

    public function create(): View
    {
        $schoolPackage = new SchoolPackage([
            'is_active' => true,
            'min_participants' => 20,
        ]);

        return view('admin.school-packages.create', compact('schoolPackage'));
    }

    public function store(SchoolPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('school-packages', 'public');
            $data['image'] = 'storage/'.$path;
        }

        SchoolPackage::create($data);

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Paket kunjungan sekolah berhasil ditambahkan.');
    }

    public function edit(SchoolPackage $schoolPackage): View
    {
        return view('admin.school-packages.edit', compact('schoolPackage'));
    }

    public function update(SchoolPackageRequest $request, SchoolPackage $schoolPackage): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            // Delete old uploaded image if stored in public storage
            if ($schoolPackage->image && str_starts_with($schoolPackage->image, 'storage/school-packages/')) {
                $oldPath = str_replace('storage/', '', $schoolPackage->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image_file')->store('school-packages', 'public');
            $data['image'] = 'storage/'.$path;
        }

        $schoolPackage->update($data);

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Data paket sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolPackage $schoolPackage): RedirectResponse
    {
        $schoolPackage->delete();

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Paket sekolah berhasil dihapus (soft delete).');
    }
}
