@props([
    'variant' => 'full',
    'height' => 'h-10 sm:h-11'
])

<a href="{{ route('home') }}" class="group inline-flex items-center transition-all duration-300 hover:opacity-95 focus:outline-none" aria-label="By Zunash Luxury Leather Home">
    @if($variant === 'white')
        <img 
            src="{{ asset('images/logo-transparent.png') }}" 
            alt="By Zunash Luxury Leather" 
            class="{{ $height }} w-auto max-w-[180px] sm:max-w-[210px] object-contain drop-shadow-[0_2px_10px_rgba(0,0,0,0.5)] group-hover:scale-[1.03] transition-transform duration-300"
            loading="eager"
        >
    @else
        <img 
            src="{{ asset('images/logo-dark-bg.png') }}" 
            alt="By Zunash Luxury Leather" 
            class="{{ $height }} w-auto max-w-[180px] sm:max-w-[210px] object-contain block dark:hidden group-hover:scale-[1.03] transition-transform duration-300"
            loading="eager"
        >
        <img 
            src="{{ asset('images/logo-transparent.png') }}" 
            alt="By Zunash Luxury Leather" 
            class="{{ $height }} w-auto max-w-[180px] sm:max-w-[210px] object-contain hidden dark:block drop-shadow-[0_2px_10px_rgba(0,0,0,0.6)] group-hover:scale-[1.03] transition-transform duration-300"
            loading="eager"
        >
    @endif
</a>
