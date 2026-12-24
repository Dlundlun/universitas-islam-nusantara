<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReligiousEventRequest;
use App\Models\ReligiousEvent;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ReligiousEvent::class);

        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $semua = ReligiousEvent::query()
            ->when($status === 'terbit', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draf', fn ($query) => $query->where('is_published', false))
            ->orderBy('starts_at')
            ->orderByDesc('id')
            ->get()
            ->filter(function (ReligiousEvent $item) use ($q) {
                if ($q === '') {
                    return true;
                }

                return Str::contains(Str::lower($item->title), Str::lower($q))
                    || Str::contains(Str::lower($item->speaker), Str::lower($q));
            })
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $agenda = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.agenda.index', compact('agenda', 'q', 'status'));
    }

    public function create()
    {
        $this->authorize('create', ReligiousEvent::class);

        return view('admin.agenda.form', ['agenda' => new ReligiousEvent()]);
    }

    public function store(ReligiousEventRequest $request)
    {
        $this->authorize('create', ReligiousEvent::class);

        ReligiousEvent::create(array_merge($request->validated(), [
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('admin.agenda.index')
            ->with('status', 'Agenda kajian berhasil ditambahkan.');
    }

    public function edit(ReligiousEvent $agenda)
    {
        $this->authorize('update', $agenda);

        return view('admin.agenda.form', compact('agenda'));
    }

    public function update(ReligiousEventRequest $request, ReligiousEvent $agenda)
    {
        $agenda->update($request->validated());

        return redirect()->route('admin.agenda.index')
            ->with('status', 'Agenda kajian berhasil diperbarui.');
    }

    public function destroy(ReligiousEvent $agenda)
    {
        $this->authorize('delete', $agenda);
        $agenda->delete();

        return redirect()->route('admin.agenda.index')
            ->with('status', 'Agenda kajian berhasil dihapus.');
    }
}
