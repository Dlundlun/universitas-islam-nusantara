<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request, string $type)
    {
        $type = $this->resolveType($type);
        $this->authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $semua = Post::ofType($type)
            ->when($status === 'terbit', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draf', fn ($query) => $query->where('is_published', false))
            ->orderedByDate()
            ->get()
            ->filter(fn (Post $item) => $q === '' || Str::contains(Str::lower($item->title), Str::lower($q)))
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $posts = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $judul = $type === Post::TYPE_BERITA ? 'Kelola Berita' : 'Kelola Pengumuman';

        return view('admin.posts.index', compact('posts', 'type', 'judul', 'q', 'status'));
    }

    public function create(string $type)
    {
        $type = $this->resolveType($type);
        $this->authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post(['type' => $type]),
            'type' => $type,
            'judul' => $type === Post::TYPE_BERITA ? 'Tambah Berita' : 'Tambah Pengumuman',
        ]);
    }

    public function store(PostRequest $request, string $type)
    {
        $type = $this->resolveType($type);
        $this->authorize('create', Post::class);

        $data = $request->validated();

        Post::create(array_merge($data, [
            'type' => $type,
            'user_id' => $request->user()->id,
            'published_at' => $data['published_at'] ?? ($data['is_published'] ? now() : null),
        ]));

        return redirect()->route('admin.posts.index', ['type' => $type])
            ->with('status', $type === Post::TYPE_BERITA ? 'Berita berhasil disimpan.' : 'Pengumuman berhasil disimpan.');
    }

    public function edit(string $type, Post $post)
    {
        $type = $this->resolveType($type);
        $this->authorize('update', $post);
        abort_unless($post->type === $type, 404);

        return view('admin.posts.form', [
            'post' => $post,
            'type' => $type,
            'judul' => $type === Post::TYPE_BERITA ? 'Ubah Berita' : 'Ubah Pengumuman',
        ]);
    }

    public function update(PostRequest $request, string $type, Post $post)
    {
        $type = $this->resolveType($type);
        $this->authorize('update', $post);
        abort_unless($post->type === $type, 404);

        $data = $request->validated();
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? ($post->published_at ?? now()) : null);
        $post->update($data);

        return redirect()->route('admin.posts.index', ['type' => $type])
            ->with('status', 'Perubahan berhasil disimpan.');
    }

    public function destroy(string $type, Post $post)
    {
        $type = $this->resolveType($type);
        $this->authorize('delete', $post);
        abort_unless($post->type === $type, 404);
        $post->delete();

        return redirect()->route('admin.posts.index', ['type' => $type])
            ->with('status', 'Konten berhasil dihapus.');
    }

    private function resolveType(string $type): string
    {
        abort_unless(in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true), 404);

        return $type;
    }
}
