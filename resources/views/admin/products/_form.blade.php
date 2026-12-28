@php
    $isEdit = isset($product) && $product->exists;
    $existingColors = old('colors_json')
        ? json_decode(old('colors_json'), true)
        : ($isEdit && is_array($product->colors) ? $product->colors : []);
    if (!is_array($existingColors)) $existingColors = [];

    $existingSpecs = ($isEdit && is_array($product->specifications)) ? $product->specifications : [];
    $existingSizesRaw = old('spec_sizes', $existingSpecs['Sizes'] ?? '');
    $existingSizes = array_values(array_filter(array_map('trim', explode(',', $existingSizesRaw))));

    $existingAddons = old('addon_product_ids', ($isEdit && is_array($product->addon_product_ids)) ? $product->addon_product_ids : []);
    if (!is_array($existingAddons)) $existingAddons = [];

    $existingGallery = ($isEdit && is_array($product->gallery)) ? array_values(array_filter($product->gallery)) : [];

    $subcatsPayload = $subcategories->map(fn($s) => [
        'id' => $s->id,
        'category_id' => $s->category_id,
        'name' => $s->name,
    ])->values();
@endphp

<div
    x-data="{
        selectedCategory: '{{ old('category_id', $isEdit ? $product->category_id : ($categories->first()->id ?? '')) }}',
        selectedSubcategory: '{{ old('subcategory_id', $isEdit ? $product->subcategory_id : '') }}',
        allSubcategories: @js($subcatsPayload),
        get filteredSubcategories() {
            if (!this.selectedCategory) return [];
            return this.allSubcategories.filter(s => String(s.category_id) === String(this.selectedCategory));
        },
        coverPreview: '{{ $isEdit && $product->image ? asset(ltrim($product->image, '/')) : '' }}',
        existingGallery: @js($existingGallery),
        galleryPreviews: [],
        moveGallery(idx, dir) {
            const target = idx + dir;
            if (target < 0 || target >= this.existingGallery.length) return;
            const copy = [...this.existingGallery];
            const tmp = copy[idx];
            copy[idx] = copy[target];
            copy[target] = tmp;
            this.existingGallery = copy;
        },
        removeGallery(idx) {
            this.existingGallery.splice(idx, 1);
        },
        colors: @js($existingColors),
        newColorName: '',
        newColorHex: '#5C3317',
        sizes: @js($existingSizes),
        customSize: '',
        sizePresets: ['One Size', 'S', 'M', 'L', 'XL', '30″', '32″', '34″', '36″', '38″', '40″', '42″'],
        engravingEnabled: {{ old('has_engraving', $isEdit ? (int)$product->has_engraving : 0) ? 'true' : 'false' }},
        addonsEnabled: {{ old('has_addons', $isEdit ? (int)$product->has_addons : 0) ? 'true' : 'false' }},

        onCoverChange(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.coverPreview = URL.createObjectURL(file);
        },
        onGalleryChange(e) {
            this.galleryPreviews = Array.from(e.target.files).map(f => URL.createObjectURL(f));
        },
        addColor() {
            const name = this.newColorName.trim();
            if (!name) return;
            this.colors.push({ name, hex: this.newColorHex, image: '', preview: '' });
            this.newColorName = '';
        },
        onColorImageChange(idx, e) {
            const file = e.target.files[0];
            if (!file) return;
            this.colors[idx].preview = URL.createObjectURL(file);
        },
        removeColor(idx) {
            this.colors.splice(idx, 1);
        },
        toggleSize(sz) {
            const idx = this.sizes.indexOf(sz);
            if (idx > -1) this.sizes.splice(idx, 1);
            else this.sizes.push(sz);
        },
        addCustomSize() {
            const sz = this.customSize.trim();
            if (!sz || this.sizes.includes(sz)) return;
            this.sizes.push(sz);
            this.customSize = '';
        },
        validateBeforeSubmit(e) {
            const form = e.target;
            const name = form.querySelector('[name=name]')?.value.trim();
            const price = form.querySelector('[name=price]')?.value;
            const shortDesc = form.querySelector('[name=short_description]')?.value.trim();
            if (!name || !price || !shortDesc || !this.selectedCategory) {
                e.preventDefault();
                if (window.Swal) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Please fill all required fields (*)',
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true
                    });
                }
            }
        }
    }"
    class="space-y-6"
>
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50 text-xs text-rose-800 dark:text-rose-200">
            <div class="font-bold mb-1 flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                <span>Please fix the following errors:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        @submit="validateBeforeSubmit($event)"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <input type="hidden" name="colors_json" :value="JSON.stringify(colors)">
        <input type="hidden" name="spec_sizes" :value="sizes.join(', ')">

        <!-- ================= LEFT COLUMN (8 COLS) ================= -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. Basic Information -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="package" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Product Details</h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Product Name <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        required
                        value="{{ old('name', $isEdit ? $product->name : '') }}"
                        placeholder="e.g. Imperial Full-Grain Bifold Wallet"
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Short Summary <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="short_description"
                        required
                        maxlength="500"
                        value="{{ old('short_description', $isEdit ? $product->short_description : '') }}"
                        placeholder="Concise 1-line luxury highlight shown under the title"
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Full Description (Rich Text Editor)
                    </label>
                    <div class="rounded-xl overflow-hidden border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                        <div id="quill-description-editor" style="min-height: 180px;" class="text-sm text-slate-900 dark:text-white">{!! old('description', $isEdit ? $product->description : '') !!}</div>
                    </div>
                    <input type="hidden" name="description" id="description_hidden" value="{{ old('description', $isEdit ? $product->description : '') }}">
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const editorEl = document.getElementById('quill-description-editor');
                            const hiddenInput = document.getElementById('description_hidden');
                            if (editorEl && window.Quill) {
                                const quill = new Quill(editorEl, {
                                    theme: 'snow',
                                    placeholder: 'Describe craftsmanship, 100% full-grain hide, stitching, and everyday utility...',
                                    modules: {
                                        toolbar: [
                                            [{ header: [2, 3, false] }],
                                            ['bold', 'italic', 'underline'],
                                            [{ list: 'ordered' }, { list: 'bullet' }],
                                            ['clean']
                                        ]
                                    }
                                });
                                quill.on('text-change', function() {
                                    hiddenInput.value = quill.root.innerHTML;
                                });
                                const form = editorEl.closest('form');
                                if (form) {
                                    form.addEventListener('submit', function() {
                                        hiddenInput.value = quill.root.innerHTML;
                                    });
                                }
                            }
                        });
                    </script>
                </div>
            </div>

            <!-- 2. Product Media -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="image" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Product Media</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Cover Image -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Primary Cover Image @if(!$isEdit)<span class="text-rose-500">*</span>@endif
                        </label>
                        <label class="flex flex-col items-center justify-center h-44 rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 hover:border-[#108A68] transition-colors cursor-pointer overflow-hidden relative">
                            <template x-if="coverPreview">
                                <img :src="coverPreview" alt="Cover preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!coverPreview">
                                <div class="text-center p-4">
                                    <i data-lucide="upload-cloud" class="w-7 h-7 mx-auto text-[#108A68] mb-2"></i>
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 block">Click to upload cover photo</span>
                                    <span class="text-[11px] text-slate-400">JPG, PNG or WEBP (Max 5MB)</span>
                                </div>
                            </template>
                            <input type="file" name="image_file" accept="image/*" @change="onCoverChange($event)" class="hidden">
                        </label>
                    </div>

                    <!-- Gallery Images -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-2">
                            Gallery Photos (Optional — Hover &amp; Detail Views)
                        </label>
                        <label class="flex flex-col items-center justify-center h-44 rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 hover:border-[#108A68] transition-colors cursor-pointer p-4 text-center">
                            <i data-lucide="images" class="w-7 h-7 text-[#108A68] mb-2"></i>
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Select multiple gallery images</span>
                            <span class="text-[11px] text-slate-400 mt-0.5">2nd photo shows on product card hover</span>
                            <input type="file" name="gallery_files[]" accept="image/*" multiple @change="onGalleryChange($event)" class="hidden">
                        </label>
                    </div>
                </div>

                <!-- Hidden Gallery Order Sync -->
                <input type="hidden" name="gallery_raw" :value="existingGallery.join('\n')">

                <!-- Existing Saved Gallery Photos (Reorder Left/Right & Delete) -->
                <template x-if="existingGallery.length > 0">
                    <div class="pt-2 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Current Gallery Order (<span x-text="existingGallery.length"></span>)
                            </span>
                            <span class="text-[11px] text-slate-400">Use arrows to change display order on storefront</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                            <template x-for="(imgPath, gIdx) in existingGallery" :key="imgPath + '-' + gIdx">
                                <div class="relative rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 overflow-hidden group">
                                    <span class="absolute top-1.5 left-1.5 z-10 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-black/75 text-white" x-text="'#' + (gIdx + 1)"></span>
                                    <template x-if="/\.(mp4|webm|mov|ogg)(\?|$)|youtube\.com|youtu\.be/i.test(imgPath)">
                                        <div class="relative w-full h-24 bg-slate-950 flex items-center justify-center">
                                            <video :src="imgPath.startsWith('http') ? imgPath : ('/' + imgPath.replace(/^\/+/, ''))" muted class="w-full h-full object-cover opacity-75"></video>
                                            <span class="absolute px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold">▶ VIDEO</span>
                                        </div>
                                    </template>
                                    <template x-if="!/\.(mp4|webm|mov|ogg)(\?|$)|youtube\.com|youtu\.be/i.test(imgPath)">
                                        <img :src="imgPath.startsWith('http') ? imgPath : ('/' + imgPath.replace(/^\/+/, ''))" class="w-full h-24 object-cover">
                                    </template>
                                    <div class="flex items-center justify-between p-1.5 bg-white dark:bg-[#131920] border-t border-slate-200 dark:border-slate-700">
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="moveGallery(gIdx, -1)" :disabled="gIdx === 0" class="w-6 h-6 rounded-md border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 hover:bg-slate-100 disabled:opacity-30 cursor-pointer" title="Move Left">←</button>
                                            <button type="button" @click="moveGallery(gIdx, 1)" :disabled="gIdx === existingGallery.length - 1" class="w-6 h-6 rounded-md border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 hover:bg-slate-100 disabled:opacity-30 cursor-pointer" title="Move Right">→</button>
                                        </div>
                                        <button type="button" @click="removeGallery(gIdx)" class="w-6 h-6 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-600 hover:bg-rose-100 flex items-center justify-center text-xs font-bold cursor-pointer" title="Delete Photo">×</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Live New Gallery Previews -->
                <template x-if="galleryPreviews.length > 0">
                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <template x-for="(src, i) in galleryPreviews" :key="i">
                            <img :src="src" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                        </template>
                    </div>
                </template>

                <!-- Product Video (Optional — Upload MP4 or Paste Link) -->
                <div class="pt-4 border-t border-slate-100 dark:border-slate-700 space-y-3">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Product Video (Optional — MP4 Upload or Video URL)
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input
                                type="file"
                                name="video_file"
                                accept="video/mp4,video/webm,video/quicktime"
                                class="block w-full text-xs text-slate-700 dark:text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#108A68] file:text-white hover:file:bg-[#0D7356] cursor-pointer p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900"
                            >
                            <span class="text-[11px] text-slate-400 mt-1 block">Upload MP4 / WEBM (Max 25MB)</span>
                        </div>
                        <div>
                            <input
                                type="text"
                                name="video_url"
                                value="{{ old('video_url', $isEdit ? $product->video_url : '') }}"
                                placeholder="Or paste MP4 / YouTube link"
                                class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]"
                            >
                            @if($isEdit && !empty($product->video_url))
                                <span class="text-[11px] text-emerald-600 font-medium mt-1 block">Video attached: {{ basename($product->video_url) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Product Variations (Colors & Sizes) -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-6">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="layers" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Product Variations</h2>
                </div>

                <!-- Color Variants -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Color Swatches
                    </label>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <input
                            type="color"
                            x-model="newColorHex"
                            class="w-10 h-10 rounded-xl border border-slate-300 cursor-pointer p-0.5 bg-white"
                            title="Pick color swatch"
                        >
                        <input
                            type="text"
                            x-model="newColorName"
                            @keydown.enter.prevent="addColor()"
                            placeholder="Color name (e.g. Cognac Brown, Jet Black)"
                            class="flex-1 min-w-[180px] px-3.5 py-2 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]"
                        >
                        <button
                            type="button"
                            @click="addColor()"
                            class="px-4 py-2 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Add Color</span>
                        </button>
                    </div>

                    <div class="space-y-2.5 pt-1" x-show="colors.length > 0">
                        <template x-for="(c, idx) in colors" :key="idx">
                            <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 p-3 rounded-xl bg-white dark:bg-[#131920] border border-slate-200 dark:border-slate-700/80 shadow-2xs hover:border-[#108A68]/50 transition-colors">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <!-- Photo Preview Tile -->
                                    <div class="relative w-12 h-12 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 shrink-0 flex items-center justify-center">
                                        <template x-if="c.preview || c.image">
                                            <img :src="c.preview || c.image" :alt="c.name" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!c.preview && !c.image">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                                        </template>
                                        <span class="absolute bottom-1 right-1 w-3 h-3 rounded-full border-2 border-white dark:border-slate-900 shadow-xs" :style="'background:' + (c.hex || '#4A2C2A')"></span>
                                    </div>

                                    <!-- Color Picker + Name Input -->
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <label class="relative w-7 h-7 rounded-full border-2 border-white dark:border-slate-700 shadow-xs ring-1 ring-slate-300 dark:ring-slate-600 cursor-pointer shrink-0 overflow-hidden" :style="'background:' + (c.hex || '#4A2C2A')" title="Change swatch color">
                                                <input type="color" x-model="c.hex" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer">
                                            </label>
                                            <input type="text" x-model="c.name" placeholder="Color name (e.g. Espresso)" class="w-full max-w-[200px] px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-[#108A68] transition-colors">
                                        </div>
                                        <div class="mt-1 flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full" :class="(c.preview || c.image) ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600'"></span>
                                            <span class="text-[11px]" :class="(c.preview || c.image) ? 'text-emerald-700 dark:text-emerald-400 font-medium' : 'text-slate-400'" x-text="(c.preview || c.image) ? 'Photo linked' : 'No photo yet'"></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2 shrink-0">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0E4B3B]/5 dark:bg-emerald-950/40 border border-[#108A68]/30 text-[11px] font-semibold text-[#0E4B3B] dark:text-emerald-300 hover:bg-[#108A68] hover:text-white cursor-pointer transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                        <span x-text="(c.preview || c.image) ? 'Change' : 'Upload Photo'"></span>
                                        <input type="file" :name="'color_images[' + idx + ']'" accept="image/*" @change="onColorImageChange(idx, $event)" class="hidden">
                                    </label>
                                    <button type="button" @click="removeColor(idx)" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 border border-transparent hover:border-rose-200 dark:hover:border-rose-800 cursor-pointer transition-colors" title="Delete variation">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Size Variants -->
                <div class="space-y-3 pt-2 border-t border-slate-100 dark:border-slate-700">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Available Sizes
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="preset in sizePresets" :key="preset">
                            <button
                                type="button"
                                @click="toggleSize(preset)"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-all cursor-pointer"
                                :class="sizes.includes(preset)
                                    ? 'bg-[#108A68] text-white border-[#108A68]'
                                    : 'bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-[#108A68]'"
                                x-text="preset"
                            ></button>
                        </template>
                    </div>
                    <div class="flex items-center gap-2 max-w-sm">
                        <input
                            type="text"
                            x-model="customSize"
                            @keydown.enter.prevent="addCustomSize()"
                            placeholder="Add custom size (e.g. 44″)"
                            class="flex-1 px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-[#108A68]"
                        >
                        <button
                            type="button"
                            @click="addCustomSize()"
                            class="px-3.5 py-2 rounded-xl border border-[#108A68] text-xs font-semibold text-[#108A68] hover:bg-emerald-50 cursor-pointer"
                        >
                            + Add
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4. Craft & Specifications -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="award" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Specifications</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Material</label>
                        <input type="text" name="spec_material" value="{{ old('spec_material', $existingSpecs['Material'] ?? '100% Pure Full-Grain Leather') }}" class="w-full px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Hardware</label>
                        <input type="text" name="spec_hardware" value="{{ old('spec_hardware', $existingSpecs['Hardware'] ?? 'Solid Antique Brass') }}" class="w-full px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Dimensions</label>
                        <input type="text" name="spec_dimensions" value="{{ old('spec_dimensions', $existingSpecs['Dimensions'] ?? '') }}" placeholder="e.g. 11.5 x 9.2 x 0.8 cm" class="w-full px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT COLUMN (4 COLS) ================= -->
        <div class="lg:col-span-4 space-y-6">

            <!-- 1. Category & Organization -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="folder-tree" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Organization</h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Category <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="category_id"
                        x-model="selectedCategory"
                        @change="selectedSubcategory = ''"
                        required
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white cursor-pointer"
                    >
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                        Subcategory
                    </label>
                    <select
                        name="subcategory_id"
                        x-model="selectedSubcategory"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white cursor-pointer"
                    >
                        <option value="">Select Subcategory</option>
                        <template x-for="sub in filteredSubcategories" :key="sub.id">
                            <option :value="sub.id" :selected="String(sub.id) === String(selectedSubcategory)" x-text="sub.name"></option>
                        </template>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $isEdit ? $product->sku : '') }}" placeholder="Auto" class="w-full px-3 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Status</label>
                        <select name="availability" class="w-full px-3 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white cursor-pointer">
                            <option value="in_stock" {{ old('availability', $isEdit ? $product->availability : 'in_stock') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="on_demand" {{ old('availability', $isEdit ? $product->availability : '') === 'on_demand' ? 'selected' : '' }}>Made to Order</option>
                            <option value="out_of_stock" {{ old('availability', $isEdit ? $product->availability : '') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-5 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                        <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $isEdit ? $product->is_bestseller : false) ? 'checked' : '' }} class="rounded border-slate-300 text-[#108A68]">
                        <span>Bestseller</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                        <input type="checkbox" name="is_new" value="1" {{ old('is_new', $isEdit ? $product->is_new : true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#108A68]">
                        <span>New Arrival</span>
                    </label>
                </div>
            </div>

            <!-- 2. Pricing & Inventory (PKR) -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="tag" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Pricing &amp; Stock (PKR)</h2>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Price (PKR) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="1" min="0" name="price" required value="{{ old('price', $isEdit ? $product->price : '') }}" placeholder="4950" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Compare-at (PKR)
                        </label>
                        <input type="number" step="1" min="0" name="original_price" value="{{ old('original_price', $isEdit ? $product->original_price : '') }}" placeholder="6500" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Stock Qty <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" min="0" name="stock_quantity" required value="{{ old('stock_quantity', $isEdit ? $product->stock_quantity : 15) }}" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Cost Price (PKR)
                        </label>
                        <input type="number" step="1" min="0" name="cost_price" value="{{ old('cost_price', $isEdit ? $product->cost_price : '') }}" placeholder="Optional" class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Allowed Payment Methods</label>
                    <select name="allowed_payment_methods" class="w-full px-3 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white cursor-pointer">
                        <option value="all" {{ old('allowed_payment_methods', $isEdit ? $product->allowed_payment_methods : 'all') === 'all' ? 'selected' : '' }}>All (Cash on Delivery + Bank / Raast)</option>
                        <option value="prepaid_only" {{ old('allowed_payment_methods', $isEdit ? $product->allowed_payment_methods : '') === 'prepaid_only' ? 'selected' : '' }}>Advance Payment Only (Bank / JazzCash)</option>
                        <option value="cod_only" {{ old('allowed_payment_methods', $isEdit ? $product->allowed_payment_methods : '') === 'cod_only' ? 'selected' : '' }}>Cash on Delivery Only</option>
                    </select>
                </div>
            </div>

            <!-- 3. Name Engraving & Personalization -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="pen-tool" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Name Engraving</h2>
                </div>

                <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-100">Enable Custom Name Engraving</span>
                    <input type="checkbox" name="has_engraving" value="1" x-model="engravingEnabled" class="rounded border-slate-300 text-[#108A68]">
                </label>

                <div x-show="engravingEnabled" x-cloak>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Engraving Fee (PKR)</label>
                    <input type="number" step="1" min="0" name="engraving_price" value="{{ old('engraving_price', $isEdit ? $product->engraving_price : '500') }}" class="w-full px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
            </div>

            <!-- 4. Pair With / Bundle Add-Ons -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-700">
                    <i data-lucide="layers" class="w-4 h-4 text-[#108A68]"></i>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Pair With (Bundle Offer)</h2>
                </div>

                <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-100">Enable "Pair With" Add-Ons</span>
                    <input type="checkbox" name="has_addons" value="1" x-model="addonsEnabled" class="rounded border-slate-300 text-[#108A68]">
                </label>

                <div x-show="addonsEnabled" x-cloak class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Bundle Discount (%)</label>
                        <input
                            type="number"
                            min="0"
                            max="80"
                            name="addon_discount_percent"
                            value="{{ old('addon_discount_percent', $isEdit ? ($product->addon_discount_percent ?? 15) : 15) }}"
                            class="w-full px-3.5 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"
                        >
                    </div>

                    @if(isset($allProducts) && $allProducts->isNotEmpty())
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Select Products to Pair</label>
                            <div class="max-h-44 overflow-y-auto space-y-1.5 p-2 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                                @foreach($allProducts as $pItem)
                                    @if(!$isEdit || $pItem->id !== $product->id)
                                        <label class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-white dark:hover:bg-white/5 cursor-pointer text-xs text-slate-700 dark:text-slate-200">
                                            <input
                                                type="checkbox"
                                                name="addon_product_ids[]"
                                                value="{{ $pItem->id }}"
                                                {{ in_array($pItem->id, $existingAddons) ? 'checked' : '' }}
                                                class="rounded border-slate-300 text-[#108A68]"
                                            >
                                            <span class="truncate flex-1">{{ $pItem->name }}</span>
                                            <span class="text-[11px] text-slate-400 shrink-0">PKR {{ number_format($pItem->price) }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('admin.products.index') }}"
                    class="flex-1 py-3 px-4 rounded-xl border border-slate-300 dark:border-slate-700 text-center text-xs uppercase tracking-wider font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="flex-[2] py-3 px-6 rounded-xl bg-[#108A68] hover:bg-[#0D7356] text-white text-xs uppercase tracking-[0.16em] font-semibold shadow-sm transition-all inline-flex items-center justify-center gap-2 cursor-pointer active:scale-[0.99]"
                >
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>{{ $isEdit ? 'Save Changes' : 'Publish Product' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
