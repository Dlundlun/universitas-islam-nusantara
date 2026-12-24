<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HeroSlideController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage-portal');

        $q = trim((string) $request->query('q', ''));

        $query = HeroSlide::query()
            ->when($q, fn ($q) => $q->whereILike('title', '%'.$q.'%'));

        $semua = $query->get()->filter(fn (HeroSlide $item) => $q === '' || Str::contains(Str::lower($item->title), Str::lower($q)));

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $slides = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.hero-slides.index', compact('slides', 'q'));
    }

    public function create()
    {
        $this->authorize('manage-portal');

        return view('admin.hero-slides.form', ['slide' => new HeroSlide()]);
    }

    public function store(HeroSlideRequest $request)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload via configured disk
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('hero_slides', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        }

        HeroSlide::create(array_merge($data, [
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Slide hero berhasil ditambahkan.');
    }

    public function edit(HeroSlide $slide)
    {
        $this->authorize('manage-portal');

        return view('admin.hero-slides.form', ['slide' => $slide]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $slide)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload/replacement via configured disk
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($slide->image) {
                \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($slide->image);
            }
            $path = $request->file('image')->store('hero_slides', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        } elseif ($request->filled('image')) {
            // Keep existing image if not uploading new one but providing a path string
            $data['image'] = $request->input('image');
        }

        $slide->update($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Slide hero berhasil diperbarui.');
    }

    public function destroy(HeroSlide $slide)
    {
        $this->authorize('manage-portal');

        // Delete image from storage
        if ($slide->image) {
            \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($slide->image);
        }

        $slide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Slide hero berhasil dihapus.');
    }
}