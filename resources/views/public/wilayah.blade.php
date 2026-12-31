@extends('layouts.public')

@section('title', 'Wilayah Desa - ' . ($setting->nama_desa ?? 'Website Desa'))

@section('content')
    <x-page-header
        badge="Administrasi Wilayah"
        title="Wilayah Desa"
        :subtitle="'Pembagian wilayah administratif dan rekapitulasi kependudukan ' . ($setting->nama_desa ?? 'Desa Sukamaju') . '.'"
    />

    @php
        $namaDesa = $setting->nama_desa ?? 'Sukamaju';
        $namaDesaUpper = mb_strtoupper($namaDesa, 'UTF-8');
        $judulWilayah = str_starts_with($namaDesaUpper, 'DESA ')
            ? 'WILAYAH ' . $namaDesaUpper
            : 'WILAYAH DESA ' . $namaDesaUpper;
        $namaDesaKalimat = str_starts_with(mb_strtolower($namaDesa, 'UTF-8'), 'desa ')
            ? $namaDesa
            : 'Desa ' . $namaDesa;
    @endphp

    <section class="wilayah-enter relative z-10 mx-auto max-w-6xl px-4 pb-14 sm:px-6 lg:px-8" style="margin-top: -44px; padding-top: 0;">
        {{-- Kartu Tabel Wilayah --}}
        <div class="overflow-hidden rounded-[20px] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-extrabold tracking-tight text-desa-green-dark sm:text-2xl">
                    {{ $judulWilayah }}
                </h2>
                <div class="mt-3 h-1 w-12 rounded-full bg-desa-amber" aria-hidden="true"></div>
            </div>

            @if($wilayahs->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                    <p class="text-base font-bold text-desa-green-dark">Data wilayah belum diisi</p>
                    <p class="mt-1 text-sm text-slate-500">Data pembagian dusun, RW, atau wilayah akan tampil di sini setelah ditambahkan oleh pengelola desa.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full min-w-[720px] border-collapse text-sm">
                        <thead>
                            <tr class="bg-desa-green-dark text-white">
                                <th rowspan="2" class="border-b border-r border-white/15 px-3 py-3.5 text-center font-bold w-14">No</th>
                                <th rowspan="2" class="border-b border-r border-white/15 px-4 py-3.5 text-left font-bold">Nama Wilayah</th>
                                <th colspan="3" class="border-b border-r border-white/15 px-4 py-2.5 text-center font-bold">Jumlah Penduduk</th>
                                <th rowspan="2" class="border-b border-r border-white/15 px-4 py-3.5 text-center font-bold w-28">Jumlah KK</th>
                                <th rowspan="2" class="border-b border-white/15 px-4 py-3.5 text-center font-bold w-32">Jumlah KK Miskin</th>
                            </tr>
                            <tr class="bg-desa-green text-white text-xs uppercase tracking-wide">
                                <th class="border-b border-r border-white/15 px-3 py-2.5 text-center font-bold w-28">Laki-laki</th>
                                <th class="border-b border-r border-white/15 px-3 py-2.5 text-center font-bold w-28">Perempuan</th>
                                <th class="border-b border-r border-white/15 px-3 py-2.5 text-center font-bold w-28">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($wilayahs as $index => $item)
                                <tr class="{{ $index % 2 === 1 ? 'bg-slate-50/80' : 'bg-white' }} hover:bg-desa-green-light/40 transition">
                                    <td class="border-r border-slate-200/80 px-3 py-3.5 text-center font-medium text-slate-600 tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="border-r border-slate-200/80 px-4 py-3.5 text-left font-bold text-slate-800">
                                        {{ $item->nama }}
                                    </td>
                                    <td class="border-r border-slate-200/80 px-3 py-3.5 text-center text-slate-700 tabular-nums">
                                        {{ number_format((int) $item->laki_laki, 0, ',', '.') }}
                                    </td>
                                    <td class="border-r border-slate-200/80 px-3 py-3.5 text-center text-slate-700 tabular-nums">
                                        {{ number_format((int) $item->perempuan, 0, ',', '.') }}
                                    </td>
                                    <td class="border-r border-slate-200/80 px-3 py-3.5 text-center font-bold text-desa-green-dark tabular-nums">
                                        {{ number_format((int) $item->total, 0, ',', '.') }}
                                    </td>
                                    <td class="border-r border-slate-200/80 px-3 py-3.5 text-center text-slate-700 tabular-nums">
                                        {{ number_format((int) $item->jumlah_kk, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-3.5 text-center text-slate-700 tabular-nums">
                                        {{ number_format((int) $item->jumlah_kk_miskin, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-desa-green/30 bg-desa-green-light font-extrabold text-desa-green-dark">
                                <td colspan="2" class="border-r border-desa-green/15 px-4 py-3.5 text-left uppercase tracking-wide">
                                    Total
                                </td>
                                <td class="border-r border-desa-green/15 px-3 py-3.5 text-center tabular-nums">
                                    {{ number_format($totals['laki_laki'], 0, ',', '.') }}
                                </td>
                                <td class="border-r border-desa-green/15 px-3 py-3.5 text-center tabular-nums">
                                    {{ number_format($totals['perempuan'], 0, ',', '.') }}
                                </td>
                                <td class="border-r border-desa-green/15 px-3 py-3.5 text-center tabular-nums">
                                    {{ number_format($totals['total'], 0, ',', '.') }}
                                </td>
                                <td class="border-r border-desa-green/15 px-3 py-3.5 text-center tabular-nums">
                                    {{ number_format($totals['jumlah_kk'], 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3.5 text-center tabular-nums">
                                    {{ number_format($totals['jumlah_kk_miskin'], 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        {{-- Kartu Penjelasan Wilayah --}}
        @if($wilayahs->isNotEmpty())
            <div class="mt-6 rounded-[20px] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm leading-relaxed text-slate-700 sm:text-base">
                    {{ $namaDesaKalimat }} secara administrasi terbagi menjadi
                    <strong class="font-extrabold text-desa-green-dark">{{ $wilayahs->count() }}</strong>
                    wilayah yakni:
                </p>

                <ol class="mt-4 list-decimal space-y-3 pl-5 text-sm text-slate-700 sm:text-base">
                    @foreach($wilayahs as $item)
                        <li>
                            <span class="font-bold text-desa-green-dark">{{ $item->nama }}</span>
                            @if(filled($item->keterangan))
                                <p class="mt-0.5 text-sm leading-relaxed text-slate-600">
                                    {{ $item->keterangan }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </section>
@endsection
