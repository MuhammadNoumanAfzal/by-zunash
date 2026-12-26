@extends('user.layouts.app')

@php
    $contactPhone = !empty($storeSettings['contact_phone']) ? $storeSettings['contact_phone'] : '+92 321 4700545';
    $waNumber = preg_replace('/[^0-9]/', '', $contactPhone) ?: '923214700545';
    $contactEmail = !empty($storeSettings['contact_email']) ? $storeSettings['contact_email'] : 'concierge@byzunash.com';
    $workshopCity = !empty($storeSettings['warehouse_city']) ? $storeSettings['warehouse_city'] : 'Lahore, Pakistan';
    $timing = !empty($storeSettings['store_timing']) ? $storeSettings['store_timing'] : 'Mon – Sat: 10:00 AM – 8:00 PM PKT';
@endphp

@section('title', 'Contact & Client Concierge | By Zunash Pakistan')
@section('meta_description', 'Contact the By Zunash client concierge for bespoke belt sizing, custom engraving, corporate gifting, or WhatsApp support across Pakistan.')
@section('canonical', route('contact'))

@section('content')
<div class="min-h-screen text-stone-900" style="background-color: #F7F5F0;">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 pb-20">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-4">
            <ol class="flex items-center gap-2 text-sm text-stone-500">
                <li><a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Home</a></li>
                <li class="text-stone-300">/</li>
                <li class="text-stone-900 font-medium" aria-current="page">Contact</li>
            </ol>
        </nav>

        <!-- Clean Editorial Header -->
        <div class="max-w-2xl pb-10 border-b border-[#E6DFD3]">
            <p class="text-xs uppercase tracking-[0.2em] font-semibold mb-2" style="color: #9A6B2F;">
                By Zunash · Pakistan
            </p>
            <h1 class="font-serif text-3xl sm:text-5xl font-normal text-[#1C1410] tracking-tight leading-tight">
                Get in Touch
            </h1>
            <p class="mt-3 text-stone-600 leading-relaxed">
                Need help with belt sizing, custom name engraving, corporate gifting, or your nationwide COD order? Reach our concierge team directly.
            </p>
        </div>

        <!-- Main 2-Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 pt-10 items-start">

            <!-- Left Column: Direct Channels & Atelier Info (5 cols) -->
            <div class="lg:col-span-5 space-y-6">

                <div class="bg-white rounded-2xl border border-[#EAE2D6] p-6 sm:p-7 space-y-6">
                    <div>
                        <h2 class="font-serif text-xl font-medium text-[#1C1410]">
                            Direct Concierge
                        </h2>
                        <p class="text-sm text-stone-500 mt-1">
                            Fastest response on WhatsApp during atelier hours.
                        </p>
                    </div>

                    <div class="divide-y divide-stone-100">
                        <!-- WhatsApp -->
                        <a
                            href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Assalam-o-Alaikum By Zunash, I have an inquiry.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="py-4 first:pt-0 flex items-start gap-4 group"
                        >
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i data-lucide="message-circle" class="w-5 h-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-stone-900 group-hover:text-[#9A6B2F] transition-colors">WhatsApp Concierge</span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                </div>
                                <p class="text-sm text-stone-500 mt-0.5">{{ $contactPhone }}</p>
                            </div>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 text-stone-400 group-hover:text-stone-900 mt-1"></i>
                        </a>

                        <!-- Email -->
                        <a href="mailto:{{ $contactEmail }}" class="py-4 flex items-start gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-[#FAF4EC] text-[#9A6B2F] flex items-center justify-center flex-shrink-0 group-hover:bg-[#1C1410] group-hover:text-white transition-colors">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="font-semibold text-stone-900 group-hover:text-[#9A6B2F] transition-colors block">Email</span>
                                <p class="text-sm text-stone-500 mt-0.5 truncate">{{ $contactEmail }}</p>
                            </div>
                            <i data-lucide="arrow-up-right" class="w-4 h-4 text-stone-400 group-hover:text-stone-900 mt-1"></i>
                        </a>

                        <!-- Atelier Location -->
                        <div class="py-4 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-700 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <span class="font-semibold text-stone-900 block">By Zunash Atelier</span>
                                <p class="text-sm text-stone-500 mt-0.5">{{ $workshopCity }}</p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="pt-4 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-700 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <span class="font-semibold text-stone-900 block">Concierge Hours</span>
                                <p class="text-sm text-stone-500 mt-0.5">{{ $timing }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Clean Reassurance Strip -->
                <div class="bg-white rounded-2xl border border-[#EAE2D6] p-5 flex flex-wrap items-center justify-between gap-3 text-xs text-stone-600">
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="truck" class="w-4 h-4 text-[#9A6B2F]"></i> Nationwide COD</span>
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="eye" class="w-4 h-4 text-[#9A6B2F]"></i> Open Parcel Check</span>
                    <span class="inline-flex items-center gap-1.5"><i data-lucide="rotate-ccw" class="w-4 h-4 text-[#9A6B2F]"></i> 7-Day Exchange</span>
                </div>

            </div>

            <!-- Right Column: Clean Contact Form (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-[#EAE2D6] p-6 sm:p-8 lg:p-10" x-data="{ topic: '{{ old('subject', 'Order & Delivery') }}' }">

                <div class="mb-6">
                    <h2 class="font-serif text-2xl font-medium text-[#1C1410]">
                        Send a Message
                    </h2>
                    <p class="text-sm text-stone-500 mt-1">
                        Fill out the form below and our team will get back to you shortly.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Topic Pills -->
                    <div>
                        <label class="block text-sm font-medium text-stone-800 mb-2">Topic</label>
                        <input type="hidden" name="subject" :value="topic">
                        @php
                            $topics = ['Order & Delivery', 'Belt Sizing & Care', 'Corporate Gifting', 'General Inquiry'];
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($topics as $t)
                                <button
                                    type="button"
                                    @click="topic = '{{ $t }}'"
                                    class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all cursor-pointer border"
                                    :style="topic === '{{ $t }}' ? 'background: #1C1410; color: #FFFFFF; border-color: #1C1410;' : 'background: #FAF8F5; color: #44403C; border-color: #E6DFD3;'"
                                >
                                    {{ $t }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Name & Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="block text-sm font-medium text-stone-800 mb-1.5">
                                Full Name <span class="text-[#9A6B2F]">*</span>
                            </label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="e.g. Bilal Ahmed"
                                class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#1C1410] focus:outline-none transition-colors"
                            >
                        </div>
                        <div>
                            <label for="contact-email" class="block text-sm font-medium text-stone-800 mb-1.5">
                                Email Address <span class="text-[#9A6B2F]">*</span>
                            </label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="name@example.com"
                                class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#1C1410] focus:outline-none transition-colors"
                            >
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="contact-phone" class="block text-sm font-medium text-stone-800 mb-1.5">
                            Phone / WhatsApp (Optional)
                        </label>
                        <input
                            id="contact-phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="0300 1234567"
                            class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#1C1410] focus:outline-none transition-colors"
                        >
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="contact-message" class="block text-sm font-medium text-stone-800 mb-1.5">
                            Your Message <span class="text-[#9A6B2F]">*</span>
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            placeholder="How can we assist you today?"
                            class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-[#E2DAD0] text-stone-900 placeholder-stone-400 focus:bg-white focus:border-[#1C1410] focus:outline-none transition-colors resize-none"
                        >{{ old('message') }}</textarea>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-xs uppercase tracking-[0.16em] font-semibold text-white inline-flex items-center justify-center gap-2 transition-all hover:brightness-115 active:scale-[0.99] cursor-pointer"
                            style="background: #1C1410;"
                        >
                            <span>Send Message</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 text-[#E5C287]"></i>
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
@endsection
