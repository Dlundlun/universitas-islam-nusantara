<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $q = trim((string) $request->query('q', ''));

        $semua = User::orderBy('name')
            ->get()
            ->filter(fn (User $item) => $q === ''
                || Str::contains(Str::lower($item->name), Str::lower($q))
                || Str::contains(Str::lower($item->email), Str::lower($q)))
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $users = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(UserRequest $request)
    {
        $this->authorize('create', User::class);

        User::create($request->validated());

        return redirect()->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }
}
