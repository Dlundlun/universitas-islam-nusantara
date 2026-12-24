<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ReligiousEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['nullable', 'string', 'max:100'],
            'bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'q' => ['nullable', 'string', 'max:255'],
        ]);

        $kategoriAktif = $validated['kategori'] ?? null;
        $bulanAktif = $validated['bulan'] ?? null;
        $q = $validated['q'] ?? null;

        $kategori = ReligiousEvent::published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $bulan = ReligiousEvent::published()
            ->orderBy('starts_at')
            ->pluck('starts_at')
            ->map(fn ($tanggal) => $tanggal->format('Y-m'))
            ->unique()
            ->values()
            ->mapWithKeys(fn ($value) => [
                $value => Carbon::createFromFormat('Y-m', $value)->translatedFormat('F Y'),
            ]);

        $filter = fn ($query) => $query
            ->when($kategoriAktif, fn ($q) => $q->where('category', $kategoriAktif))
            ->when($bulanAktif, function ($q) use ($bulanAktif) {
                $awal = Carbon::createFromFormat('Y-m', $bulanAktif)->startOfMonth();
                $akhir = Carbon::createFromFormat('Y-m', $bulanAktif)->endOfMonth();

                return $q->whereBetween('starts_at', [$awal, $akhir]);
            });

        $agenda = ReligiousEvent::published()
            ->orderedByStart()
            ->when($q, fn ($q) => $q->whereILike('title', '%'.$q.'%')->orWhereILike('speaker', '%'.$q.'%'))
            ->tap($filter)
            ->upcoming()
            ->paginate(9)
            ->withQueryString();

        $agendaLewat = ReligiousEvent::published()
            ->tap($filter)
            ->past()
            ->orderByDesc('starts_at')
            ->take(6)
            ->get();

        return view('agenda.index', compact(
            'agenda',
            'agendaLewat',
            'kategori',
            'kategoriAktif',
            'bulan',
            'bulanAktif'
        ));
    }

    public function show(string $slug)
    {
        $agenda = ReligiousEvent::published()->where('slug', $slug)->firstOrFail();

        $terkait = ReligiousEvent::published()
            ->whereKeyNot($agenda->id)
            ->upcoming()
            ->orderedByStart()
            ->take(3)
            ->get();

        return view('agenda.show', compact('agenda', 'terkait'));
    }
}