@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'mx-auto w-full max-w-[84rem] px-6 sm:px-8 lg:px-12 '.$class]) }}>
    {{ $slot }}
</div>
