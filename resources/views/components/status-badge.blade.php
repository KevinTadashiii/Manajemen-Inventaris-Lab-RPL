@props(['status'])

@php
$classes = match ($status) {
    'Pending' => 'bg-amber-100 text-amber-800',
    'Disetujui' => 'bg-sky-100 text-sky-800',
    'Dikembalikan' => 'bg-emerald-100 text-emerald-800',
    'Ditolak' => 'bg-rose-100 text-rose-800',
    default => 'bg-slate-100 text-slate-800',
};
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium '.$classes]) }}>
    {{ $status }}
</span>
