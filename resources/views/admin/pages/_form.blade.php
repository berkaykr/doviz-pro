@once
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.tinymce) return;

                tinymce.remove('textarea.js-rich-editor');
                tinymce.init({
                    selector: 'textarea.js-rich-editor',
                    height: 320,
                    menubar: false,
                    branding: false,
                    plugins: 'lists link table code autoresize',
                    toolbar: 'undo redo | blocks | bold italic underline | forecolor backcolor | bullist numlist | alignleft aligncenter alignright | link table | code',
                    content_style: 'body { font-family: Open Sans, sans-serif; font-size: 14px; }',
                });
            });
        </script>
    @endpush
@endonce

<section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Slug</label>
            <input name="slug" value="{{ old('slug', $page->slug) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Sıra', 'Order') }}</label>
            <input name="sort_order" type="number" value="{{ old('sort_order', $page->sort_order ?? 0) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Başlık (TR)', 'Title (TR)') }}</label>
            <input name="title_tr" value="{{ old('title_tr', $page->title_tr) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Başlık (EN)', 'Title (EN)') }}</label>
            <input name="title_en" value="{{ old('title_en', $page->title_en) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Menü Konumu', 'Menu Position') }}</label>
            <select name="menu_position" class="w-full rounded-xl border-slate-300 text-sm">
                @php
                    $menuPosition = old('menu_position', $page->menu_position ?? 'header');
                @endphp
                <option value="header" @selected($menuPosition === 'header')>{{ localized_text('Üst Menü (Header)', 'Top Menu (Header)') }}</option>
                <option value="footer" @selected($menuPosition === 'footer')>{{ localized_text('Alt Menü (Footer)', 'Bottom Menu (Footer)') }}</option>
            </select>
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active ?? true)) class="rounded border-slate-300">
                {{ localized_text('Sayfa aktif', 'Page active') }}
            </label>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('İçerik (TR)', 'Content (TR)') }}</label>
            <textarea name="body_tr" rows="10" class="js-rich-editor w-full rounded-xl border-slate-300 text-sm">{{ old('body_tr', $page->body_tr) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('İçerik (EN)', 'Content (EN)') }}</label>
            <textarea name="body_en" rows="10" class="js-rich-editor w-full rounded-xl border-slate-300 text-sm">{{ old('body_en', $page->body_en) }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Meta Title (TR)</label>
            <input name="meta_title_tr" value="{{ old('meta_title_tr', $page->meta_title_tr) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Meta Title (EN)</label>
            <input name="meta_title_en" value="{{ old('meta_title_en', $page->meta_title_en) }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Meta Description (TR)</label>
            <textarea name="meta_description_tr" rows="4" class="w-full rounded-xl border-slate-300 text-sm">{{ old('meta_description_tr', $page->meta_description_tr) }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Meta Description (EN)</label>
            <textarea name="meta_description_en" rows="4" class="w-full rounded-xl border-slate-300 text-sm">{{ old('meta_description_en', $page->meta_description_en) }}</textarea>
        </div>
    </div>
</section>
