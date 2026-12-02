<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchoolPackageRequest;
use App\Models\SchoolPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SchoolPackageController extends Controller
{
    public function index(): View
    {
        $packages = SchoolPackage::query()
            ->withCount('bookings')
            ->latest()
            ->paginate(10);

        return view('admin.school-packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.school-packages.create');
    }

    public function store(SchoolPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('school-packages', 'public');
        }

        SchoolPackage::create($data);

        return redirect()
            ->route('admin.school-packages.index')
            ->with('success', 'Paket kunjungan sekolah berhasil ditambahkan.');
    }

    public function edit(SchoolPackage $schoolPackage): View
    {
        return view('admin.school-packages.edit', compact('schoolPackage'));
    }

    public function update(SchoolPackageRequest $request, SchoolPackage $schoolPackage): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($schoolPackage->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $schoolPackage->id);
        }

        if ($request->hasFile('image')) {
            if ($schoolPackage->image && ! str_starts_with($schoolPackage->image, 'http')) {
                Storage::disk('public')->delete($schoolPackage->image);
            }
            $data['image'] = $request->file('image')->store('school-packages', 'public');
        }

        $schoolPackage->update($data);

        return redirect()
            ->route('admin.school-packages.index')
            ->with('success', 'Paket kunjungan sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolPackage $schoolPackage): RedirectResponse
    {
        if ($schoolPackage->bookings()->exists()) {
            $schoolPackage->update(['is_active' => false]);

            return redirect()
                ->route('admin.school-packages.index')
                ->with('info', 'Paket memiliki riwayat pengajuan sehingga dinonaktifkan alih-alih dihapus permanen.');
        }

        if ($schoolPackage->image && ! str_starts_with($schoolPackage->image, 'http')) {
            Storage::disk('public')->delete($schoolPackage->image);
        }

        $schoolPackage->delete();

        return redirect()
            ->route('admin.school-packages.index')
            ->with('success', 'Paket kunjungan sekolah berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            SchoolPackage::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
