@props(['value', 'size' => 'sm'])

@php
    $sizeClasses = $size === 'lg'
        ? 'px-3 py-1.5 text-sm'
        : 'px-2.5 py-1 text-xs';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-lg bg-slate-100 text-slate-800 font-mono font-semibold ring-1 ring-inset ring-slate-200/90 select-all break-all {$sizeClasses}"]) }}
      title="Tautan/target telah dinonaktifkan demi keamanan dan tidak dapat diklik">
    <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
    <span>{{ $value }}</span>
</span>
