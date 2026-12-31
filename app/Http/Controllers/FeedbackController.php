<?php

namespace App\Http\Controllers;

use App\Models\FeedbackMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Anti-spam honeypot: jika terisi, anggap sukses tanpa menyimpan
        if (filled($request->input('website'))) {
            return redirect(url()->previous() . '#kritik-saran')
                ->with('feedback_success', 'Terima kasih! Kritik dan saran Anda telah kami terima.');
        }

        $validated = $request->validateWithBag(
            'feedback',
            [
                'nama' => ['required', 'string', 'max:80'],
                'email' => ['nullable', 'email', 'max:120'],
                'telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
                'pesan' => ['required', 'string', 'min:10', 'max:1000'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nama.max' => 'Nama maksimal 80 karakter.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 120 karakter.',
                'telepon.max' => 'Nomor telepon maksimal 20 karakter.',
                'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, +, atau -.',
                'pesan.required' => 'Pesan kritik atau saran wajib diisi.',
                'pesan.min' => 'Pesan minimal 10 karakter.',
                'pesan.max' => 'Pesan maksimal 1000 karakter.',
            ]
        );

        FeedbackMessage::query()->create([
            'nama' => strip_tags(trim($validated['nama'])),
            'email' => filled($validated['email'] ?? null) ? trim($validated['email']) : null,
            'telepon' => filled($validated['telepon'] ?? null) ? trim($validated['telepon']) : null,
            'pesan' => strip_tags(trim($validated['pesan'])),
            'sudah_dibaca' => false,
        ]);

        return redirect(url()->previous() . '#kritik-saran')
            ->with('feedback_success', 'Terima kasih! Kritik dan saran Anda telah terkirim.');
    }
}
