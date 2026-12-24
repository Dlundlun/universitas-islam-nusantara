<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class StudyProgramController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage-portal');

        $q = trim((string) $request->query('q', ''));

        $query = StudyProgram::query()
            ->when($q, fn ($q) => $q->whereILike('name', '%'.$q.'%'));

        $semua = $query->get()->filter(fn (StudyProgram $item) => $q === '' || Str::contains(Str::lower($item->name), Str::lower($q)));

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $programs = new LengthAwarePaginator(
            $semua->forPage($page, $perPage),
            $semua->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.study-programs.index', compact('programs', 'q'));
    }

    public function create()
    {
        $this->authorize('manage-portal');

        return view('admin.study-programs.form', ['program' => new StudyProgram()]);
    }

    public function store(StudyProgramRequest $request)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload via configured disk
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('study_programs', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        }

        StudyProgram::create(array_merge($data, [
            'user_id' => $request->user()->id,
        ]));

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program)
    {
        $this->authorize('manage-portal');

        return view('admin.study-programs.form', ['program' => $program]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program)
    {
        $this->authorize('manage-portal');

        $data = $request->validated();

        // Handle image upload/replacement via configured disk
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($program->image) {
                \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($program->image);
            }
            $path = $request->file('image')->store('study_programs', config('portal.upload_disk' ?? 'local'));
            $data['image'] = $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->input('image');
        }

        $program->update($data);

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program)
    {
        $this->authorize('manage-portal');

        // Delete image from storage
        if ($program->image) {
            \Storage::disk(config('portal.upload_disk' ?? 'local'))->delete($program->image);
        }

        $program->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}