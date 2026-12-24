<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PortalModuleController extends Controller
{
    public function __invoke(Request $request)
    {
        $judul = match ($request->route()->getName()) {
            'admin.konten-portal' => 'Konten Portal',
            'admin.prodi-fasilitas' => 'Program Studi & Fasilitas',
            default => abort(404),
        };

        return view('admin.coming-soon', compact('judul'));
    }
}
