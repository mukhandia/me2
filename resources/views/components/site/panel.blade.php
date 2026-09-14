@props(['interactive' => false, 'class' => ''])

<div {{ $attributes->merge([
    'class' => 'flex h-full flex-col rounded-2xl border border-border bg-card p-8 shadow-soft '.
        ($interactive ? 'transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift ' : '').
        $class,
]) }}>
    {{ $slot }}
</div>
