<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SiteLinkController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage-portal');

        $q = trim((string) $request->query('q', ''));

        $query = SiteLink::query()
            ->when($q, fn ($q) => $q->whereILike('label', '%'.$q.'%'));

        $semua = $query->get()->filter(fn (SiteLink $item) => $q === '' || Str::contains(Str::lower($item->label), Str::lower($q)));

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $links = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.site-links.index', compact('links', 'q'));
    }

    public function create()
    {
        $this->authorize('manage-portal');

        return view('admin.site-links.form', ['link' => new SiteLink()]);
    }

    public function store(SiteLinkRequest $request)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        SiteLink::create(array_merge($data, [
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $link)
    {
        $this->authorize('manage-portal');

        return view('admin.site-links.form', ['link' => $link]);
    }

    public function update(SiteLinkRequest $request, SiteLink $link)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        $link->update($data);

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $link)
    {
        $this->authorize('manage-portal');

        $link->delete();

        return redirect()->route('admin.site-links.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}