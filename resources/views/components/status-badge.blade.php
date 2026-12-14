@props(['status'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset '.$status->badgeClasses()]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $status->dotClass() }}"></span>
    <span>{{ $status->label() }}</span>
</span>
