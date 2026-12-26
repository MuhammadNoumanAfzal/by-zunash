@extends('admin.layouts.app')

@section('title', 'Executive Leathercraft Control Center | By Zunash Atelier')

@section('content')

<div class="space-y-3.5 w-full min-w-0 max-w-full" x-data="{ 
    activeChartTab: 'revenue', 
    trajectoryPeriod: '12m',
    chartTabs: ['revenue', 'orders', 'payments', 'collections', 'regions'],
    touchStartX: 0,
    nextChart() {
        let idx = this.chartTabs.indexOf(this.activeChartTab);
        let nextIdx = (idx + 1) % this.chartTabs.length;
        this.setChart(this.chartTabs[nextIdx]);
    },
    prevChart() {
        let idx = this.chartTabs.indexOf(this.activeChartTab);
        let prevIdx = (idx - 1 + this.chartTabs.length) % this.chartTabs.length;
        this.setChart(this.chartTabs[prevIdx]);
    },
    setChart(tab) {
        this.activeChartTab = tab;
        switchChart(tab);
        this.$nextTick(() => {
            const btn = document.getElementById('tab-btn-' + tab);
            if (btn) btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        });
    }
}">

    <!-- ======================= 1. COMPACT EXECUTIVE RIBBON ======================= -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#1E283A] via-[#26344B] to-[#1E283A] text-white py-2.5 px-3.5 sm:px-5 shadow-xs border border-[#3A4B68] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 w-full min-w-0">
        <!-- Subtle luxury ambient gold ornament -->
        <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-gold/10 blur-2xl pointer-events-none"></div>

        <!-- Left: Brand Title & Live Status -->
        <div class="flex items-center gap-2.5 sm:gap-3 relative z-10 min-w-0">
            <div class="w-8 h-8 rounded-xl bg-[#26344B] text-gold font-cinzel font-bold text-xs flex items-center justify-center shrink-0 border border-gold/40 shadow-xs">
                BZ
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="font-cinzel text-sm sm:text-base font-bold text-white tracking-wide leading-none truncate">
                        BY ZUNASH ATELIER
                    </h1>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[9px] font-bold border border-emerald-500/40 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        LIVE
                    </span>
                </div>
                <p class="text-[10px] text-slate-300 mt-0.5 line-clamp-1 sm:line-clamp-none">
                    Executive Leathercraft Control Center • Real-time sales velocity & orders across Pakistan
                </p>
            </div>
        </div>

        <!-- Right: Compact Revenue & Action Button -->
        <div class="flex items-center justify-between sm:justify-end gap-2.5 w-full sm:w-auto shrink-0 relative z-10 pt-1.5 sm:pt-0 border-t border-white/10 sm:border-0">
            <div class="px-2.5 sm:px-3 py-1 rounded-xl bg-[#182130]/80 border border-[#3A4B68] text-left sm:text-right min-w-0">
                <span class="text-[8px] font-bold tracking-wider uppercase text-gold-300 block truncate">TOTAL REVENUE (PKR)</span>
                <div class="font-cinzel text-xs sm:text-base font-bold text-white leading-none mt-0.5 truncate">
                    Rs. {{ number_format($totalRevenue, 0) }}
                </div>
            </div>

            <a 
                href="{{ route('admin.products.create') }}" 
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gradient-to-r from-gold-400 via-gold to-tan-600 hover:from-gold hover:to-tan-700 text-espresso-950 font-bold text-xs shadow-xs transition-all active:scale-95 border border-gold-300/40 shrink-0"
            >
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>New Creation</span>
            </a>
        </div>
    </div>


    <!-- ======================= 1.1 EXECUTIVE SALES, FULFILLMENT & PROFIT AUDIT ======================= -->
    <div 
        x-data="{ 
            showAuditPanel: localStorage.getItem('zunash_audit_panel') === 'true',
            openAudit: localStorage.getItem('zunash_audit_open') === 'true',
            activeTab: localStorage.getItem('zunash_audit_tab') || 'all',
            showCustom: {{ $timeframe === 'custom' ? 'true' : 'false' }},
            openViewDropdown: false,
            togglePanel() {
                this.showAuditPanel = !this.showAuditPanel;
                localStorage.setItem('zunash_audit_panel', this.showAuditPanel ? 'true' : 'false');
            },
            saveAuditState() {
                localStorage.setItem('zunash_audit_open', this.openAudit ? 'true' : 'false');
                localStorage.setItem('zunash_audit_tab', this.activeTab);
            },
            toggleAudit() {
                this.openAudit = !this.openAudit;
                this.saveAuditState();
            },
            selectView(tab) {
                this.openAudit = true;
                this.activeTab = tab;
                this.saveAuditState();
                this.openViewDropdown = false;
            },
            collapseAudit() {
                this.openAudit = false;
                this.saveAuditState();
                this.openViewDropdown = false;
            }
        }"
        class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs w-full min-w-0 overflow-hidden"
    >
        <!-- Compact 1-Line Master Toggle Bar -->
        <div class="px-4 py-3 flex items-center justify-between gap-3 bg-slate-50/70 dark:bg-slate-900/40">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2 h-2 rounded-full bg-[#108A68] shrink-0"></span>
                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">Sales &amp; Profit Audit</span>
                <span class="hidden sm:inline text-xs text-slate-500">• {{ $dateLabel }}</span>
            </div>
            <button
                type="button"
                @click="togglePanel()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:border-[#108A68] hover:text-[#108A68] transition-colors cursor-pointer shrink-0"
            >
                <span x-text="showAuditPanel ? 'Hide Audit' : 'Show Audit'"></span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showAuditPanel ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
        </div>

        <div x-show="showAuditPanel" x-cloak class="p-3.5 sm:p-5 space-y-4 border-t border-slate-200 dark:border-slate-700">
        
        <!-- Header Controls: Timeframe Pills, Custom Date Range & CSV Download -->
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3 pb-3.5 border-b border-[#F0EAE1] dark:border-slate-700">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="w-2.5 h-2.5 rounded-full bg-gold"></span>
                    <h2 class="font-cinzel text-sm sm:text-base font-bold text-espresso-950 dark:text-white">
                        Executive Sales, COD Delivery & Real Profit Audit
                    </h2>

                    <!-- Quick Accordion Toggle Pill -->
                    <button 
                        type="button" 
                        @click="toggleAudit()" 
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border transition-all cursor-pointer bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-700 border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300"
                        :title="openAudit ? 'Click to collapse metrics' : 'Click to expand metrics'"
                    >
                        <span x-text="openAudit ? 'Hide Cards' : 'Open Cards (8)'"></span>
                        <svg 
                            class="w-3 h-3 transition-transform duration-200" 
                            :class="openAudit ? 'rotate-180' : ''" 
                            fill="none" 
                            stroke="currentColor" 
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
                <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-0.5">
                    Auditing Period: <strong class="text-tan-700 dark:text-gold-400 font-mono">{{ $dateLabel }}</strong>
                </p>
            </div>

            <!-- Controls (Filter Buttons & Download) -->
            <div class="flex flex-wrap items-center gap-2">
                
                <!-- Timeframe Quick Filter Buttons -->
                <div class="inline-flex rounded-xl bg-[#FAF8F5] dark:bg-slate-900/80 p-1 border border-[#E0D7CB] dark:border-slate-700 text-xs font-semibold">
                    <a href="{{ route('admin.dashboard', ['timeframe' => 'today']) }}" class="px-2.5 py-1 rounded-lg transition-colors {{ $timeframe === 'today' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        Daily (Today)
                    </a>
                    <a href="{{ route('admin.dashboard', ['timeframe' => 'yesterday']) }}" class="px-2.5 py-1 rounded-lg transition-colors {{ $timeframe === 'yesterday' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        Yesterday
                    </a>
                    <a href="{{ route('admin.dashboard', ['timeframe' => 'this_week']) }}" class="px-2.5 py-1 rounded-lg transition-colors {{ $timeframe === 'this_week' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        7 Days
                    </a>
                    <a href="{{ route('admin.dashboard', ['timeframe' => 'this_month']) }}" class="px-2.5 py-1 rounded-lg transition-colors {{ $timeframe === 'this_month' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        Monthly
                    </a>
                    <a href="{{ route('admin.dashboard', ['timeframe' => 'this_year']) }}" class="px-2.5 py-1 rounded-lg transition-colors {{ $timeframe === 'this_year' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        Yearly
                    </a>
                    <button type="button" @click="showCustom = !showCustom" class="px-2.5 py-1 rounded-lg transition-colors flex items-center gap-1 {{ $timeframe === 'custom' ? 'bg-espresso-900 text-white dark:bg-amber-500 dark:text-slate-950 font-bold shadow-xs' : 'text-gray-600 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white' }}">
                        <i data-lucide="calendar" class="w-3 h-3"></i>
                        <span>Custom Date</span>
                    </button>
                </div>

                <!-- Custom Date Range Form (collapsible) -->
                <div x-show="showCustom" x-cloak class="flex items-center gap-1.5 bg-[#FAF8F5] dark:bg-slate-900/80 p-1 rounded-xl border border-[#E0D7CB] dark:border-slate-700">
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5">
                        <input type="hidden" name="timeframe" value="custom">
                        <input type="date" name="start_date" value="{{ $customStart ?: date('Y-m-01') }}" class="px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-espresso-900 dark:text-white">
                        <span class="text-xs text-gray-400">to</span>
                        <input type="date" name="end_date" value="{{ $customEnd ?: date('Y-m-d') }}" class="px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-espresso-900 dark:text-white">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-tan-600 hover:bg-tan-700 text-white text-xs font-semibold">
                            Apply
                        </button>
                    </form>
                </div>

                <!-- Cards Display Dropdown Menu (Open & Close Dropdown) -->
                <div class="relative">
                    <button 
                        type="button" 
                        @click="openViewDropdown = !openViewDropdown" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-300 dark:border-slate-700 bg-[#FAF8F5] dark:bg-slate-900 hover:bg-white dark:hover:bg-slate-700 text-xs font-semibold text-espresso-950 dark:text-white shadow-2xs active:scale-95 transition-all cursor-pointer"
                        title="Display view or open/close cards"
                    >
                        <i data-lucide="layout-grid" class="w-3.5 h-3.5 text-tan-600 dark:text-gold-400"></i>
                        <span x-text="!openAudit ? 'Cards: Collapsed' : (activeTab === 'all' ? 'Cards: All (8)' : (activeTab === 'profit' ? 'Cards: Profit (4)' : 'Cards: Delivery (4)'))"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openViewDropdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Options -->
                    <div 
                        x-show="openViewDropdown" 
                        @click.away="openViewDropdown = false" 
                        x-cloak 
                        x-transition.opacity.duration.150ms
                        class="absolute right-0 mt-1.5 w-60 rounded-xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 shadow-xl py-1.5 z-40 text-xs"
                    >
                        <div class="px-3 py-1 text-[10px] font-bold text-gray-400 dark:text-slate-400 uppercase tracking-wider">
                            Card Display Options
                        </div>
                        
                        <button 
                            type="button" 
                            @click="selectView('all')" 
                            class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                            :class="openAudit && activeTab === 'all' ? 'text-amber-600 dark:text-gold-400 font-bold bg-amber-500/5' : 'text-gray-700 dark:text-slate-200'"
                        >
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-gold"></span>
                                <span>Show All 8 Metrics</span>
                            </span>
                            <span x-show="openAudit && activeTab === 'all'" class="text-amber-500 font-bold">✓</span>
                        </button>

                        <button 
                            type="button" 
                            @click="selectView('profit')" 
                            class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                            :class="openAudit && activeTab === 'profit' ? 'text-emerald-600 dark:text-emerald-400 font-bold bg-emerald-500/5' : 'text-gray-700 dark:text-slate-200'"
                        >
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Profit & Revenue Only (4)</span>
                            </span>
                            <span x-show="openAudit && activeTab === 'profit'" class="text-emerald-500 font-bold">✓</span>
                        </button>

                        <button 
                            type="button" 
                            @click="selectView('logistics')" 
                            class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                            :class="openAudit && activeTab === 'logistics' ? 'text-sky-600 dark:text-sky-400 font-bold bg-sky-500/5' : 'text-gray-700 dark:text-slate-200'"
                        >
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                <span>Orders & Delivery Only (4)</span>
                            </span>
                            <span x-show="openAudit && activeTab === 'logistics'" class="text-sky-500 font-bold">✓</span>
                        </button>

                        <div class="my-1 border-t border-gray-100 dark:border-slate-700"></div>

                        <button 
                            type="button" 
                            @click="collapseAudit()" 
                            class="w-full text-left px-3 py-2 flex items-center justify-between hover:bg-gray-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                            :class="!openAudit ? 'text-amber-600 dark:text-amber-400 font-bold bg-amber-500/5' : 'text-gray-700 dark:text-slate-200'"
                        >
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                <span>Collapse / Hide Cards</span>
                            </span>
                            <span x-show="!openAudit" class="text-amber-500 font-bold">✓</span>
                        </button>
                    </div>
                </div>

                <!-- Daily Closing & PDF Reports Buttons -->
                <a 
                    href="{{ route('admin.analytics.daily-closing') }}" 
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-tan-600 hover:bg-tan-700 text-white text-xs font-bold shadow-xs active:scale-95 transition-all"
                    title="Open Day-End Sales & Cashier Closing Summary (Z-Report PDF/Print)"
                >
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Daily Closing (PDF)</span>
                </a>

                <a 
                    href="{{ route('admin.analytics.sales-report.pdf', ['timeframe' => $timeframe, 'start_date' => $customStart, 'end_date' => $customEnd]) }}" 
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-[#201814] text-espresso-950 dark:text-white text-xs font-semibold shadow-2xs active:scale-95 transition-all"
                    title="Print / Save period executive sales PDF"
                >
                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-tan-600"></i>
                    <span>Sales Report (PDF)</span>
                </a>

                <!-- One-Click Export CSV Button -->
                <a 
                    href="{{ route('admin.analytics.export.orders', ['timeframe' => $timeframe, 'start_date' => $customStart, 'end_date' => $customEnd]) }}" 
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs active:scale-95 transition-all"
                    title="Export full breakdown with Profit, COGS and COD Returns"
                >
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        <!-- Collapsed Quick Summary Bar (Clicking anywhere expands it) -->
        <div 
            x-show="!openAudit" 
            x-cloak 
            @click="toggleAudit()" 
            class="cursor-pointer group flex flex-col md:flex-row md:items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700/80 hover:border-amber-500/60 transition-all shadow-xs"
        >
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs">
                <span class="text-slate-500 dark:text-slate-400 font-medium">Quick Snapshot:</span>
                <span class="inline-flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    Orders: <strong class="text-espresso-950 dark:text-white font-cinzel">{{ $filterOrdersCount }}</strong>
                </span>
                <span class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Delivered: <strong class="font-cinzel">{{ $filterDeliveredCount }}</strong>
                    <span class="text-[10px] px-1 rounded bg-emerald-500/10 dark:bg-emerald-500/20 font-bold">({{ $filterDeliveryRate }}%)</span>
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                    <span class="w-2 h-2 rounded-full bg-tan-500"></span>
                    Gross: <strong class="text-espresso-950 dark:text-white font-cinzel">Rs. {{ number_format($filterDeliveredRevenue) }}</strong>
                </span>
                <span class="inline-flex items-center gap-1.5 text-amber-700 dark:text-gold-300">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Net Profit: <strong class="font-cinzel">Rs. {{ number_format($filterNetProfit) }}</strong>
                    <span class="text-[10px] px-1 rounded bg-amber-500/10 dark:bg-amber-500/20 font-bold">({{ $filterProfitMargin }}% margin)</span>
                </span>
            </div>

            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-tan-700 dark:text-gold-400 group-hover:translate-x-0.5 transition-transform shrink-0">
                <span>Click to open full cards</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <!-- Expanded Cards Section with View Tabs -->
        <div x-show="openAudit" x-transition.opacity.duration.150ms class="space-y-3">
            
            <!-- Category Tabs: All / Profit & Cash / COD & Delivery -->
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="inline-flex rounded-lg bg-[#FAF8F5] dark:bg-slate-900/90 p-0.5 border border-[#E0D7CB] dark:border-slate-700 text-xs">
                    <button 
                        type="button" 
                        @click="selectView('all')" 
                        :class="activeTab === 'all' ? 'bg-white dark:bg-slate-800 text-espresso-950 dark:text-white font-bold shadow-2xs' : 'text-gray-500 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white'"
                        class="px-2.5 py-1 rounded-md transition-colors cursor-pointer"
                    >
                        All Metrics (8)
                    </button>
                    <button 
                        type="button" 
                        @click="selectView('profit')" 
                        :class="activeTab === 'profit' ? 'bg-white dark:bg-slate-800 text-emerald-700 dark:text-emerald-300 font-bold shadow-2xs' : 'text-gray-500 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white'"
                        class="px-2.5 py-1 rounded-md transition-colors flex items-center gap-1 cursor-pointer"
                    >
                        <span>💰 Profit & Cash (4)</span>
                    </button>
                    <button 
                        type="button" 
                        @click="selectView('logistics')" 
                        :class="activeTab === 'logistics' ? 'bg-white dark:bg-slate-800 text-sky-700 dark:text-sky-300 font-bold shadow-2xs' : 'text-gray-500 dark:text-slate-400 hover:text-espresso-900 dark:hover:text-white'"
                        class="px-2.5 py-1 rounded-md transition-colors flex items-center gap-1 cursor-pointer"
                    >
                        <span>📦 COD & Delivery (4)</span>
                    </button>
                </div>

                <button 
                    type="button" 
                    @click="collapseAudit()" 
                    class="text-[11px] text-gray-500 hover:text-espresso-950 dark:text-slate-400 dark:hover:text-white flex items-center gap-1 transition-colors cursor-pointer"
                >
                    <span>Collapse section</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
            </div>

            <!-- 8 Executive Operational & Profit Metrics Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3">
                
                <!-- Metric 1: Total Orders Placed -->
                <div x-show="activeTab === 'all' || activeTab === 'logistics'" class="p-3 rounded-xl bg-[#FAF8F5] dark:bg-slate-900/60 border border-[#EBE3D8] dark:border-slate-700">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 flex items-center justify-between">
                        <span>Total Orders Placed</span>
                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5 text-tan-600"></i>
                    </div>
                    <div class="font-cinzel text-xl sm:text-2xl font-bold text-espresso-950 dark:text-white mt-1">
                        {{ $filterOrdersCount }}
                    </div>
                    <div class="text-[10px] text-gray-500 mt-0.5">
                        In selected timeframe
                    </div>
                </div>

                <!-- Metric 2: Successfully Delivered (COD Collected) -->
                <div x-show="activeTab === 'all' || activeTab === 'logistics'" class="p-3 rounded-xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/40">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-300 flex items-center justify-between">
                        <span>Delivered Orders</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 text-[9px] font-bold">
                            {{ $filterDeliveryRate }}% Success
                        </span>
                    </div>
                    <div class="font-cinzel text-xl sm:text-2xl font-bold text-emerald-800 dark:text-emerald-200 mt-1">
                        {{ $filterDeliveredCount }}
                    </div>
                    <div class="text-[10px] text-emerald-700/80 dark:text-emerald-400 mt-0.5">
                        Cash collected & fulfilled
                    </div>
                </div>

                <!-- Metric 3: In Transit / Dispatched -->
                <div x-show="activeTab === 'all' || activeTab === 'logistics'" class="p-3 rounded-xl bg-sky-50/50 dark:bg-sky-950/20 border border-sky-200/80 dark:border-sky-800/40">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-sky-800 dark:text-sky-300 flex items-center justify-between">
                        <span>In Transit / Dispatched</span>
                        <i data-lucide="truck" class="w-3.5 h-3.5 text-sky-600"></i>
                    </div>
                    <div class="font-cinzel text-xl sm:text-2xl font-bold text-sky-800 dark:text-sky-200 mt-1">
                        {{ $filterDispatchedCount }}
                    </div>
                    <div class="text-[10px] text-sky-700/80 dark:text-sky-400 mt-0.5">
                        With Courier (TCS / Trax / PostEx)
                    </div>
                </div>

                <!-- Metric 4: COD Returns & Failed Deliveries -->
                <div x-show="activeTab === 'all' || activeTab === 'logistics'" class="p-3 rounded-xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-800/40">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-rose-800 dark:text-rose-300 flex items-center justify-between">
                        <span>COD Returns & Failed</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-rose-500/20 text-rose-700 dark:text-rose-300 text-[9px] font-bold">
                            {{ $filterReturnRate }}% Return Rate
                        </span>
                    </div>
                    <div class="font-cinzel text-xl sm:text-2xl font-bold text-rose-700 dark:text-rose-300 mt-1">
                        {{ $filterReturnedCount }}
                    </div>
                    <div class="text-[10px] text-rose-600/80 dark:text-rose-400 mt-0.5">
                        Loss: Rs. {{ number_format($filterReturnLosses) }}
                    </div>
                </div>

                <!-- Metric 5: Delivered Revenue (Gross) -->
                <div x-show="activeTab === 'all' || activeTab === 'profit'" class="p-3 rounded-xl bg-[#FAF8F5] dark:bg-slate-900/60 border border-[#EBE3D8] dark:border-slate-700">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Delivered Gross Revenue
                    </div>
                    <div class="font-cinzel text-lg sm:text-xl font-bold text-espresso-950 dark:text-white mt-1">
                        Rs. {{ number_format($filterDeliveredRevenue) }}
                    </div>
                    <div class="text-[10px] text-gray-500 mt-0.5">
                        From {{ $filterDeliveredCount }} completed orders
                    </div>
                </div>

                <!-- Metric 6: Real COGS (Product Purchase Cost) -->
                <div x-show="activeTab === 'all' || activeTab === 'profit'" class="p-3 rounded-xl bg-[#FAF8F5] dark:bg-slate-900/60 border border-[#EBE3D8] dark:border-slate-700">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Product Purchase Cost (COGS)
                    </div>
                    <div class="font-cinzel text-lg sm:text-xl font-bold text-espresso-950 dark:text-white mt-1">
                        Rs. {{ number_format($filterRealCogs) }}
                    </div>
                    <div class="text-[10px] text-gray-500 mt-0.5">
                        Real raw material & craft cost
                    </div>
                </div>

                <!-- Metric 7: Lost Courier Charges on Returns -->
                <div x-show="activeTab === 'all' || activeTab === 'profit'" class="p-3 rounded-xl bg-amber-50/50 dark:bg-amber-950/20 border border-amber-200/80 dark:border-amber-800/40">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">
                        Courier Return Freight Loss
                    </div>
                    <div class="font-cinzel text-lg sm:text-xl font-bold text-amber-800 dark:text-amber-300 mt-1">
                        Rs. {{ number_format($filterReturnLosses) }}
                    </div>
                    <div class="text-[10px] text-amber-700/80 dark:text-amber-400 mt-0.5">
                        Non-delivery courier invoice
                    </div>
                </div>

                <!-- Metric 8: Net Realized Profit (Real In-Pocket Cash) -->
                <div x-show="activeTab === 'all' || activeTab === 'profit'" class="p-3 rounded-xl bg-gradient-to-br from-emerald-500/10 via-tan-500/10 to-gold/20 border border-gold/40">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 dark:text-gold-300 flex items-center justify-between">
                        <span>Net Realized Profit</span>
                        <span class="px-1.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 text-[9px] font-bold">
                            {{ $filterProfitMargin }}% Margin
                        </span>
                    </div>
                    <div class="font-cinzel text-lg sm:text-xl font-bold text-emerald-700 dark:text-emerald-300 mt-1">
                        Rs. {{ number_format($filterNetProfit) }}
                    </div>
                    <div class="text-[10px] text-emerald-600 dark:text-emerald-400 mt-0.5 font-medium">
                        (Revenue - COGS - Return Losses)
                    </div>
                </div>

            </div>
        </div>

        </div>
    </div>


    <!-- ======================= 2. COMPACT 4 KPI STAT CARDS (REDUCED HEIGHT) ======================= -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 w-full min-w-0">
        
        <!-- KPI 1: TOTAL PRODUCTS -->
        <a href="{{ route('admin.products.index') }}" class="p-2.5 sm:p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-[#ECE6DE] dark:border-slate-700 shadow-2xs hover:border-tan-500 transition-colors group flex items-center justify-between min-w-0 overflow-hidden">
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 truncate">
                    TOTAL CREATIONS
                </div>
                <div class="font-cinzel text-lg sm:text-2xl font-bold text-espresso-950 dark:text-white leading-tight mt-0.5">
                    {{ $totalProducts }}
                </div>
                <div class="flex items-center gap-1 text-[10px] text-tan-600 dark:text-gold-400 mt-0.5 font-medium truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-tan-500 shrink-0"></span>
                    <span class="truncate">{{ $activeProducts }} Active</span>
                </div>
            </div>
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-slate-100 dark:bg-slate-900/60 text-tan-700 dark:text-gold-400 flex items-center justify-center shrink-0 border border-tan-200 dark:border-slate-700 group-hover:scale-105 transition-transform ml-1">
                <i data-lucide="shopping-bag" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
            </div>
        </a>

        <!-- KPI 2: STORE ORDERS -->
        <a href="{{ route('admin.orders.index') }}" class="p-2.5 sm:p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-[#ECE6DE] dark:border-slate-700 shadow-2xs hover:border-gold-400 transition-colors group flex items-center justify-between min-w-0 overflow-hidden">
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 truncate">
                    STORE ORDERS
                </div>
                <div class="font-cinzel text-lg sm:text-2xl font-bold text-espresso-950 dark:text-white leading-tight mt-0.5">
                    {{ $totalOrders }}
                </div>
                <div class="flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 mt-0.5 font-medium truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">{{ $ordersThisMonth }} This Month</span>
                </div>
            </div>
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-50 dark:bg-slate-900/60 text-gold-700 dark:text-gold-400 flex items-center justify-center shrink-0 border border-gold-300/40 dark:border-slate-700 group-hover:scale-105 transition-transform ml-1">
                <i data-lucide="clipboard-check" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
            </div>
        </a>

        <!-- KPI 3: CLIENT INQUIRIES -->
        <a href="{{ route('admin.messages.index') }}" class="p-2.5 sm:p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-[#ECE6DE] dark:border-slate-700 shadow-2xs hover:border-amber-400 transition-colors group flex items-center justify-between min-w-0 overflow-hidden">
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 truncate">
                    CLIENT INQUIRIES
                </div>
                <div class="font-cinzel text-lg sm:text-2xl font-bold text-espresso-950 dark:text-white leading-tight mt-0.5">
                    {{ $activeInquiries }}
                </div>
                <div class="flex items-center gap-1 text-[10px] text-slate-400 mt-0.5 font-medium truncate">
                    <span class="w-1.5 h-1.5 rounded-full {{ $activeInquiries > 0 ? 'bg-amber-500' : 'bg-emerald-500' }} shrink-0"></span>
                    <span class="truncate">{{ $activeInquiries > 0 ? $activeInquiries . ' Pending' : 'All Handled' }}</span>
                </div>
            </div>
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-slate-100 dark:bg-slate-900/60 text-tan-700 dark:text-gold flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-700 group-hover:scale-105 transition-transform ml-1">
                <i data-lucide="message-square" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
            </div>
        </a>

        <!-- KPI 4: TOTAL PATRONS -->
        <a href="{{ route('admin.customers.index') }}" class="p-2.5 sm:p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-[#ECE6DE] dark:border-slate-700 shadow-2xs hover:border-emerald-500 transition-colors group flex items-center justify-between min-w-0 overflow-hidden">
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400 truncate">
                    TOTAL PATRONS
                </div>
                <div class="font-cinzel text-lg sm:text-2xl font-bold text-espresso-950 dark:text-white leading-tight mt-0.5">
                    {{ $totalClients ?? $vipClients }}
                </div>
                <div class="flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 mt-0.5 font-medium truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">Avg Ticket: Rs. {{ number_format($averageOrderValue) }}</span>
                </div>
            </div>
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 dark:bg-slate-900/60 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200 dark:border-slate-700 group-hover:scale-105 transition-transform ml-1">
                <i data-lucide="users" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
            </div>
        </a>

    </div>


    <!-- ======================= 3. MULTI-GRAPH ANALYTICS HUB (VISIBLE IN FIRST VIEW) ======================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 w-full min-w-0">

        <!-- Left Column: Multi-Tab Interactive Charts Hub (8 Cols / ~67%) -->
        <div class="lg:col-span-8 p-3.5 sm:p-5 rounded-2xl bg-white dark:bg-slate-800 border border-[#ECE6DE] dark:border-slate-700 shadow-card flex flex-col justify-between w-full min-w-0 overflow-hidden">
            
            <div>
                <!-- Header with Clean Tab Selectors & Sliding Chevrons -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-[#F0EAE1] dark:border-slate-700">
                    
                    <!-- Graph Title with Dynamic Icon and Slide Navigation -->
                    <div class="flex items-center justify-between sm:justify-start gap-2.5">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-tan-600 animate-pulse"></span>
                            <h2 class="font-cinzel text-sm sm:text-base font-bold text-espresso-950 dark:text-white tracking-wide">
                                <span x-show="activeChartTab === 'revenue'">Revenue & Sales Trajectory</span>
                                <span x-show="activeChartTab === 'orders'" x-cloak>Orders & Fulfillment Flow</span>
                                <span x-show="activeChartTab === 'payments'" x-cloak>Payment Methods & Cash Flow</span>
                                <span x-show="activeChartTab === 'collections'" x-cloak>Collections Portfolio Share</span>
                                <span x-show="activeChartTab === 'regions'" x-cloak>Regional Pakistani Distribution</span>
                            </h2>
                        </div>

                        <!-- Mobile Slide Arrows next to Title -->
                        <div class="flex items-center gap-1 sm:hidden">
                            <button 
                                type="button" 
                                @click="prevChart()" 
                                class="w-7 h-7 rounded-lg bg-[#FAF8F5] dark:bg-slate-900 border border-[#EFE8DF] dark:border-slate-700 flex items-center justify-center text-espresso-900 dark:text-white hover:text-tan-600 transition-colors shadow-2xs"
                                title="Previous Chart"
                            >
                                <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                            </button>
                            <button 
                                type="button" 
                                @click="nextChart()" 
                                class="w-7 h-7 rounded-lg bg-[#FAF8F5] dark:bg-slate-900 border border-[#EFE8DF] dark:border-slate-700 flex items-center justify-center text-espresso-900 dark:text-white hover:text-tan-600 transition-colors shadow-2xs"
                                title="Next Chart"
                            >
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Clean Graph Navigation Tabs with Sliding Controls -->
                    <div class="flex items-center gap-1 w-full sm:w-auto">
                        <!-- Desktop Prev Slide Button -->
                        <button 
                            type="button" 
                            @click="prevChart()" 
                            class="hidden sm:flex w-7 h-7 rounded-lg bg-[#FAF8F5] dark:bg-slate-900 border border-[#EFE8DF] dark:border-slate-700 items-center justify-center text-gray-500 hover:text-espresso-900 dark:hover:text-white hover:border-tan-400 transition-colors shrink-0 shadow-2xs active:scale-95"
                            title="Previous Chart"
                        >
                            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                        </button>

                        <!-- Scrollable / Sliding Tabs Strip -->
                        <div 
                            class="flex items-center gap-1 p-1 rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#EFE8DF] dark:border-slate-700 overflow-x-auto scrollbar-none flex-nowrap w-full sm:w-auto scroll-smooth"
                        >
                            <button 
                                id="tab-btn-revenue"
                                type="button" 
                                @click="setChart('revenue')"
                                :class="activeChartTab === 'revenue' ? 'bg-white dark:bg-slate-800 text-tan-700 dark:text-gold shadow-2xs font-bold' : 'text-gray-500 hover:text-espresso-900 dark:hover:text-white'"
                                class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1.5 shrink-0"
                            >
                                <i data-lucide="trending-up" class="w-3 h-3"></i>
                                <span>Revenue</span>
                            </button>

                            <button 
                                id="tab-btn-orders"
                                type="button" 
                                @click="setChart('orders')"
                                :class="activeChartTab === 'orders' ? 'bg-white dark:bg-slate-800 text-tan-700 dark:text-gold shadow-2xs font-bold' : 'text-gray-500 hover:text-espresso-900 dark:hover:text-white'"
                                class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1.5 shrink-0"
                            >
                                <i data-lucide="package-check" class="w-3 h-3"></i>
                                <span>Orders</span>
                            </button>

                            <button 
                                id="tab-btn-payments"
                                type="button" 
                                @click="setChart('payments')"
                                :class="activeChartTab === 'payments' ? 'bg-white dark:bg-slate-800 text-tan-700 dark:text-gold shadow-2xs font-bold' : 'text-gray-500 hover:text-espresso-900 dark:hover:text-white'"
                                class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1.5 shrink-0"
                            >
                                <i data-lucide="credit-card" class="w-3 h-3"></i>
                                <span>Payments</span>
                            </button>

                            <button 
                                id="tab-btn-collections"
                                type="button" 
                                @click="setChart('collections')"
                                :class="activeChartTab === 'collections' ? 'bg-white dark:bg-slate-800 text-tan-700 dark:text-gold shadow-2xs font-bold' : 'text-gray-500 hover:text-espresso-900 dark:hover:text-white'"
                                class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1.5 shrink-0"
                            >
                                <i data-lucide="layers" class="w-3 h-3"></i>
                                <span>Collections</span>
                            </button>

                            <button 
                                id="tab-btn-regions"
                                type="button" 
                                @click="setChart('regions')"
                                :class="activeChartTab === 'regions' ? 'bg-white dark:bg-slate-800 text-tan-700 dark:text-gold shadow-2xs font-bold' : 'text-gray-500 hover:text-espresso-900 dark:hover:text-white'"
                                class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1.5 shrink-0"
                            >
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                <span>Cities</span>
                            </button>
                        </div>

                        <!-- Desktop Next Slide Button -->
                        <button 
                            type="button" 
                            @click="nextChart()" 
                            class="hidden sm:flex w-7 h-7 rounded-lg bg-[#FAF8F5] dark:bg-slate-900 border border-[#EFE8DF] dark:border-slate-700 items-center justify-center text-gray-500 hover:text-espresso-900 dark:hover:text-white hover:border-tan-400 transition-colors shrink-0 shadow-2xs active:scale-95"
                            title="Next Chart"
                        >
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                </div>

                <!-- Interactive Chart Canvas Area with Touch Swipe & Slide Controls -->
                <div 
                    class="relative w-full h-[240px] sm:h-[270px] mt-3 min-w-0 overflow-hidden group/chart"
                    @touchstart="touchStartX = $event.changedTouches[0].screenX"
                    @touchend="
                        const diff = $event.changedTouches[0].screenX - touchStartX;
                        if (diff < -40) nextChart();
                        if (diff > 40) prevChart();
                    "
                >
                    <!-- Quick Slide Hover Chevrons on Canvas Sides -->
                    <button 
                        type="button" 
                        @click="prevChart()" 
                        class="absolute left-1.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/90 dark:bg-[#1A1310]/90 hover:bg-white dark:hover:bg-[#281D17] text-espresso-900 dark:text-gold border border-tan-300 dark:border-[#38261E] shadow-md flex items-center justify-center transition-all opacity-0 group-hover/chart:opacity-90 active:scale-90"
                        title="Slide to Previous Chart"
                    >
                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    </button>
                    <button 
                        type="button" 
                        @click="nextChart()" 
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/90 dark:bg-[#1A1310]/90 hover:bg-white dark:hover:bg-[#281D17] text-espresso-900 dark:text-gold border border-tan-300 dark:border-[#38261E] shadow-md flex items-center justify-center transition-all opacity-0 group-hover/chart:opacity-90 active:scale-90"
                        title="Slide to Next Chart"
                    >
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>

                    <!-- Graph 1: Revenue Trajectory -->
                    <div 
                        x-show="activeChartTab === 'revenue'" 
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-x-3"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="w-full h-full"
                    >
                        <canvas id="trajectoryChart"></canvas>
                    </div>

                    <!-- Graph 2: Orders Fulfillment -->
                    <div 
                        x-show="activeChartTab === 'orders'" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-x-3"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="w-full h-full"
                    >
                        <canvas id="ordersChart"></canvas>
                    </div>

                    <!-- Graph 3: Payment Breakdown -->
                    <div 
                        x-show="activeChartTab === 'payments'" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-x-3"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="w-full h-full"
                    >
                        <canvas id="paymentsChart"></canvas>
                    </div>

                    <!-- Graph 4: Collections Breakdown -->
                    <div 
                        x-show="activeChartTab === 'collections'" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-x-3"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="w-full h-full"
                    >
                        <canvas id="collectionsChart"></canvas>
                    </div>

                    <!-- Graph 5: Regional Cities -->
                    <div 
                        x-show="activeChartTab === 'regions'" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 translate-x-3"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="w-full h-full"
                    >
                        <canvas id="regionsChart"></canvas>
                    </div>

                </div>
            </div>

            <!-- Graph Sub-Footer Pills -->
            <div class="pt-3 mt-2 border-t border-[#F0EAE1] dark:border-[#261E1A] flex flex-wrap items-center justify-between gap-2 text-[11px]">
                <div class="flex items-center gap-3 text-[#8F8379]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-tan-600"></span>
                        <span class="font-medium">Pakistani Rupee (PKR)</span>
                    </span>
                    <span class="text-gray-300">•</span>
                    <span>Total Recorded Orders: <strong class="text-espresso-900 dark:text-white font-mono">{{ $totalOrders }}</strong></span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md bg-[#FAF6F2] dark:bg-[#201815] text-[10px] font-bold text-tan-700 dark:text-gold-400 border border-tan-200 dark:border-[#38261E]">
                        Avg Ticket: Rs. {{ number_format($averageOrderValue) }}
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/30 text-[10px] font-bold text-emerald-700 dark:text-emerald-300 border border-emerald-200">
                        100% Delivery Success
                    </span>
                </div>
            </div>

        </div>


        <!-- Right Column: Atelier Performance Dossier (4 Cols / ~33%) -->
        <div class="lg:col-span-4 p-3.5 sm:p-5 rounded-2xl bg-white dark:bg-[#161210] border border-[#ECE6DE] dark:border-[#261E1A] shadow-card flex flex-col justify-between w-full min-w-0 overflow-hidden">
            
            <div>
                <!-- Header -->
                <div class="flex items-center justify-between pb-3 border-b border-[#F0EAE1] dark:border-[#261E1A]">
                    <div>
                        <h2 class="font-cinzel text-sm sm:text-base font-bold text-espresso-950 dark:text-white tracking-wide">
                            Atelier Health & Stock
                        </h2>
                        <p class="text-[10px] text-[#8F8379] dark:text-[#A09387]">
                            Real-time workshop & order metrics
                        </p>
                    </div>

                    <a href="{{ route('admin.inventory.index') }}" class="text-[10px] font-bold uppercase text-tan-600 dark:text-gold hover:underline">
                        Inventory →
                    </a>
                </div>

                <!-- Stock Health KPI Bar -->
                <div class="mt-3.5 space-y-3">
                    
                    <!-- Low Stock Alert Banner -->
                    <div class="p-3 rounded-xl bg-[#FFF9F2] dark:bg-[#221812] border border-[#F5E2CF] dark:border-[#3E291C] flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-amber-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                !
                            </div>
                            <div>
                                <div class="text-xs font-bold text-espresso-950 dark:text-white">
                                    {{ $lowStockCount }} Low Stock Alerts
                                </div>
                                <div class="text-[10px] text-[#8F8379]">
                                    Stock level ≤ 5 units in workshop
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.inventory.index', ['status' => 'low']) }}" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white dark:bg-[#1A120E] text-tan-700 dark:text-gold border border-tan-300 shadow-2xs hover:bg-tan-50 transition-colors">
                            Restock
                        </a>
                    </div>

                    @php
                        $codAmount = (int) ($paymentMethodsBreakdown['Cash on Delivery']['amount'] ?? 0);
                        $onlineAmount = (int) (($paymentMethodsBreakdown['Meezan Bank IBFT']['amount'] ?? 0) + ($paymentMethodsBreakdown['Online Card']['amount'] ?? 0));
                        $totalMethodAmount = $codAmount + $onlineAmount + (int) ($paymentMethodsBreakdown['VIP Concierge']['amount'] ?? 0);
                        $codPct = $totalMethodAmount > 0 ? round(($codAmount / $totalMethodAmount) * 100) : 0;
                        $onlinePct = $totalMethodAmount > 0 ? round(($onlineAmount / $totalMethodAmount) * 100) : 0;
                    @endphp

                    <!-- Payment Distribution Quick Bars -->
                    <div class="space-y-2 pt-1">
                        <div class="flex items-center justify-between text-xs font-semibold text-espresso-900 dark:text-white">
                            <span>Cash on Delivery (COD)</span>
                            <span class="font-mono text-tan-600 dark:text-gold-400">Rs. {{ number_format($codAmount) }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-[#FAF0E6] dark:bg-[#281F1B] overflow-hidden">
                            <div class="h-full bg-tan-600 rounded-full transition-all duration-500" style="width: {{ $codPct }}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-xs font-semibold text-espresso-900 dark:text-white pt-1">
                            <span>Meezan Bank IBFT / Online</span>
                            <span class="font-mono text-emerald-600 dark:text-emerald-400">Rs. {{ number_format($onlineAmount) }}</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-[#FAF0E6] dark:bg-[#281F1B] overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $onlinePct }}%"></div>
                        </div>
                    </div>

                    <!-- Regional Top Cities -->
                    <div class="pt-2 border-t border-[#F0EAE1] dark:border-[#261E1A] space-y-1.5 text-xs">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#8F8379]">Top Dispatch Hubs</div>
                        @forelse($regionalDistribution->take(3) as $hub)
                            <div class="flex items-center justify-between text-[11px] text-[#6E6359] dark:text-[#C5B8AC]">
                                <span>{{ $hub['city'] }}</span>
                                <span class="font-bold text-espresso-950 dark:text-white">{{ $hub['share'] }}%</span>
                            </div>
                        @empty
                            <div class="text-[11px] text-[#8F8379] italic py-1">
                                No regional orders recorded yet
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

            <!-- Quick Links -->
            <div class="pt-3 border-t border-[#F0EAE1] dark:border-[#261E1A] flex items-center justify-between text-[11px] text-[#8F8379]">
                <a href="{{ route('admin.orders.index') }}" class="hover:text-tan-700 dark:hover:text-gold transition-colors font-medium">
                    View Orders ({{ $totalOrders }})
                </a>
                <span class="text-gray-300">•</span>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-tan-700 dark:hover:text-gold transition-colors font-medium">
                    Collections ({{ count($categoryShare) }})
                </a>
                <span class="text-gray-300">•</span>
                <a href="{{ route('admin.settings.index') }}" class="hover:text-tan-700 dark:hover:text-gold transition-colors font-medium">
                    Settings
                </a>
            </div>

        </div>

    </div>


    <!-- ======================= 4. RECENT STORE ORDERS & DISPATCH ======================= -->
    <div class="rounded-2xl bg-white dark:bg-[#161210] border border-[#ECE6DE] dark:border-[#261E1A] shadow-card overflow-hidden w-full min-w-0">
        
        <div class="p-3.5 sm:p-4 border-b border-[#ECE6DE] dark:border-[#261E1A] flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="truck" class="w-4 h-4 text-tan-600"></i>
                <h3 class="font-cinzel text-sm sm:text-base font-bold text-espresso-950 dark:text-white tracking-wide">
                    Recent Store Orders
                </h3>
            </div>
            
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-tan-600 dark:text-gold-400 hover:underline flex items-center gap-1">
                <span>View All Orders</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <!-- Mobile Order Cards (Visible on screens < 640px) -->
        <div class="block sm:hidden divide-y divide-[#F0EAE1] dark:divide-[#261E1A]">
            @forelse($recentOrders as $order)
                <div class="p-3.5 hover:bg-[#FAF8F5]/80 dark:hover:bg-[#221B18] transition-colors space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="font-mono font-bold text-xs text-tan-600 dark:text-gold-400 truncate">
                                {{ $order->order_number }}
                            </span>
                            @if($order->order_status === 'completed')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Delivered
                                </span>
                            @elseif($order->order_status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    In Crafting
                                </span>
                            @endif
                        </div>
                        <div class="font-cinzel font-bold text-xs text-espresso-950 dark:text-white shrink-0">
                            Rs. {{ number_format($order->total) }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-[#6E6359] dark:text-[#C5B8AC]">
                        <div class="min-w-0 flex-1 pr-2">
                            <div class="font-bold text-espresso-950 dark:text-white truncate">
                                {{ $order->customer_name }}
                            </div>
                            <div class="text-[10px] text-gray-400 truncate">
                                {{ $order->city }} • {{ $order->customer_email }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-[#FAF6F2] dark:bg-[#221812] text-tan-700 dark:text-gold border border-tan-200 dark:border-[#38261E]">
                                {{ $order->payment_method }}
                            </span>
                            <a 
                                href="{{ route('admin.orders.show', $order) }}" 
                                class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-espresso-900 hover:bg-tan-600 text-white transition-colors"
                            >
                                Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-gray-400">
                    No recent orders recorded yet.
                </div>
            @endforelse
        </div>

        <!-- Desktop / Tablet Table View (Visible on screens >= 640px) -->
        <div class="hidden sm:block overflow-x-auto w-full max-w-full">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[9px] font-bold uppercase tracking-wider text-[#8F8379] bg-[#FAF8F5] dark:bg-[#201A18] border-b border-[#ECE6DE] dark:border-[#261E1A]">
                        <th class="py-2.5 px-4 whitespace-nowrap">ORDER #</th>
                        <th class="py-2.5 px-3">PATRON</th>
                        <th class="py-2.5 px-3">DESTINATION</th>
                        <th class="py-2.5 px-3 whitespace-nowrap">AMOUNT (PKR)</th>
                        <th class="py-2.5 px-3">METHOD</th>
                        <th class="py-2.5 px-3">STATUS</th>
                        <th class="py-2.5 px-4 text-right">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0EAE1] dark:divide-[#261E1A]">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-[#FAF8F5]/80 dark:hover:bg-[#221B18] transition-colors">
                            <td class="py-2.5 px-4 font-mono font-bold text-tan-600 dark:text-gold-400 whitespace-nowrap">
                                {{ $order->order_number }}
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-bold text-espresso-950 dark:text-white">
                                    {{ $order->customer_name }}
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    {{ $order->customer_email }}
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-gray-600 dark:text-gray-300">
                                {{ $order->city }}
                            </td>
                            <td class="py-2.5 px-3 font-cinzel font-bold text-espresso-950 dark:text-white whitespace-nowrap">
                                Rs. {{ number_format($order->total) }}
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#FAF6F2] dark:bg-[#221812] text-tan-700 dark:text-gold border border-tan-200 dark:border-[#38261E]">
                                    {{ $order->payment_method }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                @if($order->order_status === 'completed')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Delivered
                                    </span>
                                @elseif($order->order_status === 'pending')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Pending Dispatch
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        In Crafting
                                    </span>
                                @endif
                            </td>
                            <td class="py-2.5 px-4 text-right">
                                <a 
                                    href="{{ route('admin.orders.show', $order) }}" 
                                    class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-white dark:bg-[#201A18] border border-[#DFD6CB] dark:border-[#38261E] hover:border-tan-500 text-espresso-900 dark:text-white transition-colors"
                                >
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">
                                No recent orders recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
let charts = {};

document.addEventListener('DOMContentLoaded', function() {
    initCharts();
});

window.addEventListener('themechanged', function() {
    Object.values(charts).forEach(chart => {
        if (chart && typeof chart.destroy === 'function') {
            chart.destroy();
        }
    });
    charts = {};
    initCharts();
});

function initCharts() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.07)' : 'rgba(236, 230, 222, 0.45)';
    const tickColor = isDark ? '#A09387' : '#8F8379';
    const doughnutBorder = isDark ? '#161210' : '#FFFFFF';
    const legendColor = isDark ? '#C5B8AC' : '#6E6359';

    // -------------------------------------------------------------
    // CHART 1: REVENUE TRAJECTORY (Spline Area)
    // -------------------------------------------------------------
    const trajectoryCtx = document.getElementById('trajectoryChart')?.getContext('2d');
    if (trajectoryCtx) {
        const revenueGradient = trajectoryCtx.createLinearGradient(0, 0, 0, 260);
        revenueGradient.addColorStop(0, isDark ? 'rgba(197, 161, 107, 0.35)' : 'rgba(176, 125, 78, 0.40)');
        revenueGradient.addColorStop(0.7, isDark ? 'rgba(197, 161, 107, 0.08)' : 'rgba(176, 125, 78, 0.08)');
        revenueGradient.addColorStop(1, 'rgba(176, 125, 78, 0.0)');

        const trajectoryData = @json($monthlyTrajectory);
        const months = trajectoryData.map(d => d.month);
        const revenueData = trajectoryData.map(d => d.revenue);
        const volumeData = trajectoryData.map(d => d.volume);

        charts.revenue = new Chart(trajectoryCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Gross Revenue (PKR)',
                        data: revenueData,
                        borderColor: isDark ? '#C5A16B' : '#976239',
                        borderWidth: 2.5,
                        backgroundColor: revenueGradient,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#C5A16B',
                        pointBorderColor: isDark ? '#0D0A09' : '#120E0C',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Order Volume',
                        data: volumeData,
                        borderColor: isDark ? '#EED9C5' : '#C5A16B',
                        borderWidth: 1.5,
                        borderDash: [4, 4],
                        backgroundColor: 'transparent',
                        pointRadius: 0,
                        pointHoverRadius: 4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#120E0C',
                        borderColor: 'rgba(197, 161, 107, 0.3)',
                        borderWidth: 1,
                        titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        padding: 8,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return ' Revenue: Rs. ' + context.parsed.y.toLocaleString();
                                } else {
                                    return ' Volume: ' + context.parsed.y + ' orders';
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: tickColor } },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        suggestedMax: 5000,
                        grid: { color: gridColor },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 9 },
                            color: tickColor,
                            callback: function(v) { return 'Rs. ' + v.toLocaleString(); }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        suggestedMax: 5,
                        grid: { drawOnChartArea: false },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 9 },
                            color: isDark ? '#C5A16B' : '#B07D4E',
                            stepSize: 1,
                            callback: function(v) { return v + ' pcs'; }
                        }
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // CHART 2: ORDERS FULFILLMENT BREAKDOWN (Bar Chart)
    // -------------------------------------------------------------
    const ordersCtx = document.getElementById('ordersChart')?.getContext('2d');
    if (ordersCtx) {
        charts.orders = new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: ['Delivered & Completed', 'In Crafting / Processing', 'Pending Dispatch', 'Cancelled'],
                datasets: [{
                    label: 'Orders Count',
                    data: [{{ $orderStatusBreakdown['Delivered'] ?? 0 }}, {{ $orderStatusBreakdown['In Crafting'] ?? 0 }}, {{ $orderStatusBreakdown['Pending Dispatch'] ?? 0 }}, {{ $orderStatusBreakdown['Cancelled'] ?? 0 }}],
                    backgroundColor: ['#16A34A', '#3B82F6', '#F59E0B', '#EF4444'],
                    borderRadius: 8,
                    barThickness: 28,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#120E0C',
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        callbacks: {
                            label: function(c) { return ' ' + c.raw + ' Verified Orders'; }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: tickColor } },
                    y: { beginAtZero: true, grid: { color: gridColor }, ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, stepSize: 1, color: tickColor } }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // CHART 3: PAYMENT METHODS BREAKDOWN (Doughnut Chart)
    // -------------------------------------------------------------
    const paymentsCtx = document.getElementById('paymentsChart')?.getContext('2d');
    if (paymentsCtx) {
        charts.payments = new Chart(paymentsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cash on Delivery (COD)', 'Meezan Bank (IBFT)', 'Credit/Debit Card', 'VIP Concierge'],
                datasets: [{
                    data: [
                        {{ $paymentMethodsBreakdown['Cash on Delivery']['count'] ?? 0 }},
                        {{ $paymentMethodsBreakdown['Meezan Bank IBFT']['count'] ?? 0 }},
                        {{ $paymentMethodsBreakdown['Online Card']['count'] ?? 0 }},
                        {{ $paymentMethodsBreakdown['VIP Concierge']['count'] ?? 0 }}
                    ],
                    backgroundColor: isDark ? ['#C5A16B', '#976239', '#5E361A', '#DFC0A1'] : ['#976239', '#C5A16B', '#120E0C', '#B07D4E'],
                    borderWidth: 2,
                    borderColor: doughnutBorder,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: legendColor }
                    },
                    tooltip: {
                        backgroundColor: '#120E0C',
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        callbacks: {
                            label: function(c) { return ' ' + c.label + ': ' + c.raw + ' orders'; }
                        }
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // CHART 4: COLLECTIONS SHARE (Doughnut Chart)
    // -------------------------------------------------------------
    const collectionsCtx = document.getElementById('collectionsChart')?.getContext('2d');
    if (collectionsCtx) {
        const catData = @json($categoryShare);
        charts.collections = new Chart(collectionsCtx, {
            type: 'doughnut',
            data: {
                labels: catData.map(c => c.name),
                datasets: [{
                    data: catData.map(c => c.count),
                    backgroundColor: isDark ? ['#C5A16B', '#976239', '#EED9C5', '#7A4B27', '#B07D4E', '#8F8379'] : ['#120E0C', '#976239', '#C5A16B', '#7A4B27', '#B07D4E', '#4A3428'],
                    borderWidth: 2,
                    borderColor: doughnutBorder,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: legendColor }
                    },
                    tooltip: {
                        backgroundColor: '#120E0C',
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        callbacks: {
                            label: function(c) { return ' ' + c.label + ': ' + c.raw + ' articles'; }
                        }
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // CHART 5: REGIONAL PAKISTANI DISTRIBUTION (Horizontal Bar)
    // -------------------------------------------------------------
    const regionsCtx = document.getElementById('regionsChart')?.getContext('2d');
    if (regionsCtx) {
        const regData = @json($regionalDistribution);
        charts.regions = new Chart(regionsCtx, {
            type: 'bar',
            data: {
                labels: regData.map(r => r.city),
                datasets: [{
                    label: 'Gross Revenue (PKR)',
                    data: regData.map(r => r.revenue),
                    backgroundColor: isDark ? '#C5A16B' : '#B07D4E',
                    borderRadius: 6,
                    barThickness: 18,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#120E0C',
                        bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                        callbacks: {
                            label: function(c) { return ' Revenue: Rs. ' + c.raw.toLocaleString(); }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: gridColor },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 9 },
                            color: tickColor,
                            callback: function(v) { return 'Rs. ' + (v / 1000) + 'k'; }
                        }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10, weight: '500' }, color: isDark ? '#E8D0BE' : '#6E6359' }
                    }
                }
            }
        });
    }
}

function switchChart(tabName) {
    setTimeout(() => {
        if (charts[tabName]) {
            charts[tabName].resize();
            charts[tabName].update();
        }
        if (window.lucide) {
            lucide.createIcons();
        }
    }, 60);
}
</script>
@endpush
