@extends('admin.layouts.app')

@section('title', 'Subcategories Management | By Zunash Atelier')

@section('content')

<div class="space-y-6" x-data="{
    activeView: (window.location.hash === '#add-subcategory' || {{ $errors->any() ? 'true' : 'false' }}) ? 'form' : 'table',
    mode: 'create',
    editId: null,
    formAction: '{{ route('admin.subcategories.store') }}',
    categoryId: '{{ old('category_id') }}',
    name: '{{ old('name') }}',
    description: '{{ old('description') }}',
    openCreate() {
        this.resetForm();
        this.activeView = 'form';
    },
    startEdit(sub) {
        this.mode = 'edit';
        this.editId = sub.id;
        this.formAction = '{{ url('admin/subcategories') }}/' + sub.id;
        this.categoryId = String(sub.category_id || '');
        this.name = sub.name || '';
        this.description = sub.description || '';
        this.activeView = 'form';
    },
    resetForm() {
        this.mode = 'create';
        this.editId = null;
        this.formAction = '{{ route('admin.subcategories.store') }}';
        this.categoryId = '';
        this.name = '';
        this.description = '';
    },
    backToTable() {
        this.resetForm();
        this.activeView = 'table';
        if (window.location.hash) history.replaceState(null, '', window.location.pathname + window.location.search);
    }
}" @hashchange.window="activeView = (window.location.hash === '#add-subcategory') ? 'form' : 'table'">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                Subcategories
            </h1>
            <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                Organize product lines under your parent categories.
            </p>
        </div>
        <div class="flex items-center gap-2.5 self-start sm:self-center">
            <button type="button" x-show="activeView === 'table'" @click="openCreate()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white font-semibold text-xs shadow-xs active:scale-95 transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add New Subcategory</span>
            </button>
            <button type="button" x-show="activeView === 'form'" x-cloak @click="backToTable()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white font-semibold text-xs hover:bg-slate-50 transition-all cursor-pointer">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Subcategories</span>
            </button>
        </div>
    </div>

    <!-- Clean Inline Create / Edit Subcategory Form (Shown ONLY in Form View) -->
    <div x-show="activeView === 'form'" x-cloak x-ref="subFormCard" class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50/70 dark:bg-slate-900/50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#108A68] text-white flex items-center justify-center shadow-xs">
                    <i data-lucide="plus" class="w-4 h-4" x-show="mode === 'create'"></i>
                    <i data-lucide="pencil" class="w-4 h-4" x-show="mode === 'edit'" x-cloak></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white" x-text="mode === 'create' ? 'Add New Subcategory' : 'Edit Subcategory'"></h2>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400" x-text="mode === 'create' ? 'Select a parent category and enter subcategory details.' : 'Update parent category or subcategory details.'"></p>
                </div>
            </div>
            <button
                type="button"
                x-show="mode === 'edit'"
                x-cloak
                @click="resetForm()"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-600 hover:bg-slate-50 transition-colors cursor-pointer"
            >
                Cancel Edit
            </button>
        </div>

        <form :action="formAction" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <template x-if="mode === 'edit'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300 space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Parent Category <span class="text-rose-600">*</span>
                    </label>
                    <select
                        name="category_id"
                        x-model="categoryId"
                        required
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#108A68]"
                    >
                        <option value="">Select Parent Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Subcategory Name <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        x-model="name"
                        required
                        placeholder="e.g. Wallets, Belts, Handbags"
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-hidden focus:border-[#108A68]"
                    >
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                        Short Description
                    </label>
                    <input
                        type="text"
                        name="description"
                        x-model="description"
                        placeholder="Brief description..."
                        class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-hidden focus:border-[#108A68]"
                    >
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-2.5">
                <button type="button" @click="resetForm()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                    Reset
                </button>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white font-semibold text-xs shadow-xs active:scale-95 transition-all cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span x-text="mode === 'create' ? 'Create Subcategory' : 'Update Subcategory'"></span>
                </button>
            </div>
        </form>
    </div>

    <!-- Search & Filter Bar (Shown ONLY in Table View) -->
    <div x-show="activeView === 'table'" class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-3.5 shadow-xs">
        <form action="{{ route('admin.subcategories.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search subcategory name or slug..."
                    style="padding-left: 2.5rem !important;"
                    class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-hidden focus:border-[#108A68]"
                >
            </div>
            <div class="flex items-center gap-2">
                <select name="category" onchange="this.form.submit()" class="px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-hidden focus:border-[#108A68]">
                    <option value="all">All Parent Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white text-xs font-semibold transition-colors cursor-pointer">
                    Filter
                </button>
                @if(request('q') || (request('category') && request('category') !== 'all'))
                    <a href="{{ route('admin.subcategories.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-900 dark:hover:text-white">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Proper Clean Subcategories Table (Shown ONLY in Table View) -->
    <div x-show="activeView === 'table'" class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xs overflow-hidden">
        @if($subcategories->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/70 border-b border-slate-200 dark:border-slate-700 text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-400 font-semibold">
                            <th class="py-3.5 px-4">Subcategory</th>
                            <th class="py-3.5 px-4">Parent Category</th>
                            <th class="py-3.5 px-4">Description</th>
                            <th class="py-3.5 px-4 text-center">Products</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70 text-xs">
                        @foreach($subcategories as $sub)
                            @php
                                $subPayload = [
                                    'id' => $sub->id,
                                    'category_id' => $sub->category_id,
                                    'name' => $sub->name,
                                    'description' => $sub->description ?? '',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-900/40 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-sm text-slate-900 dark:text-white">{{ $sub->name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ $sub->slug }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/40 text-[#0E4B3B] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/50">
                                        {{ $sub->category?->name ?? 'Unassigned' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 max-w-xs">
                                    <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2">{{ $sub->description ?: '—' }}</p>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-900 text-slate-800 dark:text-slate-200">
                                        {{ $sub->products_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="startEdit({{ Js::from($subPayload) }})"
                                            class="p-2 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-700 hover:text-[#108A68] transition-colors cursor-pointer"
                                            title="Edit Subcategory"
                                        >
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </button>
                                        <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Delete subcategory \'{{ addslashes($sub->name) }}\'?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer"
                                                title="Delete Subcategory"
                                            >
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($subcategories->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-700">
                    {{ $subcategories->links() }}
                </div>
            @endif
        @else
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto mb-3 text-slate-400">
                    <i data-lucide="git-branch" class="w-5 h-5"></i>
                </div>
                <h3 class="font-semibold text-sm text-slate-900 dark:text-white">No subcategories yet</h3>
                <p class="text-xs text-slate-500 mt-1">Use the form above to add your first subcategory.</p>
            </div>
        @endif
    </div>

</div>
@endsection
