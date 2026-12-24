<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage-portal');

        $q = trim((string) $request->query('q', ''));

        $query = Facility::query()
            ->when($q, fn ($q) => $q->whereILike('name', '%'.$q.'%'));

        $semua = $query->get()->filter(fn (Facility $item) => $q === '' || Str::contains(Str::lower($item->name), Str::lower($q)));

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $facilities = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.facilities.index', compact('facilities', 'q'));
    }

    public function create()
    {
        $this->authorize('manage-portal');

        return view('admin.facilities.form', ['facility' => new Facility()]);
    }

    public function store(FacilityRequest $request)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload via configured disk
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('facilities', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        }

        Facility::create(array_merge($data, [
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        $this->authorize('manage-portal');

        return view('admin.facilities.form', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload/replacement via configured disk
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($facility->image) {
                \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($facility->image);
            }
            $path = $request->file('image')->store('facilities', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->input('image');
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $this->authorize('manage-portal');

        // Delete image from storage
        if ($facility->image) {
            \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($facility->image);
        }

        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}