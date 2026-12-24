<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $kategoriAktif = $request->query('kategori');
        $q = trim((string) $request->query('q', ''));

        $kategori = Post::ofType(Post::TYPE_PENGUMUMAN)
            ->published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $query = Post::ofType(Post::TYPE_PENGUMUMAN)->published()->orderedByDate();
        if ($kategoriAktif) {
            $query->where('category', $kategoriAktif);
        }

        if ($q) {
            $query->whereILike('title', $q)
                ->orWhereILike('excerpt', $q);
        }

        $pengumuman = $query->paginate(9)
            ->withQueryString();

        return view('pengumuman.index', compact('pengumuman', 'kategori', 'kategoriAktif'));
    }

    public function show(string $slug)
    {
        $pengumuman = Post::ofType(Post::TYPE_PENGUMUMAN)
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $terkait = Post::ofType(Post::TYPE_PENGUMUMAN)
            ->published()
            ->whereKeyNot($pengumuman->id)
            ->orderedByDate()
            ->take(4)
            ->get();

        return view('pengumuman.show', compact('pengumuman', 'terkait'));
    }
}