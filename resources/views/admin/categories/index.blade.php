@extends('admin.layouts.app')

@section('title', 'Categories Management | By Zunash Atelier')

@section('content')

<div class="space-y-6" x-data="{
    activeView: (window.location.hash === '#add-category' || {{ $errors->any() ? 'true' : 'false' }}) ? 'form' : 'table',
    mode: 'create',
    editId: null,
    formAction: '{{ route('admin.categories.store') }}',
    name: '{{ old('name') }}',
    tagline: '{{ old('tagline') }}',
    sortOrder: '{{ old('sort_order', ($totalCategories ?? 0) + 1) }}',
    previewUrl: '',
    openCreate() {
        this.resetForm();
        this.activeView = 'form';
    },
    startEdit(cat) {
        this.mode = 'edit';
        this.editId = cat.id;
        this.formAction = '{{ url('admin/categories') }}/' + cat.id;
        this.name = cat.name || '';
        this.tagline = cat.tagline || '';
        this.sortOrder = cat.sort_order || 1;
        this.previewUrl = cat.image_url || '';
        if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        this.activeView = 'form';
    },
    resetForm() {
        this.mode = 'create';
        this.editId = null;
        this.formAction = '{{ route('admin.categories.store') }}';
        this.name = '';
        this.tagline = '';
        this.sortOrder = '{{ ($totalCategories ?? 0) + 1 }}';
        this.previewUrl = '';
        if (this.$refs.fileInput) this.$refs.fileInput.value = '';
    },
    backToTable() {
        this.resetForm();
        this.activeView = 'table';
        if (window.location.hash) history.replaceState(null, '', window.location.pathname + window.location.search);
    },
    onFileChange(e) {
        const file = e.target.files[0];
        if (file) {
            this.previewUrl = URL.createObjectURL(file);
        }
    }
}" @hashchange.window="activeView = (window.location.hash === '#add-category') ? 'form' : 'table'">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="font-cinzel text-2xl sm:text-3xl font-bold text-espresso-950 dark:text-white">
                Collection Categories
            </h1>
            <p class="text-xs text-[#8F8379] dark:text-[#A09387] mt-0.5">
                Create and manage your storefront categories. Banner image is required.
            </p>
        </div>
        <div class="flex items-center gap-2.5 self-start sm:self-center">
            <button
                type="button"
                x-show="activeView === 'table'"
                @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-espresso-900 hover:bg-tan-600 text-white font-semibold text-xs shadow-xs active:scale-95 transition-all cursor-pointer"
            >
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add New Category</span>
            </button>
            <button
                type="button"
                x-show="activeView === 'form'"
                x-cloak
                @click="backToTable()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white font-semibold text-xs hover:bg-slate-50 transition-all cursor-pointer"
            >
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Back to Categories</span>
            </button>
        </div>
    </div>

    <!-- Clean Inline Create / Edit Category Form (Shown ONLY in Form View) -->
    <div x-show="activeView === 'form'" x-cloak x-ref="categoryFormCard" class="bg-white dark:bg-slate-800 rounded-2xl border border-[#ECE6DE] dark:border-slate-700 shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-[#F0EAE1] dark:border-slate-700 flex items-center justify-between bg-[#FAF8F5] dark:bg-slate-900/50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-espresso-900 text-gold-400 flex items-center justify-center shadow-xs">
                    <i data-lucide="folder-plus" class="w-4 h-4" x-show="mode === 'create'"></i>
                    <i data-lucide="pencil" class="w-4 h-4" x-show="mode === 'edit'" x-cloak></i>
                </div>
                <div>
                    <h2 class="font-cinzel text-sm font-bold text-espresso-950 dark:text-white" x-text="mode === 'create' ? 'Add New Category' : 'Edit Category'"></h2>
                    <p class="text-[11px] text-[#8F8379] dark:text-[#A09387]" x-text="mode === 'create' ? 'Fill in the details and upload a banner image to publish.' : 'Update category details or replace its banner image.'"></p>
                </div>
            </div>
            <button
                type="button"
                x-show="mode === 'edit'"
                x-cloak
                @click="resetForm()"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-300 bg-white dark:bg-slate-800 border border-[#E0D7CB] dark:border-slate-600 hover:bg-gray-50 transition-colors cursor-pointer"
            >
                Cancel Edit
            </button>
        </div>

        <form :action="formAction" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5">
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

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Left 7 Cols: Title, Tagline, Sort Order -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-espresso-900 dark:text-gray-200 mb-1.5">
                                Category Title <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                x-model="name"
                                required
                                placeholder="e.g. Men, Women, Handbags"
                                class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#E0D7CB] dark:border-slate-700 text-espresso-950 dark:text-white placeholder-[#A89C91] focus:outline-hidden focus:border-tan-500 transition-colors"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-espresso-900 dark:text-gray-200 mb-1.5">
                                Display Order
                            </label>
                            <input
                                type="number"
                                name="sort_order"
                                x-model="sortOrder"
                                min="1"
                                max="999"
                                class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#E0D7CB] dark:border-slate-700 text-espresso-950 dark:text-white focus:outline-hidden focus:border-tan-500 transition-colors"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-espresso-900 dark:text-gray-200 mb-1.5">
                            Tagline / Description
                        </label>
                        <input
                            type="text"
                            name="tagline"
                            x-model="tagline"
                            placeholder="Brief luxury description of this collection..."
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#E0D7CB] dark:border-slate-700 text-espresso-950 dark:text-white placeholder-[#A89C91] focus:outline-hidden focus:border-tan-500 transition-colors"
                        >
                    </div>
                </div>

                <!-- Right 5 Cols: Required Banner Image Upload + Live Preview -->
                <div class="lg:col-span-5 space-y-3">
                    <label class="block text-xs font-semibold text-espresso-900 dark:text-gray-200">
                        Banner Image <span class="text-rose-600" x-show="mode === 'create'">*</span>
                        <span class="text-[11px] font-normal text-[#8F8379]" x-show="mode === 'edit'" x-cloak>(Optional when editing)</span>
                    </label>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-dashed border-[#D6C9B8] dark:border-slate-700">
                        <div class="w-16 h-16 rounded-xl bg-white dark:bg-slate-800 border border-[#E6DDD0] dark:border-slate-700 overflow-hidden shrink-0 flex items-center justify-center">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl">
                                <i data-lucide="image" class="w-6 h-6 text-[#B5A99D]"></i>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <input
                                type="file"
                                name="image_file"
                                x-ref="fileInput"
                                accept="image/*"
                                :required="mode === 'create'"
                                @change="onFileChange($event)"
                                class="block w-full text-xs text-espresso-900 dark:text-gray-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-espresso-900 file:text-white hover:file:bg-tan-600 file:cursor-pointer cursor-pointer"
                            >
                            <p class="text-[10.5px] text-[#8F8379] mt-1">JPG, PNG, WEBP up to 5MB.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#F0EAE1] dark:border-slate-700 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="resetForm()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                >
                    Reset
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-espresso-900 hover:bg-tan-600 text-white font-semibold text-xs shadow-sm active:scale-95 transition-all cursor-pointer"
                >
                    <i data-lucide="check" class="w-4 h-4 text-gold-400"></i>
                    <span x-text="mode === 'create' ? 'Create Category' : 'Update Category'"></span>
                </button>
            </div>
        </form>
    </div>

    <!-- Search & Sort Bar (Shown ONLY in Table View) -->
    <div x-show="activeView === 'table'" class="bg-white dark:bg-slate-800 rounded-2xl border border-[#ECE6DE] dark:border-slate-700 p-3.5 shadow-card">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-[#A89C91] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search category name, tagline, or slug..."
                    style="padding-left: 2.5rem !important;"
                    class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#E0D7CB] dark:border-slate-700 text-espresso-900 dark:text-white placeholder-[#A89C91] focus:outline-hidden focus:border-tan-500"
                >
            </div>
            <div class="flex items-center gap-2">
                <select name="sort" onchange="this.form.submit()" class="px-3 py-2 text-xs rounded-xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#E0D7CB] dark:border-slate-700 text-espresso-900 dark:text-white focus:outline-hidden focus:border-tan-500">
                    <option value="order" {{ request('sort', 'order') === 'order' ? 'selected' : '' }}>Display Order</option>
                    <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name (A–Z)</option>
                    <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name (Z–A)</option>
                    <option value="products_desc" {{ request('sort') === 'products_desc' ? 'selected' : '' }}>Most Products</option>
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Newest First</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-espresso-900 hover:bg-tan-600 text-white text-xs font-semibold transition-colors cursor-pointer">
                    Filter
                </button>
                @if(request('q') || request('sort'))
                    <a href="{{ route('admin.categories.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-500 hover:text-espresso-900 dark:hover:text-white">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Proper Clean Categories Table (Shown ONLY in Table View) -->
    <div x-show="activeView === 'table'" class="bg-white dark:bg-slate-800 rounded-2xl border border-[#ECE6DE] dark:border-slate-700 shadow-card overflow-hidden">
        @if($categories->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAF8F5] dark:bg-slate-900/70 border-b border-[#ECE6DE] dark:border-slate-700 text-[11px] uppercase tracking-wider text-[#8F8379] dark:text-[#A09387] font-semibold">
                            <th class="py-3.5 px-4">Banner</th>
                            <th class="py-3.5 px-4">Category</th>
                            <th class="py-3.5 px-4">Tagline</th>
                            <th class="py-3.5 px-4 text-center">Subcategories</th>
                            <th class="py-3.5 px-4 text-center">Products</th>
                            <th class="py-3.5 px-4 text-center">Order</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EAE1] dark:divide-slate-700/70 text-xs">
                        @foreach($categories as $category)
                            @php
                                $catImg = !empty($category->image) ? asset(ltrim($category->image, '/')) : null;
                                $catPayload = [
                                    'id' => $category->id,
                                    'name' => $category->name,
                                    'tagline' => $category->tagline ?? '',
                                    'sort_order' => $category->sort_order ?? 1,
                                    'image_url' => $catImg ?? '',
                                ];
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]/70 dark:hover:bg-slate-900/40 transition-colors">
                                <td class="py-3 px-4 w-20">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-[#E6DDD0] dark:border-slate-700 bg-[#FAF8F5] dark:bg-slate-900 flex items-center justify-center shrink-0">
                                        @if($catImg)
                                            <img src="{{ $catImg }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="image-off" class="w-4 h-4 text-[#B5A99D]"></i>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-sm text-espresso-950 dark:text-white">{{ $category->name }}</div>
                                    <div class="text-[11px] font-mono text-[#8F8379] dark:text-[#A09387]">/category/{{ $category->slug }}</div>
                                </td>
                                <td class="py-3 px-4 max-w-xs">
                                    <p class="text-xs text-[#6E6259] dark:text-gray-300 line-clamp-2">{{ $category->tagline ?: '—' }}</p>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F5] dark:bg-slate-900 border border-[#E6DDD0] dark:border-slate-700 text-espresso-900 dark:text-gray-200">
                                        {{ $category->subcategories_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <a href="{{ route('admin.products.index', ['category' => $category->slug]) }}" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/50 hover:underline">
                                        {{ $category->products_count ?? 0 }} {{ Str::plural('item', $category->products_count ?? 0) }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-xs text-[#8F8379]">
                                    #{{ $category->sort_order ?? 1 }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="startEdit({{ Js::from($catPayload) }})"
                                            class="p-2 rounded-lg text-espresso-800 dark:text-gray-200 hover:bg-amber-50 dark:hover:bg-slate-700 hover:text-tan-700 transition-colors cursor-pointer"
                                            title="Edit Category"
                                        >
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </button>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer"
                                                title="Delete Category"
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

            @if($categories->hasPages())
                <div class="px-5 py-3.5 border-t border-[#F0EAE1] dark:border-slate-700">
                    {{ $categories->links() }}
                </div>
            @endif
        @else
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-[#FAF8F5] dark:bg-slate-900 border border-[#ECE6DE] dark:border-slate-700 flex items-center justify-center mx-auto mb-3 text-[#A89C91]">
                    <i data-lucide="folder-open" class="w-5 h-5"></i>
                </div>
                <h3 class="font-semibold text-sm text-espresso-950 dark:text-white">No categories yet</h3>
                <p class="text-xs text-[#8F8379] mt-1">Use the form above to add your first category with a banner image.</p>
            </div>
        @endif
    </div>

</div>
@endsection
