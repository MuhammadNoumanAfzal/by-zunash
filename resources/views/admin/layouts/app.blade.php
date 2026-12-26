<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-[#F7F4ED] dark:bg-[#1E2738]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'By Zunash Atelier Control Center | Luxury Leather Goods')</title>

    <!-- Official Brand Favicons -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Theme Initialization: Set theme classes on html before first render to prevent white flash -->
    <script>
        (function() {
            try {
                let storedTheme = localStorage.getItem('zunash_admin_theme');
                if (!storedTheme) {
                    storedTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'slate' : 'creme';
                } else if (storedTheme === 'dark') {
                    storedTheme = 'slate';
                } else if (storedTheme === 'light') {
                    storedTheme = 'creme';
                }
                
                document.documentElement.classList.remove('dark', 'theme-creme', 'theme-slate', 'theme-blackish');
                if (storedTheme === 'blackish') {
                    document.documentElement.classList.add('dark', 'theme-blackish');
                } else if (storedTheme === 'slate') {
                    document.documentElement.classList.add('dark', 'theme-slate');
                } else {
                    document.documentElement.classList.add('theme-creme');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Google Fonts: Plus Jakarta Sans & Inter for clean, ultra-readable modern e-commerce dashboard -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Play CDN for Admin UI) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        espresso: {
                            50: '#F8FAFC',
                            100: '#F1F5F9',
                            200: '#E2E8F0',
                            300: '#CBD5E1',
                            400: '#64748B',
                            700: '#1E293B',
                            800: '#0F5C48',
                            900: '#108A68', // KB Daftar Primary Emerald Button
                            950: '#111827', // Crisp Dark Charcoal Heading
                            DEFAULT: '#108A68',
                        },
                        tan: {
                            50: '#ECFDF5',
                            100: '#D1FAE5',
                            200: '#A7F3D0',
                            300: '#6EE7B7',
                            400: '#34D399',
                            500: '#108A68', // KB Daftar Emerald
                            600: '#0D7356', // Deep Emerald Hover
                            700: '#0E4B3B', // Forest Emerald Sidebar
                            800: '#0A3B2E',
                            DEFAULT: '#108A68',
                        },
                        gold: {
                            50: '#ECFDF5',
                            100: '#D1FAE5',
                            200: '#A7F3D0',
                            300: '#6EE7B7',
                            400: '#10B981', // Crisp Emerald Accent
                            500: '#108A68',
                            600: '#0D7356',
                            700: '#0E4B3B',
                            DEFAULT: '#108A68',
                        },
                        ivory: {
                            50: '#FFFFFF',
                            DEFAULT: '#F8FAFC',
                            100: '#F8FAFC',
                            200: '#F1F5F9',
                            300: '#E5E7EB',
                            400: '#D1D5DB',
                        }
                    },
                    fontFamily: {
                        cinzel: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        serif: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        heading: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'zunash': '0 10px 30px -5px rgba(18, 14, 12, 0.08), 0 4px 12px -2px rgba(151, 98, 57, 0.06)',
                        'gold-glow': '0 0 25px -4px rgba(197, 161, 107, 0.35)',
                        'card': '0 2px 8px -1px rgba(18, 14, 12, 0.04), 0 8px 20px -3px rgba(151, 98, 57, 0.05)',
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons & Alpine.js -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body, button, input, select, textarea, table, th, td {
            font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-variant-numeric: tabular-nums;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .font-cinzel, .font-serif {
            font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        /* Consistent 2-Color Admin Theme: Forest Emerald (#0E4B3B / #108A68) + Crisp Slate/White */
        html.theme-creme, html.theme-creme body, html.theme-creme .min-h-screen {
            background-color: #F8FAFC !important;
            color: #0F172A !important;
        }
        html.theme-creme main {
            background-color: #F8FAFC !important;
            color: #0F172A !important;
        }
        html.theme-creme aside {
            background-color: #0E4B3B !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
        }
        html.theme-creme aside nav a,
        html.theme-creme aside nav button {
            background-color: transparent !important;
            color: rgba(255, 255, 255, 0.88) !important;
            box-shadow: none !important;
            border-color: transparent !important;
        }
        html.theme-creme aside nav a:hover,
        html.theme-creme aside nav button:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
        }
        html.theme-creme aside a,
        html.theme-creme aside button,
        html.theme-creme aside span,
        html.theme-creme aside p,
        html.theme-creme aside div {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        html.theme-creme aside [class*="border-"] {
            border-color: rgba(255, 255, 255, 0.12) !important;
        }
        html.theme-creme header {
            background-color: #FFFFFF !important;
            border-bottom: 1px solid #E2E8F0 !important;
        }
        html.theme-creme main label {
            color: #1E293B !important;
        }
        html.theme-creme main input[type="text"],
        html.theme-creme main input[type="number"],
        html.theme-creme main input[type="email"],
        html.theme-creme main input[type="password"],
        html.theme-creme main select,
        html.theme-creme main textarea {
            background-color: #FFFFFF !important;
            border-color: #CBD5E1 !important;
            color: #0F172A !important;
        }
        html.theme-creme main input:focus,
        html.theme-creme main select:focus,
        html.theme-creme main textarea:focus {
            border-color: #108A68 !important;
            box-shadow: 0 0 0 3px rgba(16, 138, 104, 0.14) !important;
        }
        html.theme-creme main [class*="text-[#8F8379]"],
        html.theme-creme main [class*="text-[#6E6259]"],
        html.theme-creme main [class*="text-[#A89C91]"] {
            color: #64748B !important;
        }
        html.theme-creme main [class*="border-[#ECE6DE]"],
        html.theme-creme main [class*="border-[#E0D7CB]"],
        html.theme-creme main [class*="border-[#F0EAE1]"],
        html.theme-creme main [class*="border-[#E6DDD0]"] {
            border-color: #E2E8F0 !important;
        }
        html.theme-creme main [class*="bg-[#FAF8F5]"] {
            background-color: #F8FAFC !important;
        }

        /* Completely hide scrollbars across all browsers while keeping smooth scrollable functionality */
        html, body, aside, nav, div, * {
            -ms-overflow-style: none !important; /* IE and Edge */
            scrollbar-width: none !important; /* Firefox */
        }
        *::-webkit-scrollbar {
            display: none !important;
            width: 0px !important;
            height: 0px !important;
        }

        /* Universal Dead-Center Dialog Styling for All Admin Modals: Compact Luxury Card Shape */
        dialog {
            position: fixed !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            margin: 0 !important;
            width: min(480px, calc(100vw - 2rem)) !important;
            max-width: 480px !important;
            max-height: 88vh !important;
            box-sizing: border-box !important;
            overflow-y: auto !important;
            border-radius: 1.5rem !important;
            border: 1px solid #E5DDD0 !important;
            background: #FCFAF5 !important;
            color: #241C16 !important;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(197, 161, 107, 0.25) !important;
            outline: none !important;
            z-index: 9999 !important;
        }

        html.dark dialog {
            background: #28364E !important;
            color: #F1F5F9 !important;
            border-color: #3F506D !important;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(197, 161, 107, 0.3) !important;
        }

        /* Wider card only for Staff Modal with 12 module checkboxes */
        dialog#addStaffModal,
        dialog#editStaffModal,
        dialog.modal-wide,
        dialog.max-w-2xl {
            width: min(580px, calc(100vw - 2rem)) !important;
            max-width: 580px !important;
        }

        dialog:not([open]) {
            display: none !important;
        }

        dialog[open] {
            display: block !important;
            animation: modalCenterScale 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes modalCenterScale {
            0% {
                opacity: 0;
                transform: translate(-50%, -46%) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        dialog::backdrop {
            background: rgba(20, 28, 42, 0.7) !important;
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            z-index: 9998 !important;
            animation: backdropFade 0.2s ease-out forwards;
        }

        @keyframes backdropFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ===== By Zunash Luxury Quill Editor Styling ===== */
        .quill-wrapper {
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .quill-wrapper:focus-within {
            border-color: #A87548 !important;
            box-shadow: 0 0 0 1px rgba(168, 117, 72, 0.25) !important;
        }
        .ql-toolbar.ql-snow {
            border: none !important;
            border-bottom: 1px solid #ECE6DE !important;
            background-color: #F7F3EE;
            padding: 8px 12px !important;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            align-items: center;
        }
        .dark .ql-toolbar.ql-snow {
            border-bottom: 1px solid #3F506D !important;
            background-color: #212C3F;
        }
        .ql-container.ql-snow {
            border: none !important;
            font-family: inherit !important;
            font-size: 0.8125rem !important; /* 13px */
            border-bottom-left-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        .ql-editor {
            color: #1A120B;
            min-height: 95px;
            padding: 12px 14px !important;
            line-height: 1.6;
        }
        .dark .ql-editor {
            color: #F1F5F9;
        }
        .ql-editor.ql-blank::before {
            color: #A89C91 !important;
            font-style: italic;
            left: 14px !important;
            right: 14px !important;
        }
        .dark .ql-editor.ql-blank::before {
            color: #8C9EB5 !important;
        }
        /* Toolbar icons color in dark mode */
        .dark .ql-snow .ql-stroke {
            stroke: #CBD5E1 !important;
        }
        .dark .ql-snow .ql-fill {
            fill: #CBD5E1 !important;
        }
        .dark .ql-snow .ql-picker {
            color: #CBD5E1 !important;
        }
        .dark .ql-snow .ql-picker-options {
            background-color: #28364E !important;
            border-color: #3F506D !important;
        }
        /* Active / Hover icons in Tan & Gold */
        .ql-snow.ql-toolbar button:hover,
        .ql-snow .ql-toolbar button:hover,
        .ql-snow.ql-toolbar button:focus,
        .ql-snow .ql-toolbar button:focus,
        .ql-snow.ql-toolbar button.ql-active,
        .ql-snow .ql-toolbar button.ql-active {
            color: #A87548 !important;
        }
        .ql-snow.ql-toolbar button:hover .ql-stroke,
        .ql-snow .ql-toolbar button:hover .ql-stroke,
        .ql-snow.ql-toolbar button.ql-active .ql-stroke,
        .ql-snow .ql-toolbar button.ql-active .ql-stroke {
            stroke: #A87548 !important;
        }
        .dark .ql-snow.ql-toolbar button:hover .ql-stroke,
        .dark .ql-snow .ql-toolbar button:hover .ql-stroke,
        .dark .ql-snow.ql-toolbar button.ql-active .ql-stroke,
        .dark .ql-snow .ql-toolbar button.ql-active .ql-stroke {
            stroke: #C5A16B !important;
        }
        .ql-snow.ql-toolbar button:hover .ql-fill,
        .ql-snow .ql-toolbar button:hover .ql-fill,
        .ql-snow.ql-toolbar button.ql-active .ql-fill,
        .ql-snow .ql-toolbar button.ql-active .ql-fill {
            fill: #A87548 !important;
        }
        .dark .ql-snow.ql-toolbar button:hover .ql-fill,
        .dark .ql-snow .ql-toolbar button:hover .ql-fill,
        .dark .ql-snow.ql-toolbar button.ql-active .ql-fill,
        .dark .ql-snow .ql-toolbar button.ql-active .ql-fill {
            fill: #C5A16B !important;
        }
        .ql-snow .ql-picker-label {
            padding-left: 6px !important;
            padding-right: 18px !important;
        }

        /* ========================================================
           BY ZUNASH ATELIER LUXURY CREME LIGHT THEME
           Warm artisan creme canvas (#F7F4ED), soft pearl-creme cards (#FCFAF5),
           warm saddle-stitch borders (#E5DDD0), and rich deep espresso text.
           ZERO stark cold blinding white.
           ======================================================== */
        html:not(.dark),
        html:not(.dark) body,
        html:not(.dark) main {
            background-color: #F7F4ED !important;
            color: #241C16;
        }

        /* Light Theme: Replace Pure Stark White with Soft Luxury Pearl Creme */
        html:not(.dark) .bg-white,
        html:not(.dark) aside,
        html:not(.dark) header {
            background-color: #FCFAF5 !important;
        }

        /* Light Theme: Warm Creme Wells, Filter Bars & Stat Boxes */
        html:not(.dark) .bg-\[\#FAF8F5\],
        html:not(.dark) .bg-\[\#FAF9F6\],
        html:not(.dark) .bg-\[\#FAF4ED\],
        html:not(.dark) .bg-slate-50,
        html:not(.dark) .bg-gray-50,
        html:not(.dark) .bg-slate-100 {
            background-color: #F2EDE4 !important;
        }

        /* Light Theme: Warm Artisanal Thread Borders */
        html:not(.dark) .border-\[\#ECE6DE\],
        html:not(.dark) .border-\[\#EBE3D8\],
        html:not(.dark) .border-\[\#F0EAE1\],
        html:not(.dark) .border-\[\#E0D7CB\],
        html:not(.dark) .border-gray-200,
        html:not(.dark) .border-gray-300,
        html:not(.dark) .border-slate-200 {
            border-color: #E5DDD0 !important;
        }

        /* Light Theme Inputs */
        html:not(.dark) input[type="text"],
        html:not(.dark) input[type="search"],
        html:not(.dark) input[type="email"],
        html:not(.dark) input[type="password"],
        html:not(.dark) input[type="number"],
        html:not(.dark) input[type="date"],
        html:not(.dark) input[type="url"],
        html:not(.dark) input[type="tel"],
        html:not(.dark) select,
        html:not(.dark) textarea {
            background-color: #F9F6F0 !important;
            border-color: #D8CEBE !important;
            color: #241C16 !important;
        }

        html:not(.dark) input:focus,
        html:not(.dark) select:focus,
        html:not(.dark) textarea:focus {
            background-color: #FFFFFF !important;
            border-color: #B07D4E !important;
            box-shadow: 0 0 0 2px rgba(176, 125, 78, 0.2) !important;
        }

        html:not(.dark) table thead th {
            background-color: #F2EDE4 !important;
            color: #4A3A2F !important;
            border-bottom: 1px solid #E5DDD0 !important;
        }

        html:not(.dark) table tbody tr {
            border-bottom: 1px solid #EFE9DD !important;
        }

        html:not(.dark) table tbody tr:hover {
            background-color: #F5EFE5 !important;
        }

        /* ========================================================
           BY ZUNASH ATELIER SOFT EXECUTIVE SLATE-NAVY DARK THEME
           Eye-friendly Midnight Canvas (#1E2738), Soft Indigo-Slate Cards (#28364E),
           Muted Borders (#3F506D), Soft Non-Glare Off-White Typography (#F1F5F9),
           and Refined Gold Highlights. Eliminates eye strain & gives ultra-premium look.
           ======================================================== */
        html.dark {
            color-scheme: dark;
        }

        /* 1. Base Canvas & Main Backgrounds (Lighter, Softer than #0F172A) */
        html.dark,
        html.dark body,
        html.dark main,
        html.dark .dark\:bg-\[\#0D0A09\],
        html.dark .dark\:bg-\[\#0F172A\],
        html.dark .dark\:bg-espresso-950,
        html.dark .dark\:bg-espresso-900 {
            background-color: #1E2738 !important;
        }

        /* 2. Primary Elevated Cards, Panels, Modals, Nav Header & Sidebar */
        html.dark aside,
        html.dark header,
        html.dark .dark\:bg-\[\#161210\],
        html.dark .dark\:bg-\[\#1A1513\],
        html.dark .dark\:bg-\[\#1A1412\],
        html.dark .dark\:bg-\[\#1A1310\],
        html.dark .dark\:bg-\[\#1A120E\],
        html.dark .dark\:bg-\[\#140F0D\],
        html.dark .dark\:bg-\[\#150F0D\],
        html.dark .dark\:bg-\[\#16100E\],
        html.dark .dark\:bg-\[\#1C1613\],
        html.dark .dark\:bg-\[\#120E0C\],
        html.dark .dark\:bg-\[\#201D1A\],
        html.dark .dark\:bg-\[\#26221E\],
        html.dark .dark\:bg-slate-800,
        html.dark .bg-white.dark\:bg-slate-800,
        html.dark .bg-white.dark\:bg-\[\#161210\],
        html.dark .bg-white.dark\:bg-\[\#1A1513\],
        html.dark .bg-white.dark\:bg-\[\#1C1613\],
        html.dark .bg-white.dark\:bg-\[\#26221E\] {
            background-color: #28364E !important;
        }

        /* 3. Secondary Surfaces, Stat Wells, Filters, Search Bars & Sub-Cards */
        html.dark .dark\:bg-\[\#1D1714\],
        html.dark .dark\:bg-\[\#1D1412\],
        html.dark .dark\:bg-\[\#1E1612\],
        html.dark .dark\:bg-\[\#1E1714\],
        html.dark .dark\:bg-\[\#1E1715\],
        html.dark .dark\:bg-\[\#1E1815\],
        html.dark .dark\:bg-\[\#1E1816\],
        html.dark .dark\:bg-\[\#1F1916\],
        html.dark .dark\:bg-\[\#201814\],
        html.dark .dark\:bg-\[\#201815\],
        html.dark .dark\:bg-\[\#201A18\],
        html.dark .dark\:bg-\[\#221812\],
        html.dark .dark\:bg-\[\#221A16\],
        html.dark .dark\:bg-\[\#221B18\],
        html.dark .dark\:bg-\[\#241D1A\],
        html.dark .dark\:bg-\[\#251A14\],
        html.dark .dark\:bg-\[\#251D1A\],
        html.dark .dark\:bg-\[\#281E19\],
        html.dark .dark\:bg-\[\#281F1B\],
        html.dark .dark\:bg-\[\#28201C\],
        html.dark .dark\:bg-\[\#2A1D1A\],
        html.dark .dark\:bg-\[\#2A1E14\],
        html.dark .dark\:bg-\[\#2A1E18\],
        html.dark .dark\:bg-\[\#2A1F1A\],
        html.dark .dark\:bg-\[\#2A201C\],
        html.dark .dark\:bg-\[\#2A221E\],
        html.dark .dark\:bg-\[\#2D201A\],
        html.dark .dark\:bg-\[\#2D221D\],
        html.dark .dark\:bg-\[\#2E2520\],
        html.dark .dark\:bg-\[\#2F2924\],
        html.dark .dark\:bg-\[\#3A2F29\],
        html.dark .dark\:bg-slate-900,
        html.dark .dark\:bg-slate-900\/60,
        html.dark .dark\:bg-slate-900\/80,
        html.dark .dark\:bg-slate-900\/90 {
            background-color: #303E56 !important;
        }

        /* 4. Crisp, Soft Muted Slate Borders */
        html.dark .dark\:border-\[\#1A1513\],
        html.dark .dark\:border-\[\#223E32\],
        html.dark .dark\:border-\[\#241C18\],
        html.dark .dark\:border-\[\#261E1A\],
        html.dark .dark\:border-\[\#28201C\],
        html.dark .dark\:border-\[\#2C211B\],
        html.dark .dark\:border-\[\#2C221D\],
        html.dark .dark\:border-\[\#2C2420\],
        html.dark .dark\:border-\[\#2D231E\],
        html.dark .dark\:border-\[\#2E241F\],
        html.dark .dark\:border-\[\#2E2420\],
        html.dark .dark\:border-\[\#2F231D\],
        html.dark .dark\:border-\[\#332620\],
        html.dark .dark\:border-\[\#342823\],
        html.dark .dark\:border-\[\#38261E\],
        html.dark .dark\:border-\[\#382B24\],
        html.dark .dark\:border-\[\#382D27\],
        html.dark .dark\:border-\[\#3A2824\],
        html.dark .dark\:border-\[\#3A2F29\],
        html.dark .dark\:border-\[\#3D2B24\],
        html.dark .dark\:border-\[\#3E291C\],
        html.dark .dark\:border-\[\#3E2A24\],
        html.dark .dark\:border-\[\#42322C\],
        html.dark .dark\:border-\[\#383029\],
        html.dark .dark\:border-\[\#3D352E\],
        html.dark .dark\:border-\[\#423830\],
        html.dark .dark\:border-slate-700,
        html.dark .dark\:border-slate-700\/80,
        html.dark .dark\:border-slate-700\/60 {
            border-color: #3F506D !important;
        }

        /* 5. Form Controls: Inputs, Selects, Textareas (Comfortable Contrast) */
        html.dark input[type="text"],
        html.dark input[type="search"],
        html.dark input[type="email"],
        html.dark input[type="password"],
        html.dark input[type="number"],
        html.dark input[type="date"],
        html.dark input[type="url"],
        html.dark input[type="tel"],
        html.dark select,
        html.dark textarea {
            background-color: #212C3F !important;
            border-color: #445777 !important;
            color: #F1F5F9 !important;
        }

        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #8C9EB5 !important;
        }

        html.dark input:focus,
        html.dark select:focus,
        html.dark textarea:focus {
            border-color: #C5A16B !important;
            box-shadow: 0 0 0 2px rgba(197, 161, 107, 0.35) !important;
            background-color: #263348 !important;
        }

        /* 6. Soft, Non-Glare Typography in Dark Mode (No Eyestrain) */
        html.dark .text-espresso-950,
        html.dark .text-espresso-900,
        html.dark .dark\:text-white {
            color: #F1F5F9 !important;
        }

        html.dark .text-espresso-800,
        html.dark .text-\[\#6C635B\],
        html.dark .text-\[\#7F746A\] {
            color: #CBD5E1 !important;
        }

        html.dark .text-\[\#8F8379\],
        html.dark .text-\[\#9C8F85\],
        html.dark .text-\[\#A89C91\],
        html.dark .dark\:text-slate-400 {
            color: #9FB0C8 !important;
        }

        /* 7. Table Headers & Rows */
        html.dark table thead th {
            background-color: #28364E !important;
            color: #E2E8F0 !important;
            border-bottom: 1px solid #3F506D !important;
        }
        html.dark table tbody tr {
            border-bottom: 1px solid #32425D !important;
        }
        html.dark table tbody tr:hover {
            background-color: #2E3D56 !important;
        }

        /* ========================================================
           BY ZUNASH ATELIER OBSIDIAN BLACKISH THEME (TRUE DARK)
           Deep true blackish charcoal canvas (#0B0F14), rich dark obsidian cards (#161B22),
           sleek borders (#30363D), vibrant gold luxury accents, and crisp typography (#F0F6FC).
           Zero bluish tint — pure refined black luxury.
           ======================================================== */
        html.theme-blackish {
            color-scheme: dark;
        }

        /* 1. Base Canvas & Main Backgrounds in Blackish */
        html.theme-blackish,
        html.theme-blackish body,
        html.theme-blackish main,
        html.theme-blackish .dark\:bg-\[\#0D0A09\],
        html.theme-blackish .dark\:bg-\[\#0F172A\],
        html.theme-blackish .dark\:bg-espresso-950,
        html.theme-blackish .dark\:bg-espresso-900 {
            background-color: #0B0F14 !important;
        }

        /* 2. Elevated Cards, Panels, Modals, Nav Header & Sidebar in Blackish */
        html.theme-blackish aside,
        html.theme-blackish header,
        html.theme-blackish dialog,
        html.theme-blackish .dark\:bg-\[\#161210\],
        html.theme-blackish .dark\:bg-\[\#1A1513\],
        html.theme-blackish .dark\:bg-\[\#1A1412\],
        html.theme-blackish .dark\:bg-\[\#1A1310\],
        html.theme-blackish .dark\:bg-\[\#1A120E\],
        html.theme-blackish .dark\:bg-\[\#140F0D\],
        html.theme-blackish .dark\:bg-\[\#150F0D\],
        html.theme-blackish .dark\:bg-\[\#16100E\],
        html.theme-blackish .dark\:bg-\[\#1C1613\],
        html.theme-blackish .dark\:bg-\[\#120E0C\],
        html.theme-blackish .dark\:bg-\[\#201D1A\],
        html.theme-blackish .dark\:bg-\[\#26221E\],
        html.theme-blackish .dark\:bg-slate-800,
        html.theme-blackish .bg-white.dark\:bg-slate-800,
        html.theme-blackish .bg-white.dark\:bg-\[\#161210\],
        html.theme-blackish .bg-white.dark\:bg-\[\#1A1513\],
        html.theme-blackish .bg-white.dark\:bg-\[\#1C1613\],
        html.theme-blackish .bg-white.dark\:bg-\[\#26221E\] {
            background-color: #161B22 !important;
        }

        /* 3. Secondary Surfaces, Stat Wells, Filters, Search Bars & Sub-Cards */
        html.theme-blackish .dark\:bg-\[\#1D1714\],
        html.theme-blackish .dark\:bg-\[\#1D1412\],
        html.theme-blackish .dark\:bg-\[\#1E1612\],
        html.theme-blackish .dark\:bg-\[\#1E1714\],
        html.theme-blackish .dark\:bg-\[\#1E1715\],
        html.theme-blackish .dark\:bg-\[\#1E1815\],
        html.theme-blackish .dark\:bg-\[\#1E1816\],
        html.theme-blackish .dark\:bg-\[\#1F1916\],
        html.theme-blackish .dark\:bg-\[\#201814\],
        html.theme-blackish .dark\:bg-\[\#201815\],
        html.theme-blackish .dark\:bg-\[\#201A18\],
        html.theme-blackish .dark\:bg-\[\#221812\],
        html.theme-blackish .dark\:bg-\[\#221A16\],
        html.theme-blackish .dark\:bg-\[\#221B18\],
        html.theme-blackish .dark\:bg-\[\#241D1A\],
        html.theme-blackish .dark\:bg-\[\#251A14\],
        html.theme-blackish .dark\:bg-\[\#251D1A\],
        html.theme-blackish .dark\:bg-\[\#281E19\],
        html.theme-blackish .dark\:bg-\[\#281F1B\],
        html.theme-blackish .dark\:bg-\[\#28201C\],
        html.theme-blackish .dark\:bg-\[\#2A1D1A\],
        html.theme-blackish .dark\:bg-\[\#2A1E14\],
        html.theme-blackish .dark\:bg-\[\#2A1E18\],
        html.theme-blackish .dark\:bg-\[\#2A1F1A\],
        html.theme-blackish .dark\:bg-\[\#2A201C\],
        html.theme-blackish .dark\:bg-\[\#2A221E\],
        html.theme-blackish .dark\:bg-\[\#2D201A\],
        html.theme-blackish .dark\:bg-\[\#2D221D\],
        html.theme-blackish .dark\:bg-\[\#2E2520\],
        html.theme-blackish .dark\:bg-\[\#2F2924\],
        html.theme-blackish .dark\:bg-\[\#3A2F29\],
        html.theme-blackish .dark\:bg-slate-900,
        html.theme-blackish .dark\:bg-slate-900\/60,
        html.theme-blackish .dark\:bg-slate-900\/80,
        html.theme-blackish .dark\:bg-slate-900\/90 {
            background-color: #21262D !important;
        }

        /* 4. Crisp Borders in Blackish Mode */
        html.theme-blackish .dark\:border-\[\#1A1513\],
        html.theme-blackish .dark\:border-\[\#223E32\],
        html.theme-blackish .dark\:border-\[\#241C18\],
        html.theme-blackish .dark\:border-\[\#261E1A\],
        html.theme-blackish .dark\:border-\[\#28201C\],
        html.theme-blackish .dark\:border-\[\#2C211B\],
        html.theme-blackish .dark\:border-\[\#2C221D\],
        html.theme-blackish .dark\:border-\[\#2C2420\],
        html.theme-blackish .dark\:border-\[\#2D231E\],
        html.theme-blackish .dark\:border-\[\#2E241F\],
        html.theme-blackish .dark\:border-\[\#2E2420\],
        html.theme-blackish .dark\:border-\[\#2F231D\],
        html.theme-blackish .dark\:border-\[\#332620\],
        html.theme-blackish .dark\:border-\[\#342823\],
        html.theme-blackish .dark\:border-\[\#38261E\],
        html.theme-blackish .dark\:border-\[\#382B24\],
        html.theme-blackish .dark\:border-\[\#382D27\],
        html.theme-blackish .dark\:border-\[\#3A2824\],
        html.theme-blackish .dark\:border-\[\#3A2F29\],
        html.theme-blackish .dark\:border-\[\#3D2B24\],
        html.theme-blackish .dark\:border-\[\#3E291C\],
        html.theme-blackish .dark\:border-\[\#3E2A24\],
        html.theme-blackish .dark\:border-\[\#42322C\],
        html.theme-blackish .dark\:border-\[\#383029\],
        html.theme-blackish .dark\:border-\[\#3D352E\],
        html.theme-blackish .dark\:border-\[\#423830\],
        html.theme-blackish .dark\:border-slate-700,
        html.theme-blackish .dark\:border-slate-700\/80,
        html.theme-blackish .dark\:border-slate-700\/60 {
            border-color: #30363D !important;
        }

        /* 5. Inputs in Blackish Mode */
        html.theme-blackish input[type="text"],
        html.theme-blackish input[type="search"],
        html.theme-blackish input[type="email"],
        html.theme-blackish input[type="password"],
        html.theme-blackish input[type="number"],
        html.theme-blackish input[type="date"],
        html.theme-blackish input[type="url"],
        html.theme-blackish input[type="tel"],
        html.theme-blackish select,
        html.theme-blackish textarea {
            background-color: #0D1117 !important;
            border-color: #30363D !important;
            color: #F0F6FC !important;
        }

        html.theme-blackish input::placeholder,
        html.theme-blackish textarea::placeholder {
            color: #8B949E !important;
        }

        html.theme-blackish input:focus,
        html.theme-blackish select:focus,
        html.theme-blackish textarea:focus {
            border-color: #C5A16B !important;
            box-shadow: 0 0 0 2px rgba(197, 161, 107, 0.35) !important;
            background-color: #161B22 !important;
        }

        /* 6. Typography in Blackish Mode */
        html.theme-blackish .text-espresso-950,
        html.theme-blackish .text-espresso-900,
        html.theme-blackish .dark\:text-white {
            color: #F0F6FC !important;
        }

        html.theme-blackish .text-espresso-800,
        html.theme-blackish .text-\[\#6C635B\],
        html.theme-blackish .text-\[\#7F746A\] {
            color: #C9D1D9 !important;
        }

        html.theme-blackish .text-\[\#8F8379\],
        html.theme-blackish .text-\[\#9C8F85\],
        html.theme-blackish .text-\[\#A89C91\],
        html.theme-blackish .dark\:text-slate-400 {
            color: #8B949E !important;
        }

        /* 7. Table in Blackish Mode */
        html.theme-blackish table thead th {
            background-color: #161B22 !important;
            color: #F0F6FC !important;
            border-bottom: 1px solid #30363D !important;
        }
        html.theme-blackish table tbody tr {
            border-bottom: 1px solid #21262D !important;
        }
        html.theme-blackish table tbody tr:hover {
            background-color: #1F242C !important;
        }
    </style>

    @stack('styles')
</head>
<body 
    x-data="{ 
        sidebarOpen: false,
        theme: (function() {
            let t = localStorage.getItem('zunash_admin_theme');
            if (t === 'blackish') return 'blackish';
            if (t === 'slate' || t === 'dark') return 'slate';
            return 'creme';
        })(),
        categoriesOpen: {{ request()->routeIs('admin.categories*') ? 'true' : 'false' }},
        subcategoriesOpen: {{ request()->routeIs('admin.subcategories*') ? 'true' : 'false' }},
        productsOpen: {{ request()->routeIs('admin.products*') ? 'true' : 'false' }},
        dealsOpen: false,
        bulkOrdersOpen: false,
        unreadOrdersCount: {{ \App\Models\Order::where('is_read', false)->count() }},
        unreadMessagesCount: {{ \App\Models\Inquiry::where('status', 'unread')->orWhere('is_read', false)->count() }},
        pendingReviewsCount: {{ \App\Models\Review::where('status', 'pending')->count() }},
        totalUnreadCount: {{ \App\Models\Order::where('is_read', false)->count() + \App\Models\Inquiry::where('status', 'unread')->orWhere('is_read', false)->count() + \App\Models\Review::where('status', 'pending')->count() }},
        lastSeenOrderId: {{ \App\Models\Order::max('id') ?? 0 }},
        lastSeenInquiryId: {{ \App\Models\Inquiry::max('id') ?? 0 }},
        lastSeenReviewId: {{ \App\Models\Review::max('id') ?? 0 }},
        recentNotifications: { orders: [], inquiries: [], reviews: [] },
        activeToast: null,
        toastTimer: null,
        notifFilter: 'all',
        isPollingNotifications: false,
        pollAbortController: null,
        pollTimer: null,
        isNavigating: false,
        soundEnabled: localStorage.getItem('zunash_sound_enabled') !== 'false',
        toggleSound() {
            this.soundEnabled = !this.soundEnabled;
            localStorage.setItem('zunash_sound_enabled', this.soundEnabled ? 'true' : 'false');
            if (this.soundEnabled) this.playChime();
        },
        setTheme(newTheme) {
            this.theme = newTheme;
            localStorage.setItem('zunash_admin_theme', newTheme);
            document.documentElement.classList.remove('dark', 'theme-creme', 'theme-slate', 'theme-blackish');
            if (newTheme === 'blackish') {
                document.documentElement.classList.add('dark', 'theme-blackish');
            } else if (newTheme === 'slate') {
                document.documentElement.classList.add('dark', 'theme-slate');
            } else {
                document.documentElement.classList.add('theme-creme');
            }
            window.dispatchEvent(new CustomEvent('themechanged', { detail: newTheme }));
        },
        cycleTheme() {
            if (this.theme === 'creme') {
                this.setTheme('slate');
            } else if (this.theme === 'slate') {
                this.setTheme('blackish');
            } else {
                this.setTheme('creme');
            }
        },
        toggleTheme() {
            this.cycleTheme();
        },
        playChime() {
            if (!this.soundEnabled) return;
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;
                // Tone 1: Luxury High Bell (587.33 Hz - D5)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(587.33, now);
                gain1.gain.setValueAtTime(0.18, now);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.35);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.35);

                // Tone 2: Harmonic Chime (880 Hz - A5)
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(880, now + 0.12);
                gain2.gain.setValueAtTime(0.22, now + 0.12);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.65);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.12);
                osc2.stop(now + 0.65);
            } catch(e) {}
        },
        scheduleNextPoll(delayMs = 30000) {
            clearTimeout(this.pollTimer);
            if (this.isNavigating) return;
            this.pollTimer = setTimeout(() => {
                this.pollAllNotifications();
            }, delayMs);
        },
        stopPolling() {
            this.isNavigating = true;
            clearTimeout(this.pollTimer);
            if (this.pollAbortController) {
                try { this.pollAbortController.abort(); } catch(e) {}
                this.pollAbortController = null;
            }
            this.isPollingNotifications = false;
        },
        pollAllNotifications() {
            if (this.isPollingNotifications || this.isNavigating) return;
            if (document.hidden) {
                this.scheduleNextPoll(30000);
                return;
            }

            this.isPollingNotifications = true;
            if (this.pollAbortController) {
                try { this.pollAbortController.abort(); } catch(e) {}
            }
            this.pollAbortController = new AbortController();
            const timeoutId = setTimeout(() => {
                if (this.pollAbortController) {
                    try { this.pollAbortController.abort(); } catch(e) {}
                }
            }, 10000);

            fetch('{{ route('admin.notifications.live-check') }}?last_order_id=' + this.lastSeenOrderId + '&last_inquiry_id=' + this.lastSeenInquiryId + '&last_review_id=' + this.lastSeenReviewId, {
                signal: this.pollAbortController.signal,
                headers: { 'Accept': 'application/json' }
            })
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.json();
                })
                .then(data => {
                    this.totalUnreadCount = data.total_unread;
                    this.unreadOrdersCount = data.unread_orders;
                    this.unreadMessagesCount = data.unread_inquiries;
                    this.pendingReviewsCount = data.pending_reviews;
                    this.recentNotifications = {
                        orders: data.orders || [],
                        inquiries: data.inquiries || [],
                        reviews: data.reviews || []
                    };
                    if (data.max_order_id > this.lastSeenOrderId) this.lastSeenOrderId = data.max_order_id;
                    if (data.max_inquiry_id > this.lastSeenInquiryId) this.lastSeenInquiryId = data.max_inquiry_id;
                    if (data.max_review_id > this.lastSeenReviewId) this.lastSeenReviewId = data.max_review_id;

                    if (data.toast) {
                        this.activeToast = data.toast;
                        this.playChime();
                        clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => {
                            this.activeToast = null;
                        }, 9000);
                        if (window.lucide) {
                            setTimeout(() => lucide.createIcons(), 50);
                        }
                    }
                })
                .catch(() => {})
                .finally(() => {
                    clearTimeout(timeoutId);
                    this.isPollingNotifications = false;
                    this.pollAbortController = null;
                    this.scheduleNextPoll(30000);
                });
        },
        markAllAsRead() {
            fetch('{{ route('admin.notifications.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(() => {
                this.totalUnreadCount = 0;
                this.unreadOrdersCount = 0;
                this.unreadMessagesCount = 0;
                this.pendingReviewsCount = 0;
                this.recentNotifications = { orders: [], inquiries: [], reviews: [] };
            })
            .catch(() => {});
        },
        init() {
            // Abort any background live-check immediately on form submit or navigation so POST requests never stall
            document.addEventListener('submit', () => this.stopPolling(), true);
            window.addEventListener('beforeunload', () => this.stopPolling());
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && !this.isNavigating && !this.isPollingNotifications) {
                    this.scheduleNextPoll(5000);
                }
            });
            // Wait 3s after initial load before starting background poll
            this.scheduleNextPoll(3000);
        }
    }"
    class="bg-[#F7F4ED] dark:bg-[#1E2738] text-espresso-900 dark:text-[#F1F5F9] antialiased selection:bg-gold selection:text-espresso-950 min-h-screen flex flex-col transition-colors duration-200 w-full max-w-full overflow-x-hidden"
>

    <div class="min-h-screen flex flex-1 w-full min-w-0 max-w-full overflow-x-hidden">

        <!-- ======================= LEFT SIDEBAR ======================= -->
        <aside 
            id="admin-sidebar"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            style="background-color: #0E4B3B !important; color: #FFFFFF !important;"
            class="fixed inset-y-0 left-0 z-50 w-64 border-r border-white/15 transition-transform duration-300 ease-in-out flex flex-col justify-between shadow-lg"
        >
            <!-- Top Logo & Brand Identity (Official By Zunash Luxury Emblem) -->
            <div class="px-5 py-4 border-b border-white/15 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-start gap-1 group">
                    <img 
                        src="{{ asset('images/logo-transparent.png') }}" 
                        alt="By Zunash Luxury Leather" 
                        class="h-9 w-auto max-w-[175px] object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300"
                    >
                    <span class="text-[7.5px] font-bold tracking-[0.2em] uppercase text-gold-600 dark:text-gold-400 pl-0.5">
                        ATELIER CONTROL CENTER
                    </span>
                </a>

                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-gray-600" aria-label="Close sidebar">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">
                
                @if(auth('admin')->user()->hasPermission('dashboard'))
                <!-- Dashboard Overview -->
                <a 
                    href="{{ route('admin.dashboard') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold border-l-4 border-tan-600 dark:border-gold shadow-2xs' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613] hover:text-tan-700' }}"
                >
                    <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('admin.dashboard*') ? 'text-tan-600 dark:text-gold' : 'text-[#9C8F85]' }}"></i>
                    <span>Dashboard Overview</span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('categories'))
                <!-- Categories -->
                <div>
                    <button 
                        @click="categoriesOpen = !categoriesOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.categories*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold border-l-4 border-tan-600 dark:border-gold' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613] hover:text-tan-700' }}"
                    >
                        <div class="flex items-center gap-3">
                            <i data-lucide="layers" class="w-4 h-4 {{ request()->routeIs('admin.categories*') ? 'text-tan-600 dark:text-gold' : 'text-[#9C8F85]' }}"></i>
                            <span>Categories</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': categoriesOpen }"></i>
                    </button>
                    <div x-show="categoriesOpen" x-cloak class="pl-9 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.categories.index') }}" class="block py-1.5 text-xs transition-colors {{ request()->routeIs('admin.categories.index') ? 'font-bold text-tan-700 dark:text-gold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • View Categories
                        </a>
                        <a href="{{ route('admin.categories.index') }}#add-category" class="block py-1.5 text-xs text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600 transition-colors">
                            • Add Category
                        </a>
                    </div>
                </div>
                @endif

                @if(auth('admin')->user()->hasPermission('subcategories'))
                <!-- Subcategories -->
                <div>
                    <button 
                        @click="subcategoriesOpen = !subcategoriesOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.subcategories*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold border-l-4 border-tan-600 dark:border-gold' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613] hover:text-tan-700' }}"
                    >
                        <div class="flex items-center gap-3">
                            <i data-lucide="git-branch" class="w-4 h-4 {{ request()->routeIs('admin.subcategories*') ? 'text-tan-600 dark:text-gold' : 'text-[#9C8F85]' }}"></i>
                            <span>Subcategories</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': subcategoriesOpen }"></i>
                    </button>
                    <div x-show="subcategoriesOpen" x-cloak class="pl-9 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.subcategories.index') }}" class="block py-1.5 text-xs transition-colors {{ request()->routeIs('admin.subcategories.index') ? 'font-bold text-tan-700 dark:text-gold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • View Subcategories
                        </a>
                        <a href="{{ route('admin.subcategories.index') }}#add-subcat" class="block py-1.5 text-xs text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600 transition-colors">
                            • Add Subcategory
                        </a>
                    </div>
                </div>
                @endif

                @if(auth('admin')->user()->hasPermission('products'))
                <!-- Product Catalog -->
                <div>
                    <button 
                        @click="productsOpen = !productsOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.products*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                    >
                        <div class="flex items-center gap-3">
                            <i data-lucide="shopping-bag" class="w-4 h-4 {{ request()->routeIs('admin.products*') ? 'text-tan-600 dark:text-gold' : 'text-[#9C8F85]' }}"></i>
                            <span>Product Catalog</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': productsOpen }"></i>
                    </button>
                    <div x-show="productsOpen || {{ request()->routeIs('admin.products*') ? 'true' : 'false' }}" x-cloak class="pl-9 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.products.index') }}" class="block py-1.5 text-xs {{ request()->routeIs('admin.products.index') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • View Products
                        </a>
                        <a href="{{ route('admin.products.create') }}" class="block py-1.5 text-xs {{ request()->routeIs('admin.products.create') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • Add Product
                        </a>
                    </div>
                </div>
                @endif

                @if(auth('admin')->user()->hasPermission('deals'))
                <!-- Deals & Bundles Module -->
                <div>
                    <button 
                        @click="dealsOpen = !dealsOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.deals*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                    >
                        <div class="flex items-center gap-3">
                            <i data-lucide="tag" class="w-4 h-4 {{ request()->routeIs('admin.deals*') ? 'text-tan-600 dark:text-gold' : 'text-[#9C8F85]' }}"></i>
                            <span>Deals & Bundles</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': dealsOpen }"></i>
                    </button>
                    <div x-show="dealsOpen || {{ request()->routeIs('admin.deals*') ? 'true' : 'false' }}" x-cloak class="pl-9 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.deals.index') }}" class="block py-1.5 text-xs {{ request()->routeIs('admin.deals.index') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • View All Deals
                        </a>
                        <a href="{{ route('admin.deals.create') }}" class="block py-1.5 text-xs {{ request()->routeIs('admin.deals.create') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            • Create New Deal
                        </a>
                    </div>
                </div>
                @endif

                @if(auth('admin')->user()->hasPermission('inventory'))
                <!-- Inventory & Stock (With Low Badge) -->
                @php
                    $navLowStock = \App\Models\Product::where('stock_quantity', '<=', 5)->where('stock_quantity', '>', 0)->count();
                @endphp
                <a 
                    href="{{ route('admin.inventory.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.inventory*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="boxes" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Inventory & Stock</span>
                    </div>
                    @if($navLowStock > 0)
                        <span class="whitespace-nowrap shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FBF1E6] text-tan-700 border border-[#F3D7BD]">
                            {{ $navLowStock }} Low
                        </span>
                    @endif
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('orders'))
                <!-- Store Orders (With Real-Time Unread Counter Badge) -->
                @php
                    $initialUnreadOrders = \App\Models\Order::where('is_read', false)->count();
                @endphp
                <div>
                    <button 
                        @click="bulkOrdersOpen = !bulkOrdersOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.orders*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold font-bold' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                    >
                        <div class="flex items-center gap-3">
                            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#9C8F85]"></i>
                            <span>Store Orders</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span 
                                x-show="unreadOrdersCount > 0" 
                                x-text="unreadOrdersCount + ' New'" 
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow-xs animate-pulse"
                                style="{{ $initialUnreadOrders > 0 ? '' : 'display: none;' }}"
                            >{{ $initialUnreadOrders > 0 ? $initialUnreadOrders . ' New' : '' }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': bulkOrdersOpen }"></i>
                        </div>
                    </button>
                    <div x-show="bulkOrdersOpen || {{ request()->routeIs('admin.orders*') ? 'true' : 'false' }}" x-cloak class="pl-9 pr-2 py-1 space-y-1">
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between py-1.5 text-xs {{ request()->routeIs('admin.orders.index') && !request()->has('unread') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            <span>• View All Orders</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}?unread=1" class="flex items-center justify-between py-1.5 text-xs {{ request('unread') ? 'text-tan-700 font-bold' : 'text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600' }}">
                            <span class="flex items-center gap-1.5">
                                • Unread Orders
                                <span x-show="unreadOrdersCount > 0" class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            </span>
                            <span x-show="unreadOrdersCount > 0" class="px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 font-mono" x-text="unreadOrdersCount">
                                {{ $initialUnreadOrders }}
                            </span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}?payment=BANK_TRANSFER" class="block py-1.5 text-xs text-[#7F746A] dark:text-[#9E9084] hover:text-tan-600">
                            • Bank Transfers & Invoices
                        </a>
                    </div>
                </div>
                @endif

                @if(auth('admin')->user()->hasPermission('abandoned_carts'))
                <!-- Abandoned Carts & Drop-off Recovery -->
                @php
                    $navPendingAbandoned = \App\Models\AbandonedCart::where('status', 'abandoned')->count();
                @endphp
                <a 
                    href="{{ route('admin.abandoned-carts.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.abandoned-carts*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="shopping-cart" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Abandoned Carts</span>
                    </div>
                    @if($navPendingAbandoned > 0)
                        <span class="whitespace-nowrap shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200">
                            {{ $navPendingAbandoned }} Drop-offs
                        </span>
                    @endif
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('coupons'))
                <!-- Coupons & Promo Codes -->
                @php
                    $navActiveCoupons = \App\Models\Coupon::active()->count();
                @endphp
                <a 
                    href="{{ route('admin.coupons.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.coupons*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="ticket" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Coupons & Promos</span>
                    </div>
                    @if($navActiveCoupons > 0)
                        <span class="whitespace-nowrap shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 dark:text-gold border border-tan-300 dark:border-tan-700/50">
                            {{ $navActiveCoupons }} Active
                        </span>
                    @endif
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('analytics'))
                <!-- Financial Analytics & Reports -->
                <a 
                    href="{{ route('admin.analytics.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.analytics*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="line-chart" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Analytics & Finance</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200">
                        ROI
                    </span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('customers'))
                <!-- Customers & Patrons -->
                <a 
                    href="{{ route('admin.customers.index') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.customers*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <i data-lucide="users" class="w-4 h-4 text-[#9C8F85]"></i>
                    <span>Customers & Patrons</span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('messages'))
                <!-- Customer Messages (Concierge) -->
                @php
                    $navUnreadMsgs = \App\Models\Inquiry::where('status', 'unread')->orWhere('is_read', false)->count();
                @endphp
                <a 
                    href="{{ route('admin.messages.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.messages*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="message-square" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Customer Messages</span>
                    </div>
                    <span 
                        x-show="unreadMessagesCount > 0" 
                        x-text="unreadMessagesCount + ' New'" 
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-xs animate-pulse"
                        style="{{ $navUnreadMsgs > 0 ? '' : 'display: none;' }}"
                    >{{ $navUnreadMsgs > 0 ? $navUnreadMsgs . ' New' : '' }}</span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('reviews'))
                <!-- Customer Reviews (With Pending Badge) -->
                @php
                    $navPendingReviews = \App\Models\Review::where('status', 'pending')->count();
                @endphp
                <a 
                    href="{{ route('admin.reviews.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.reviews*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="star" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Customer Reviews</span>
                    </div>
                    <span 
                        x-show="pendingReviewsCount > 0" 
                        x-text="pendingReviewsCount + ' Pending'" 
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow-xs animate-pulse"
                        style="{{ $navPendingReviews > 0 ? '' : 'display: none;' }}"
                    >{{ $navPendingReviews > 0 ? $navPendingReviews . ' Pending' : '' }}</span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('staff'))
                <!-- Staff & Roles (RBAC) -->
                <a 
                    href="{{ route('admin.staff.index') }}" 
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.staff*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#9C8F85]"></i>
                        <span>Staff & Roles</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-[#FAF0E6] text-tan-800 border border-[#EDD5C0]">
                        RBAC
                    </span>
                </a>
                @endif

                @if(auth('admin')->user()->hasPermission('settings'))
                <!-- Store Settings -->
                <a 
                    href="{{ route('admin.settings.index') }}" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('admin.settings*') ? 'bg-[#FAF4ED] dark:bg-[#251A14] text-tan-700 font-bold border-l-4 border-tan-600' : 'text-[#6C635B] dark:text-[#B3A69C] hover:bg-[#FAF9F6] dark:hover:bg-[#1C1613]' }}"
                >
                    <i data-lucide="sliders" class="w-4 h-4 text-[#9C8F85]"></i>
                    <span>Store Settings</span>
                </a>
                @endif

            </nav>

            <!-- Bottom Super Admin Profile & Logout Bar -->
            <div class="p-3.5 border-t border-[#ECE6DE] dark:border-[#1F2937] bg-[#FAF9F6]/60 dark:bg-[#111827]">
                <div class="flex items-center justify-between gap-3 p-2 rounded-xl bg-white dark:bg-[#1E293B] border border-[#EAE3DA] dark:border-[#334155] shadow-2xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-espresso-900 to-tan-700 text-gold font-cinzel font-bold text-xs flex items-center justify-center shrink-0 shadow-xs border border-gold/40">
                            ZA
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-espresso-900 dark:text-[#F3EDE6] truncate leading-tight">
                                {{ auth('admin')->user()->name ?? 'Zunash Super Admin' }}
                            </div>
                            <div class="flex items-center gap-1 mt-0.5">
                                <span class="px-1 py-0.2 rounded text-[8px] font-black uppercase tracking-wider bg-gold/15 text-gold-700 dark:text-gold border border-gold/30">
                                    {{ auth('admin')->user()->role ?? 'SUPER ADMIN' }}
                                </span>
                            </div>
                            <div class="text-[10px] text-[#8F8379] truncate mt-0.5">
                                {{ auth('admin')->user()->email ?? 'admin@byzunash.com' }}
                            </div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button 
                            type="submit" 
                            title="Sign out of By Zunash Control Center" 
                            class="p-1.5 rounded-lg text-gray-400 hover:text-tan-700 hover:bg-[#FAF4ED] dark:hover:bg-[#251A14] transition-colors"
                        >
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

        </aside>

        <!-- Overlay backdrop for mobile -->
        <div 
            x-show="sidebarOpen" 
            @click="sidebarOpen = false" 
            x-cloak 
            class="fixed inset-0 z-40 bg-black/40 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- ======================= MAIN CONTENT WRAPPER ======================= -->
        <div class="flex-1 lg:pl-64 flex flex-col min-h-screen w-full min-w-0 max-w-full overflow-x-hidden bg-[#F7F4ED] dark:bg-[#1E2738] transition-colors duration-200">

            <!-- Top Header Bar (Compact Sleek h-14) -->
            <header class="sticky top-0 z-30 h-14 bg-white/95 dark:bg-[#111827]/95 backdrop-blur-md border-b border-[#ECE6DE] dark:border-[#1F2937] px-3 sm:px-6 flex items-center justify-between gap-2 sm:gap-4 w-full min-w-0">
                
                <!-- Left: Hamburger (mobile) + Global Search -->
                <div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0 max-w-xl">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600 dark:text-gray-300 p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 shrink-0">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- Global Search Input with Instant Live Autocomplete Dropdown -->
                    <div 
                        class="relative w-full min-w-0" 
                        x-data="{
                            searchQuery: '{{ request('q') }}',
                            open: false,
                            loading: false,
                            results: { products: [], orders: [], categories: [], subcategories: [], customers: [], total: 0 },
                            timer: null,
                            search() {
                                if (this.searchQuery.trim().length < 1) {
                                    this.results = { products: [], orders: [], categories: [], subcategories: [], customers: [], total: 0 };
                                    this.open = false;
                                    return;
                                }
                                this.loading = true;
                                clearTimeout(this.timer);
                                this.timer = setTimeout(() => {
                                    fetch('{{ route('admin.search.live') }}?q=' + encodeURIComponent(this.searchQuery))
                                        .then(res => res.json())
                                        .then(data => {
                                            this.results = data;
                                            this.open = true;
                                            this.loading = false;
                                            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                                        })
                                        .catch(() => { this.loading = false; });
                                }, 180);
                            }
                        }"
                        @click.outside="open = false"
                        @keydown.escape="open = false"
                    >
                        <form action="{{ route('admin.search') }}" method="GET" class="relative w-full">
                            <i data-lucide="search" class="w-4 h-4 text-[#A89C91] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <input 
                                type="text" 
                                name="q" 
                                placeholder="Search creations, orders, patrons..." 
                                x-model="searchQuery"
                                @input="search()"
                                @focus="if (searchQuery.trim().length >= 1) open = true"
                                autocomplete="off"
                                class="w-full pl-9 pr-8 py-1.5 text-xs rounded-full bg-[#FAF9F6] dark:bg-[#1E293B] border border-[#E8E1D7] dark:border-[#334155] text-espresso-900 dark:text-[#F8FAFC] placeholder-[#A89C91] focus:outline-hidden focus:border-gold focus:bg-white transition-all shadow-2xs"
                            >
                            <!-- Mini Loading Spinner -->
                            <div x-show="loading" class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" x-cloak>
                                <svg class="animate-spin h-3.5 w-3.5 text-tan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </div>
                        </form>

                        <!-- Live Dropdown Results Popup -->
                        <div 
                            x-show="open && searchQuery.trim().length >= 1" 
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute left-0 right-0 top-full mt-2 bg-white dark:bg-[#1E293B] rounded-2xl shadow-2xl border border-[#ECE6DE] dark:border-[#334155] overflow-hidden z-50 max-h-[75vh] overflow-y-auto scrollbar-thin text-espresso-900 dark:text-[#F8FAFC] divide-y divide-gray-100 dark:divide-white/10"
                        >
                            <!-- If no results -->
                            <div x-show="!loading && results.total === 0" class="p-6 text-center text-xs text-muted">
                                <i data-lucide="search-x" class="w-6 h-6 mx-auto mb-1.5 text-tan-600"></i>
                                <p>No creations, orders, or patrons matching "<span class="font-bold text-espresso-900 dark:text-white" x-text="searchQuery"></span>"</p>
                            </div>

                            <!-- Products / Creations -->
                            <div x-show="results.products && results.products.length > 0" class="p-2.5">
                                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-tan-700 dark:text-gold flex items-center justify-between">
                                    <span>Creations</span>
                                    <span class="text-muted" x-text="results.products.length + ' found'"></span>
                                </div>
                                <div class="space-y-1 mt-1">
                                    <template x-for="item in results.products" :key="'p-' + item.id">
                                        <a 
                                            :href="item.url" 
                                            class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-tan-50 dark:hover:bg-[#251C18] transition-colors group"
                                        >
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-black/30 overflow-hidden shrink-0 border border-gray-200 dark:border-white/10">
                                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                                </div>
                                                <div class="min-w-0">
                                                    <h4 class="text-xs font-semibold text-espresso-950 dark:text-white truncate group-hover:text-tan-700 transition-colors" x-text="item.name"></h4>
                                                    <div class="flex items-center gap-1.5 text-[10px] text-muted">
                                                        <span x-text="'SKU: ' + item.sku"></span>
                                                        <span>•</span>
                                                        <span x-text="item.category"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="text-xs font-bold font-mono text-tan-700 dark:text-gold shrink-0" x-text="item.price"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- Orders -->
                            <div x-show="results.orders && results.orders.length > 0" class="p-2.5">
                                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-tan-700 dark:text-gold flex items-center justify-between">
                                    <span>Orders</span>
                                    <span class="text-muted" x-text="results.orders.length + ' found'"></span>
                                </div>
                                <div class="space-y-1 mt-1">
                                    <template x-for="ord in results.orders" :key="'o-' + ord.id">
                                        <a 
                                            :href="ord.url" 
                                            class="flex items-center justify-between gap-2 p-2 rounded-xl hover:bg-tan-50 dark:hover:bg-[#251C18] transition-colors"
                                        >
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-mono font-bold text-xs text-espresso-950 dark:text-white" x-text="ord.order_number"></span>
                                                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-tan-100 text-tan-800 font-bold" x-text="ord.status"></span>
                                                </div>
                                                <p class="text-[11px] text-muted truncate mt-0.5" x-text="ord.customer + ' (' + ord.city + ')'"></p>
                                            </div>
                                            <span class="text-xs font-bold font-mono text-espresso-900 dark:text-white" x-text="ord.total"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div x-show="results.categories && results.categories.length > 0" class="p-2.5">
                                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-tan-700 dark:text-gold flex items-center justify-between">
                                    <span>Categories</span>
                                    <span class="text-muted" x-text="results.categories.length + ' found'"></span>
                                </div>
                                <div class="space-y-1 mt-1">
                                    <template x-for="cat in results.categories" :key="'cat-' + cat.id">
                                        <a 
                                            :href="cat.url" 
                                            class="flex items-center justify-between gap-2 p-2 rounded-xl hover:bg-tan-50 dark:hover:bg-[#251C18] transition-colors"
                                        >
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="folder" class="w-3.5 h-3.5 text-tan-600"></i>
                                                <span class="text-xs font-semibold text-espresso-950 dark:text-white" x-text="cat.name"></span>
                                            </div>
                                            <span class="text-[10px] text-muted font-mono" x-text="'/' + cat.slug"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- Subcategories -->
                            <div x-show="results.subcategories && results.subcategories.length > 0" class="p-2.5">
                                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-tan-700 dark:text-gold flex items-center justify-between">
                                    <span>Subcategories</span>
                                    <span class="text-muted" x-text="results.subcategories.length + ' found'"></span>
                                </div>
                                <div class="space-y-1 mt-1">
                                    <template x-for="sub in results.subcategories" :key="'sub-' + sub.id">
                                        <a 
                                            :href="sub.url" 
                                            class="flex items-center justify-between gap-2 p-2 rounded-xl hover:bg-tan-50 dark:hover:bg-[#251C18] transition-colors"
                                        >
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="git-branch" class="w-3.5 h-3.5 text-tan-600"></i>
                                                <span class="text-xs font-semibold text-espresso-950 dark:text-white" x-text="sub.name"></span>
                                            </div>
                                            <span class="text-[10px] text-muted font-medium" x-text="sub.category"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- Customers / Patrons -->
                            <div x-show="results.customers && results.customers.length > 0" class="p-2.5">
                                <div class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-tan-700 dark:text-gold flex items-center justify-between">
                                    <span>Patrons / Customers</span>
                                    <span class="text-muted" x-text="results.customers.length + ' found'"></span>
                                </div>
                                <div class="space-y-1 mt-1">
                                    <template x-for="cust in results.customers" :key="'c-' + cust.id">
                                        <a 
                                            :href="cust.url" 
                                            class="flex items-center justify-between gap-2 p-2 rounded-xl hover:bg-tan-50 dark:hover:bg-[#251C18] transition-colors"
                                        >
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="user" class="w-3.5 h-3.5 text-tan-600"></i>
                                                <div>
                                                    <span class="text-xs font-semibold text-espresso-950 dark:text-white" x-text="cust.name"></span>
                                                    <span class="text-[10px] text-muted block" x-text="cust.email"></span>
                                                </div>
                                            </div>
                                            <span class="text-[10px] text-muted font-mono" x-text="cust.phone"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- View All Footer Link -->
                            <div class="p-2 bg-gray-50 dark:bg-[#150F0D] text-center">
                                <a 
                                    :href="'{{ route('admin.search') }}?q=' + encodeURIComponent(searchQuery)"
                                    class="text-xs font-bold text-tan-700 dark:text-gold hover:underline inline-flex items-center gap-1.5"
                                >
                                    <span>View full results in Omnisearch</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Right Header Actions -->
                <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                    
                    <!-- + Add Creation Button (Rich Cognac Leather & Gold) -->
                    <a 
                        href="{{ route('admin.products.create') }}" 
                        class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full text-xs font-semibold bg-gradient-to-r from-tan-700 to-tan-600 hover:from-tan-800 hover:to-tan-700 text-white shadow-xs transition-transform active:scale-95 border border-tan-600"
                        title="Add New Creation"
                    >
                        <i data-lucide="plus" class="w-3.5 h-3.5 text-gold-light"></i>
                        <span class="hidden sm:inline">Add Creation</span>
                    </a>

                    <!-- View Live Store Link Button (Desktop/Tablet) -->
                    <a 
                        href="{{ route('home') }}" 
                        target="_blank" 
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium text-espresso-800 dark:text-[#E8D0BE] border border-[#E0D7CB] dark:border-[#3A2F29] hover:bg-[#FAF9F6] dark:hover:bg-[#201815] transition-colors"
                        title="Open customer storefront in new tab"
                    >
                        <i data-lucide="external-link" class="w-3.5 h-3.5 text-gold-600"></i>
                        <span>Live Store</span>
                    </a>

                    <!-- Live Multi-Module Notification Bell Dropdown -->
                    <div class="relative" x-data="{ bellOpen: false }" @click.outside="bellOpen = false">
                        <button 
                            type="button"
                            @click="bellOpen = !bellOpen; if(bellOpen) pollAllNotifications()" 
                            class="relative w-8 h-8 rounded-full border border-[#E0D7CB] dark:border-[#3A2F29] flex items-center justify-center text-gray-500 hover:text-gold-600 transition-colors"
                            title="Atelier Notifications Hub"
                        >
                            <i data-lucide="bell" class="w-3.5 h-3.5"></i>
                            <span 
                                x-show="totalUnreadCount > 0" 
                                x-cloak
                                class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 rounded-full bg-amber-500 text-white text-[9px] font-extrabold flex items-center justify-center shadow-xs animate-pulse font-mono leading-none"
                                x-text="totalUnreadCount > 99 ? '99+' : totalUnreadCount"
                            ></span>
                        </button>

                        <!-- Notification Dropdown Menu with Filter Tabs -->
                        <div 
                            x-show="bellOpen" 
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            class="absolute right-0 top-full mt-2 w-80 sm:w-96 bg-white dark:bg-[#1A1412] rounded-2xl shadow-2xl border border-[#ECE6DE] dark:border-[#2D231E] overflow-hidden z-50 text-espresso-900 dark:text-white"
                        >
                            <!-- Header & Mark All Read -->
                            <div class="px-4 py-3 bg-[#FAF8F5] dark:bg-[#201815] border-b border-[#ECE6DE] dark:border-[#2D231E] flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="bell" class="w-4 h-4 text-tan-600"></i>
                                    <span class="font-cinzel text-xs font-bold uppercase tracking-wider">Atelier Notifications</span>
                                    <span 
                                        x-show="totalUnreadCount > 0" 
                                        class="px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-amber-500 text-white font-mono"
                                        x-text="totalUnreadCount"
                                    ></span>
                                </div>
                                <button 
                                    type="button" 
                                    x-show="totalUnreadCount > 0"
                                    @click="markAllAsRead()"
                                    class="text-[10px] text-tan-600 dark:text-gold-400 hover:underline font-semibold"
                                >
                                    Mark all read
                                </button>
                            </div>

                            <!-- Filter Tabs: All, Orders, Messages, Reviews -->
                            <div class="flex items-center border-b border-[#ECE6DE] dark:border-[#2D231E] bg-white dark:bg-[#161210] text-[11px] font-bold px-2">
                                <button 
                                    type="button" 
                                    @click="notifFilter = 'all'" 
                                    class="py-2 px-2.5 border-b-2 transition-colors"
                                    :class="notifFilter === 'all' ? 'border-tan-600 text-tan-700 dark:text-gold' : 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white'"
                                >
                                    All (<span x-text="totalUnreadCount"></span>)
                                </button>
                                <button 
                                    type="button" 
                                    @click="notifFilter = 'orders'" 
                                    class="py-2 px-2.5 border-b-2 transition-colors flex items-center gap-1"
                                    :class="notifFilter === 'orders' ? 'border-tan-600 text-tan-700 dark:text-gold' : 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white'"
                                >
                                    <span>Orders</span>
                                    <span x-show="unreadOrdersCount > 0" class="px-1 rounded-full text-[9px] bg-amber-100 text-amber-800" x-text="unreadOrdersCount"></span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="notifFilter = 'messages'" 
                                    class="py-2 px-2.5 border-b-2 transition-colors flex items-center gap-1"
                                    :class="notifFilter === 'messages' ? 'border-tan-600 text-tan-700 dark:text-gold' : 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white'"
                                >
                                    <span>Messages</span>
                                    <span x-show="unreadMessagesCount > 0" class="px-1 rounded-full text-[9px] bg-rose-100 text-rose-800" x-text="unreadMessagesCount"></span>
                                </button>
                                <button 
                                    type="button" 
                                    @click="notifFilter = 'reviews'" 
                                    class="py-2 px-2.5 border-b-2 transition-colors flex items-center gap-1"
                                    :class="notifFilter === 'reviews' ? 'border-tan-600 text-tan-700 dark:text-gold' : 'border-transparent text-gray-500 hover:text-gray-900 dark:hover:text-white'"
                                >
                                    <span>Reviews</span>
                                    <span x-show="pendingReviewsCount > 0" class="px-1 rounded-full text-[9px] bg-amber-100 text-amber-800" x-text="pendingReviewsCount"></span>
                                </button>
                            </div>

                            <!-- List Area -->
                            <div class="divide-y divide-[#F0EAE1] dark:divide-[#28201C] max-h-80 overflow-y-auto">
                                <template x-if="totalUnreadCount === 0">
                                    <div class="p-6 text-center text-xs text-muted">
                                        <i data-lucide="check-check" class="w-6 h-6 mx-auto mb-1 text-emerald-600"></i>
                                        <p class="font-semibold text-espresso-950 dark:text-white">All caught up!</p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">New orders, contact messages, and reviews will notify you in real-time.</p>
                                    </div>
                                </template>

                                <!-- Orders -->
                                <template x-if="notifFilter === 'all' || notifFilter === 'orders'">
                                    <div>
                                        <template x-for="item in recentNotifications.orders" :key="'order-' + item.id">
                                            <a :href="item.url" class="block p-3 hover:bg-[#FAF8F5] dark:hover:bg-[#251C18] transition-colors">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                                            <span class="font-mono font-bold text-xs text-espresso-950 dark:text-white truncate" x-text="item.title"></span>
                                                            <span class="text-[9px] uppercase px-1.5 py-0.2 rounded bg-amber-50 text-amber-800 font-bold">Order</span>
                                                        </div>
                                                        <div class="text-xs text-gray-700 dark:text-gray-300 mt-0.5" x-text="item.sub"></div>
                                                        <div class="text-[10px] text-gray-400 mt-0.5" x-text="item.time"></div>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <span class="font-cinzel text-xs font-bold text-tan-600 dark:text-gold-400" x-text="item.amount"></span>
                                                    </div>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </template>

                                <!-- Messages -->
                                <template x-if="notifFilter === 'all' || notifFilter === 'messages'">
                                    <div>
                                        <template x-for="item in recentNotifications.inquiries" :key="'inq-' + item.id">
                                            <a :href="item.url" class="block p-3 hover:bg-[#FAF8F5] dark:hover:bg-[#251C18] transition-colors">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                                            <span class="font-bold text-xs text-espresso-950 dark:text-white truncate" x-text="item.title"></span>
                                                            <span class="text-[9px] uppercase px-1.5 py-0.2 rounded bg-rose-50 text-rose-800 font-bold">Message</span>
                                                        </div>
                                                        <div class="text-xs text-gray-600 dark:text-gray-300 mt-0.5 truncate" x-text="item.sub"></div>
                                                        <div class="text-[10px] text-gray-400 mt-0.5" x-text="item.time"></div>
                                                    </div>
                                                    <div class="shrink-0 text-rose-600">
                                                        <i data-lucide="message-square" class="w-4 h-4"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </template>

                                <!-- Reviews -->
                                <template x-if="notifFilter === 'all' || notifFilter === 'reviews'">
                                    <div>
                                        <template x-for="item in recentNotifications.reviews" :key="'rev-' + item.id">
                                            <a :href="item.url" class="block p-3 hover:bg-[#FAF8F5] dark:hover:bg-[#251C18] transition-colors">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                                            <span class="font-bold text-xs text-espresso-950 dark:text-white truncate" x-text="item.title"></span>
                                                            <span class="text-[9px] uppercase px-1.5 py-0.2 rounded bg-amber-50 text-amber-800 font-bold">Review</span>
                                                        </div>
                                                        <div class="text-xs text-gray-600 dark:text-gray-300 mt-0.5 truncate" x-text="item.sub"></div>
                                                        <div class="text-[10px] text-gray-400 mt-0.5" x-text="item.time"></div>
                                                    </div>
                                                    <div class="shrink-0 text-amber-500">
                                                        <i data-lucide="star" class="w-4 h-4"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <div class="p-2.5 bg-gray-50 dark:bg-[#150F0D] text-center border-t border-[#ECE6DE] dark:border-[#2D231E]">
                                <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-tan-700 dark:text-gold hover:underline inline-flex items-center gap-1">
                                    <span>Control Center Overview</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Real-Time Order Sound Toggle (Chime Alert) -->
                    <button 
                        type="button"
                        @click="toggleSound()" 
                        class="w-8 h-8 rounded-full border border-[#E0D7CB] dark:border-[#3A2F29] flex items-center justify-center transition-colors"
                        :class="soundEnabled ? 'text-emerald-600 border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/30' : 'text-gray-400 hover:text-gray-600'"
                        :title="soundEnabled ? 'Order sound alert is ON (Click to mute)' : 'Order sound alert is MUTED (Click to unmute)'"
                    >
                        <template x-if="soundEnabled">
                            <i data-lucide="volume-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                        </template>
                        <template x-if="!soundEnabled">
                            <i data-lucide="volume-x" class="w-3.5 h-3.5 text-gray-400"></i>
                        </template>
                    </button>

                    <!-- 3-Theme Switcher: Luxury Creme / Soft Midnight Slate / Obsidian Blackish -->
                    <div class="relative" x-data="{ openThemeMenu: false }">
                        <button 
                            type="button"
                            @click="openThemeMenu = !openThemeMenu" 
                            class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-full border transition-all text-xs font-semibold cursor-pointer border-[#E0D7CB] dark:border-slate-700 hover:border-gold-500 bg-[#FCFAF5] dark:bg-slate-800 text-espresso-950 dark:text-white shadow-2xs"
                            title="Switch Atelier Appearance (Creme / Slate Navy / Obsidian Blackish)"
                        >
                            <span x-show="theme === 'creme'" class="flex items-center gap-1 text-amber-600">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="hidden md:inline text-[10px] font-bold">Creme</span>
                            </span>

                            <span x-show="theme === 'slate'" class="flex items-center gap-1 text-sky-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                                <span class="hidden md:inline text-[10px] font-bold">Slate Blue</span>
                            </span>

                            <span x-show="theme === 'blackish'" class="flex items-center gap-1 text-gold-400">
                                <span class="w-2.5 h-2.5 rounded-full bg-black border border-gold-400/80"></span>
                                <span class="hidden md:inline text-[10px] font-bold">Blackish</span>
                            </span>

                            <svg class="w-3 h-3 text-gray-400 transition-transform duration-200" :class="openThemeMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Theme Options Dropdown -->
                        <div 
                            x-show="openThemeMenu" 
                            @click.away="openThemeMenu = false" 
                            x-cloak 
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-1.5 w-52 rounded-xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 shadow-xl py-1.5 z-50 text-xs"
                        >
                            <div class="px-3 py-1 text-[10px] font-bold text-gray-400 dark:text-slate-400 uppercase tracking-wider">
                                Atelier Appearance
                            </div>

                            <!-- 1. Luxury Creme (Light) -->
                            <button 
                                type="button" 
                                @click="setTheme('creme'); openThemeMenu = false;" 
                                class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                                :class="theme === 'creme' ? 'text-amber-700 dark:text-gold-400 font-bold bg-amber-500/10' : 'text-gray-700 dark:text-slate-200'"
                            >
                                <span class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#F7F4ED] border border-[#E5DDD0]"></span>
                                    <span>☀️ Luxury Creme <span class="text-[10px] text-gray-400">(Day)</span></span>
                                </span>
                                <span x-show="theme === 'creme'" class="text-amber-600 font-bold">✓</span>
                            </button>

                            <!-- 2. Midnight Slate (Soft Dark) -->
                            <button 
                                type="button" 
                                @click="setTheme('slate'); openThemeMenu = false;" 
                                class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                                :class="theme === 'slate' ? 'text-sky-400 font-bold bg-sky-500/10' : 'text-gray-700 dark:text-slate-200'"
                            >
                                <span class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#1E2738] border border-sky-400"></span>
                                    <span>🌙 Midnight Slate <span class="text-[10px] text-gray-400">(Soft Blue)</span></span>
                                </span>
                                <span x-show="theme === 'slate'" class="text-sky-400 font-bold">✓</span>
                            </button>

                            <!-- 3. Obsidian Blackish (True Dark) -->
                            <button 
                                type="button" 
                                @click="setTheme('blackish'); openThemeMenu = false;" 
                                class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                                :class="theme === 'blackish' ? 'text-gold-400 font-bold bg-gold/10' : 'text-gray-700 dark:text-slate-200'"
                            >
                                <span class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full bg-[#0B0F14] border border-gold-400"></span>
                                    <span>🌑 Obsidian Blackish <span class="text-[10px] text-gray-400">(True Dark)</span></span>
                                </span>
                                <span x-show="theme === 'blackish'" class="text-gold-400 font-bold">✓</span>
                            </button>
                        </div>
                    </div>

                    <!-- Currency Identifier Pill (PKR / Rs.) -->
                    <div class="hidden sm:flex items-center text-[10px] font-bold rounded-full border border-gold/40 px-2.5 py-1 text-espresso-900 dark:text-gold bg-gold/10">
                        <span class="text-gold-700 dark:text-gold font-extrabold">PKR</span>
                        <span class="text-gray-300 mx-1">|</span>
                        <span>Rs.</span>
                    </div>

                    <!-- User Initials Circle -->
                    <div class="w-8 h-8 rounded-full bg-espresso-900 text-gold font-cinzel font-bold text-[11px] flex items-center justify-center border border-gold/50 shadow-xs">
                        ZA
                    </div>

                </div>

            </header>

            <!-- Main Page View Content (Compact Padding & Tighter Gaps) -->
            <main class="flex-1 p-3 sm:p-5 space-y-3.5 w-full min-w-0 max-w-full overflow-x-hidden bg-[#F7F4ED] dark:bg-[#1E2738] transition-colors duration-200">
                @yield('content')
            </main>

        </div>

    </div>

    <!-- Global Toast & Notification Trigger via Blade Sessions -->
    @if(session('toast_success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: @json(session('toast_success')),
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    background: document.documentElement.classList.contains('dark') ? '#1E293B' : '#FFFFFF',
                    color: document.documentElement.classList.contains('dark') ? '#F8FAFC' : '#120E0C',
                    iconColor: '#C5A16B',
                    customClass: { popup: 'rounded-2xl border border-[#ECE6DE] dark:border-[#334155] shadow-xl text-xs' }
                });
            });
        </script>
    @endif

    @if(session('toast_error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: @json(session('toast_error')),
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    background: document.documentElement.classList.contains('dark') ? '#1E293B' : '#FFFFFF',
                    color: document.documentElement.classList.contains('dark') ? '#F8FAFC' : '#120E0C',
                    customClass: { popup: 'rounded-2xl border border-rose-200 dark:border-rose-900/50 shadow-xl text-xs' }
                });
            });
        </script>
    @endif

    <script>
        function initRichEditors() {
            if (typeof Quill === 'undefined') return;

            document.querySelectorAll('[data-rich-editor]:not(.ql-initialized)').forEach((editorEl) => {
                editorEl.classList.add('ql-initialized');
                const type = editorEl.getAttribute('data-rich-editor') || 'full';
                const targetSelector = editorEl.getAttribute('data-target');
                const placeholder = editorEl.getAttribute('data-placeholder') || 'Write your content here...';
                const targetTextarea = targetSelector ? document.querySelector(targetSelector) : null;

                const compactToolbar = [
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'clean']
                ];

                const highlightsToolbar = [
                    [{ 'list': 'bullet' }, { 'list': 'ordered' }],
                    ['bold', 'italic', 'underline'],
                    ['clean']
                ];

                const fullToolbar = [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['blockquote', 'link'],
                    ['clean']
                ];

                let toolbarConfig = fullToolbar;
                if (type === 'compact') {
                    toolbarConfig = compactToolbar;
                } else if (type === 'highlights') {
                    toolbarConfig = highlightsToolbar;
                }

                // Pre-clean editor container HTML before initializing Quill
                let rawHtml = editorEl.innerHTML;
                rawHtml = rawHtml.replace(/<span[^>]*class=["']ql-ui["'][^>]*>.*?<\/span>/gi, '')
                                 .replace(/<span[^>]*class=["']ql-ui["'][^>]*\/?>/gi, '')
                                 .replace(/&lt;span[^&]*class=["']ql-ui["'][^&]*&gt;.*?&lt;\/span&gt;/gi, '')
                                 .replace(/&lt;span[^&]*class=["']ql-ui["'][^&]*\/&gt;/gi, '')
                                 .replace(/&lt;span[^&]*contenteditable=["']false["'][^&]*&gt;.*?&lt;\/span&gt;/gi, '')
                                 .replace(/<span[^>]*contenteditable=["']false["'][^>]*>.*?<\/span>/gi, '');
                editorEl.innerHTML = rawHtml;

                const quill = new Quill(editorEl, {
                    theme: 'snow',
                    placeholder: placeholder,
                    modules: {
                        toolbar: toolbarConfig
                    }
                });

                // Post-clean DOM text nodes to strip any literal escaped markup string without removing Quill's active list elements
                const cleanEditorTextNodes = () => {
                    const walker = document.createTreeWalker(quill.root, NodeFilter.SHOW_TEXT, null, false);
                    let node;
                    while (node = walker.nextNode()) {
                        if (node.nodeValue && (node.nodeValue.includes('ql-ui') || node.nodeValue.includes('span class='))) {
                            node.nodeValue = node.nodeValue.replace(/<span[^>]*>.*?<\/span>/gi, '')
                                                           .replace(/&lt;span.*?&lt;\/span&gt;/gi, '')
                                                           .replace(/<span[^>]*\/>/gi, '')
                                                           .replace(/<span[^>]*>/gi, '')
                                                           .replace(/<\/span>/gi, '')
                                                           .replace(/&lt;span[^&]*&gt;/gi, '')
                                                           .replace(/&lt;\/span&gt;/gi, '')
                                                           .replace(/ql-ui/gi, '')
                                                           .replace(/contenteditable=["']false["']/gi, '')
                                                           .trim();
                        }
                    }
                };
                cleanEditorTextNodes();

                const getCleanQuillHtml = () => {
                    if (quill.getText().trim() === '') return '';
                    let html = quill.root.innerHTML;
                    if (html === '<p><br></p>') return '';
                    // Strip Quill internal UI elements like <span class="ql-ui" contenteditable="false"></span>
                    html = html.replace(/<span\s+class=["']ql-ui["'][^>]*>.*?<\/span>/gi, '')
                               .replace(/<span\s+class=["']ql-ui["'][^>]*\/>/gi, '')
                               .replace(/<span\s+contenteditable=["']false["'][^>]*>.*?<\/span>/gi, '')
                               .replace(/&lt;span[^&]*class=["']ql-ui["'][^&]*&gt;.*?&lt;\/span&gt;/gi, '')
                               .replace(/&lt;span[^&]*class=["']ql-ui["'][^&]*\/&gt;/gi, '')
                               .replace(/&lt;span[^&]*contenteditable=["']false["'][^&]*&gt;.*?&lt;\/span&gt;/gi, '');
                    return html;
                };

                if (targetTextarea) {
                    quill.on('text-change', () => {
                        targetTextarea.value = getCleanQuillHtml();
                    });

                    const form = targetTextarea.closest('form');
                    if (form) {
                        form.addEventListener('submit', () => {
                            targetTextarea.value = getCleanQuillHtml();
                        });
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            initRichEditors();

            // Backdrop click closes dialog
            document.addEventListener('click', function(e) {
                if (e.target.tagName === 'DIALOG' && e.target.open) {
                    const rect = e.target.getBoundingClientRect();
                    const isInDialog = (
                        rect.top <= e.clientY && e.clientY <= rect.top + rect.height &&
                        rect.left <= e.clientX && e.clientX <= rect.left + rect.width
                    );
                    if (!isInDialog) {
                        e.target.close();
                    }
                }
            });
        });
    </script>

    <!-- Real-Time Multi-Module Floating Toast Notification -->
    <div 
        x-show="activeToast" 
        x-cloak
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95 sm:translate-y-0 sm:translate-x-4"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-[#1E293B] text-white rounded-2xl shadow-2xl border-2 border-gold/70 p-4 overflow-hidden"
    >
        <div class="absolute -top-10 -right-10 w-28 h-28 bg-gold/20 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start gap-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-gold/20 border border-gold/50 text-gold flex items-center justify-center shrink-0 shadow-xs animate-bounce">
                <template x-if="activeToast?.type === 'order'">
                    <i data-lucide="shopping-bag" class="w-5 h-5 text-gold"></i>
                </template>
                <template x-if="activeToast?.type === 'inquiry'">
                    <i data-lucide="message-square" class="w-5 h-5 text-rose-400"></i>
                </template>
                <template x-if="activeToast?.type === 'review'">
                    <i data-lucide="star" class="w-5 h-5 text-amber-400"></i>
                </template>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-cinzel font-bold text-gold uppercase tracking-wider" x-text="activeToast?.title"></span>
                    <button @click="activeToast = null" class="text-gray-400 hover:text-white p-0.5">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="font-mono font-bold text-xs text-white mt-0.5" x-text="activeToast?.headline"></div>
                <div class="text-xs text-[#E8D0BE] truncate" x-text="activeToast?.subtext"></div>
                <div class="flex items-center justify-end mt-2 pt-2 border-t border-white/10">
                    <a 
                        :href="activeToast?.url" 
                        @click="activeToast = null"
                        class="px-2.5 py-1 rounded-lg bg-gold hover:bg-gold-400 text-espresso-950 text-[11px] font-bold transition-colors flex items-center gap-1 shadow-xs"
                    >
                        <span>View Details</span>
                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')

    <!-- Global SweetAlert2 Confirm Interceptor (Replaces ALL native browser confirm() dialogs across Admin Panel) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[onsubmit]').forEach(function (form) {
                const attr = form.getAttribute('onsubmit') || '';
                const match = attr.match(/confirm\(\s*(['"`])([\s\S]*?)\1\s*\)/);
                if (match) {
                    form.removeAttribute('onsubmit');
                    form.dataset.confirm = match[2].replace(/\\'/g, "'").replace(/\\"/g, '"');
                }
            });

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form || !form.dataset || !form.dataset.confirm || form.dataset.confirmed === 'true') {
                    return;
                }
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: form.dataset.confirm,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#108A68',
                        cancelButtonColor: '#64748B',
                        confirmButtonText: 'Yes, proceed',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-xl px-4 py-2 text-xs font-semibold',
                            cancelButton: 'rounded-xl px-4 py-2 text-xs font-semibold'
                        }
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }
                    });
                } else {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    </script>

    <style>
        /* ID-Level Sidebar Override (#admin-sidebar beats ALL Tailwind utility classes) */
        #admin-sidebar { background: #0E4B3B !important; }
        #admin-sidebar * {
            background: transparent !important;
            background-image: none !important;
            box-shadow: none !important;
            color: rgba(255, 255, 255, 0.92) !important;
        }
        #admin-sidebar nav a,
        #admin-sidebar nav button {
            border-radius: 10px !important;
            transition: background 0.15s ease, color 0.15s ease !important;
        }
        #admin-sidebar nav .pl-11 a,
        #admin-sidebar nav .pl-10 a,
        #admin-sidebar nav .pl-9 a,
        #admin-sidebar nav .pl-8 a {
            padding: 7px 12px !important;
            border-radius: 8px !important;
        }
        #admin-sidebar nav a.font-bold,
        #admin-sidebar nav button.font-bold {
            background: rgba(255, 255, 255, 0.16) !important;
            color: #FFFFFF !important;
        }
        #admin-sidebar nav a:hover,
        #admin-sidebar nav button:hover {
            background: rgba(255, 255, 255, 0.11) !important;
            color: #FFFFFF !important;
        }
        #admin-sidebar > div:last-child > div {
            background: rgba(0, 0, 0, 0.24) !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
        }
        #admin-sidebar .rounded-full {
            background: rgba(255, 255, 255, 0.18) !important;
            color: #FFFFFF !important;
        }
        /* Clean Dark Mode Surface & High-Contrast Readable Text */
        html.dark body,
        html.theme-slate body,
        html.theme-blackish body {
            background-color: #0F172A !important;
            color: #F8FAFC !important;
        }
        html.dark main,
        html.theme-slate main,
        html.theme-blackish main,
        html.dark header,
        html.theme-slate header,
        html.theme-blackish header {
            background-color: #0F172A !important;
            color: #F8FAFC !important;
        }
        html.dark .bg-white,
        html.theme-slate .bg-white,
        html.theme-blackish .bg-white {
            background-color: #1E293B !important;
            border-color: #334155 !important;
            color: #F8FAFC !important;
        }
        html.dark h1, html.dark h2, html.dark h3, html.dark h4,
        html.dark label, html.dark th, html.dark td,
        html.theme-blackish h1, html.theme-blackish h2, html.theme-blackish h3, html.theme-blackish h4,
        html.theme-blackish label, html.theme-blackish th, html.theme-blackish td {
            color: #F8FAFC !important;
        }
        html.dark p, html.theme-blackish p {
            color: #CBD5E1 !important;
        }
    </style>

</body>
</html>
