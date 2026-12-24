<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $kategoriAktif = $request->query('kategori');
        $q = trim((string) $request->query('q', ''));

        $kategori = Post::ofType(Post::TYPE_BERITA)
            ->published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $query = Post::ofType(Post::TYPE_BERITA)->published()->orderedByDate();
        if ($kategoriAktif) {
            $query->where('category', $kategoriAktif);
        }

        if ($q) {
            $semua = $query->whereILike('title', $q)
                ->orWhereILike('excerpt', $q)
                ->get()
                ->values();
        } else {
            $semua = $query->get()->values();
        }

        $perPage = 9;
        $page = max(1, (int) $request->query('page', 1));
        $berita = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $beritaUtama = $page === 1 ? $berita->first() : null;
        $beritaLainnya = $page === 1 ? $berita->skip(1)->values() : $berita->items();

        return view('berita.index', compact('berita', 'beritaUtama', 'beritaLainnya', 'kategori', 'kategoriAktif', 'q'));
    }

    public function show(string $slug)
    {
        $berita = Post::ofType(Post::TYPE_BERITA)->published()->where('slug', $slug)->firstOrFail();

        $terkait = Post::ofType(Post::TYPE_BERITA)
            ->published()
            ->whereKeyNot($berita->id)
            ->orderedByDate()
            ->take(3)
            ->get();

        return view('berita.show', compact('berita', 'terkait'));
    }
}