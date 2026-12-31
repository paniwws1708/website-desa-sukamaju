<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactWhatsAppRequest;
use App\Http\Requests\UmkmSearchRequest;
use App\Models\Gallery;
use App\Models\Official;
use App\Models\Post;
use App\Models\Potential;
use App\Models\Setting;
use App\Models\Umkm;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $setting = Setting::current();
        $fiturUmkm = (bool) config('desa.fitur_umkm', false);

        $umkmCategories = $fiturUmkm
            ? Umkm::query()
                ->visible()
                ->select('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori')
            : collect();

        $featuredUmkm = $fiturUmkm
            ? Umkm::query()
                ->visible()
                ->latest('id')
                ->take(4)
                ->get()
            : collect();

        $potentials = Potential::query()
            ->latest('id')
            ->take(3)
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $galleries = Gallery::query()
            ->latest('id')
            ->take(4)
            ->get();

        return view('public.home', compact(
            'setting',
            'umkmCategories',
            'featuredUmkm',
            'potentials',
            'latestPosts',
            'galleries'
        ));
    }

    public function profil(): View
    {
        $setting = Setting::current();
        $galleries = Gallery::query()->latest('id')->get();

        return view('public.profil', compact('setting', 'galleries'));
    }

    public function wilayah(): View
    {
        $setting = Setting::current();
        $wilayahs = Wilayah::query()->ordered()->get();

        $totals = [
            'laki_laki' => (int) $wilayahs->sum('laki_laki'),
            'perempuan' => (int) $wilayahs->sum('perempuan'),
            'total' => (int) $wilayahs->sum(fn (Wilayah $w): int => $w->total),
            'jumlah_kk' => (int) $wilayahs->sum('jumlah_kk'),
            'jumlah_kk_miskin' => (int) $wilayahs->sum('jumlah_kk_miskin'),
        ];

        return view('public.wilayah', compact('setting', 'wilayahs', 'totals'));
    }

    public function pemerintah(): View
    {
        $setting = Setting::current();
        $officials = Official::query()->ordered()->get();
        $namaDesa = $setting->nama_desa ?? 'Desa Sukamaju';

        $byId = $officials->keyBy('id');
        $childrenMap = $officials
            ->filter(fn (Official $official): bool => $official->parent_id !== null && $byId->has($official->parent_id))
            ->groupBy('parent_id');

        $roots = $officials
            ->filter(fn (Official $official): bool => $official->parent_id === null || ! $byId->has($official->parent_id))
            ->values();

        $hasHierarchy = $childrenMap->isNotEmpty();

        $payloads = $officials
            ->mapWithKeys(fn (Official $official): array => [
                $official->id => $official->toPopupPayload($namaDesa),
            ])
            ->all();

        return view('public.pemerintah', compact(
            'setting',
            'officials',
            'roots',
            'childrenMap',
            'hasHierarchy',
            'payloads'
        ));
    }

    public function potensi(): View
    {
        $setting = Setting::current();
        $potentials = Potential::query()->latest('id')->get();

        return view('public.potensi', compact('setting', 'potentials'));
    }

    public function potensiDetail(Potential $potential): View
    {
        $setting = Setting::current();
        $galeriItems = $potential->galeriItems();
        $relatedPotentials = Potential::query()
            ->whereKeyNot($potential->getKey())
            ->latest('id')
            ->take(3)
            ->get();

        return view('public.potensi-detail', compact(
            'setting',
            'potential',
            'galeriItems',
            'relatedPotentials'
        ));
    }

    public function umkm(UmkmSearchRequest $request): View
    {
        abort_unless((bool) config('desa.fitur_umkm', false), 404);

        $setting = Setting::current();
        $validated = $request->validated();
        $searchQuery = trim((string) ($validated['q'] ?? ''));
        $selectedCategory = trim((string) ($validated['kategori'] ?? ''));

        $categories = Umkm::query()
            ->visible()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $umkms = Umkm::query()
            ->visible()
            ->when($searchQuery !== '', fn ($query) => $query->search($searchQuery))
            ->when($selectedCategory !== '', fn ($query) => $query->where('kategori', $selectedCategory))
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.umkm', compact(
            'setting',
            'umkms',
            'categories',
            'searchQuery',
            'selectedCategory'
        ));
    }

    public function berita(Request $request): View
    {
        $setting = Setting::current();
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $searchQuery = trim((string) ($validated['q'] ?? ''));

        $posts = Post::query()
            ->published()
            ->when($searchQuery !== '', function ($query) use ($searchQuery) {
                $like = '%' . addcslashes($searchQuery, '%_\\') . '%';
                $query->where(function ($subQuery) use ($like) {
                    $subQuery->where('judul', 'like', $like)
                        ->orWhere('ringkasan', 'like', $like);
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita', compact('setting', 'posts', 'searchQuery'));
    }

    public function beritaDetail(Post $post): View
    {
        abort_unless($post->tampil, 404);

        $setting = Setting::current();
        $relatedPosts = Post::query()
            ->published()
            ->whereKeyNot($post->getKey())
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.berita-detail', compact('setting', 'post', 'relatedPosts'));
    }

    public function lokasi(): View
    {
        $setting = Setting::current();
        $mapUrl = $setting?->safeMapUrl();

        return view('public.lokasi', compact('setting', 'mapUrl'));
    }

    public function kontak(): View
    {
        $setting = Setting::current();
        $waUrl = $setting?->whatsappUrl('Halo Pemerintah Desa, saya ingin menanyakan informasi layanan desa.');
        $mapUrl = $setting?->safeMapUrl();

        return view('public.kontak', compact('setting', 'waUrl', 'mapUrl'));
    }

    public function sendWhatsAppMessage(ContactWhatsAppRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $setting = Setting::current();

        $text = "Halo {$setting?->nama_desa},\n"
            . "Nama: {$validated['nama']}\n"
            . "Keperluan: {$validated['keperluan']}\n"
            . "Pesan: {$validated['pesan']}";

        $waReadyUrl = $setting?->whatsappUrl($text);

        if ($waReadyUrl === null) {
            return back()
                ->withInput()
                ->with('contact_error', 'Nomor WhatsApp resmi desa belum tersedia. Silakan hubungi melalui email.');
        }

        return back()
            ->with('wa_ready_url', $waReadyUrl)
            ->with('contact_success', 'Pesan Anda telah disiapkan. Klik tombol di bawah untuk mengirim langsung via WhatsApp.');
    }
}
