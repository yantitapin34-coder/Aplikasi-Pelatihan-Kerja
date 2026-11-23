@php
    // Semua tombol PDF meneruskan penyaring yang sedang aktif di halaman laporan.
    $query = array_merge(request()->query(), ['jenis' => $jenis]);
    if ($pratinjau ?? false) {
        $query['pratinjau'] = 1;
    }
    $target = ($pratinjau ?? false) ? ' target="_blank"' : '';
    $gaya = ($gaya ?? false)
        ? 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm btn-action'
        : 'text-xs text-red-600 border border-red-200 rounded-md px-2 py-1 hover:bg-red-600 hover:text-white btn-action no-print';
@endphp

<a href="{{ route('admin.laporan.pdf', $query) }}"{{ $target }} class="{{ $gaya }}">
    <i class="fas {{ $ikon ?? 'fa-file-pdf' }}"></i> {{ $label ?? 'PDF' }}
</a>
