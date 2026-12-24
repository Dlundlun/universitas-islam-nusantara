<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ReligiousEvent;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        $statistik = [
            'agenda_mendatang' => ReligiousEvent::published()->upcoming()->count(),
            'agenda_bulan_ini' => ReligiousEvent::published()
                ->whereBetween('starts_at', [$awalBulan, $akhirBulan])
                ->count(),
            'berita_terbit' => Post::ofType(Post::TYPE_BERITA)->published()->count(),
            'pengumuman_terbit' => Post::ofType(Post::TYPE_PENGUMUMAN)->published()->count(),
        ];

        $jadwalMendatang = ReligiousEvent::published()
            ->upcoming()
            ->orderedByStart()
            ->take(5)
            ->get();

        $agendaTerbaru = ReligiousEvent::orderByDesc('updated_at')->take(3)->get();
        $postTerbaru = Post::orderByDesc('updated_at')->take(3)->get();

        $aktivitas = $agendaTerbaru
            ->map(fn ($item) => [
                'judul' => $item->title,
                'jenis' => 'Agenda Kajian',
                'status' => $item->is_published ? 'diterbitkan' : 'disimpan sebagai draf',
                'waktu' => $item->updated_at->translatedFormat('d M Y, H.i'),
                'urutan' => $item->updated_at->timestamp,
            ])
            ->concat($postTerbaru->map(fn ($item) => [
                'judul' => $item->title,
                'jenis' => $item->type === Post::TYPE_BERITA ? 'Berita' : 'Pengumuman',
                'status' => $item->is_published ? 'diterbitkan' : 'disimpan sebagai draf',
                'waktu' => $item->updated_at->translatedFormat('d M Y, H.i'),
                'urutan' => $item->updated_at->timestamp,
            ]))
            ->sortByDesc('urutan')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact('statistik', 'jadwalMendatang', 'aktivitas'));
    }
}
