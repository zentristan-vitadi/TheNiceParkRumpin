<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::ordered()->paginate(10);

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        $facility = new Facility([
            'is_active' => true,
            'sort_order' => Facility::max('sort_order') + 1,
        ]);

        return view('admin.facilities.create', compact('facility'));
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('facilities', 'public');
            $data['image'] = 'storage/'.$path;
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas baru berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            if ($facility->image && str_starts_with($facility->image, 'storage/facilities/')) {
                $oldPath = str_replace('storage/', '', $facility->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image_file')->store('facilities', 'public');
            $data['image'] = 'storage/'.$path;
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus (soft delete).');
    }
}
