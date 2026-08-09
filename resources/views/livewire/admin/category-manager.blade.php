<?php

use App\Models\Category;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

new #[Layout('admin.layouts.app')] class extends Component {
    use WithFileUploads, WithPagination;

    public $name;
    public $image;
    public $description;
    public $parent_id = null;
    public $type = 'product';
    public $status = 'active';
    public $is_featured = false;
    public $icon;
    public $sort_order = 0;
    public $meta_title;
    public $meta_description;
    public $slug;
    public $originalSlug;
    public $slugWarning = false;
    public $namingWarning = '';
    
    public $editingCategoryId = null;
    public $selectedCategories = [];
    public $search = '';
    public $filterStatus = '';
    public $filterType = '';
    public $filterFeatured = '';
    public $filterTrash = ''; // empty = Active, 'trashed', 'all'

    public function updatedName($value) { $this->checkNamingSafeguard(); }
    public function updatedType($value) { $this->checkNamingSafeguard(); }

    protected function checkNamingSafeguard()
    {
        $this->namingWarning = '';
        if ($this->type === 'service' && $this->name) {
            $lowerName = Str::lower($this->name);
            if (Str::endsWith($lowerName, ' services')) {
                $baseName = trim(Str::replaceLast(' services', '', $lowerName));
                $exists = Category::where('type', 'product')->where('name', 'like', $baseName . '%')->exists();
                if ($exists) {
                    $this->namingWarning = "UX TIP: A product category for '{$baseName}' already exists. Instead of using '{$this->name}', consider intent-driven names like '{$baseName} Repair' or '{$baseName} Maintenance' to improve trust and discovery.";
                }
            }
        }
    }

    public function updatedSearch() { $this->resetPage(); }
    public function updatedFilterStatus() { $this->resetPage(); }
    public function updatedFilterType() { $this->resetPage(); }
    public function updatedFilterFeatured() { $this->resetPage(); }
    public function updatedFilterTrash() { $this->resetPage(); }

    public function with()
    {
        $query = Category::with('parent');

        if ($this->filterTrash === 'trashed') {
            $query->onlyTrashed();
        } elseif ($this->filterTrash === 'all') {
            $query->withTrashed();
        }

        $allCategories = $query
            ->withCount(['listings', 'children'])
            ->when($this->search, function($q) {
                $q->where(function($inner) {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterType, fn($q) => $q->where('type', $this->filterType))
            ->when($this->filterFeatured !== '', fn($q) => $q->where('is_featured', $this->filterFeatured))
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return [
            'productCategories' => $allCategories->where('type', 'product')->values(),
            'serviceCategories' => $allCategories->where('type', 'service')->values(),
            'legacyCategories' => $allCategories->whereNotIn('type', ['product', 'service'])->values(),
            'parentCategories' => Category::active()
                ->whereNull('parent_id')
                ->when($this->editingCategoryId, fn($q) => $q->where('id', '!=', $this->editingCategoryId))
                ->orderBy('name')
                ->get()
        ];
    }

    public function store()
    {
        $this->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:product,service',
        ]);

        if (Category::where('name', $this->name)->where('parent_id', $this->parent_id ?: null)->exists()) {
            session()->flash('error', 'A category with this name already exists under the chosen parent.');
            return;
        }

        if ($this->parent_id) {
            $parent = Category::find($this->parent_id);
            if ($parent && $parent->type !== $this->type) {
                session()->flash('error', "Category type ({$this->type}) must match parent type ({$parent->type}).");
                return;
            }
        }

        $this->validate([
            'status' => 'required|in:active,inactive',
            'is_featured' => 'boolean',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ]);

        $imagePath = $this->image
            ? $this->image->store('categories', 'public')
            : null;

        Category::create([
            'name' => $this->name,
            'slug' => $this->slug ?: Str::slug($this->name),
            'description' => $this->description,
            'image_path' => $imagePath,
            'parent_id' => $this->parent_id ?: null,
            'type' => $this->type,
            'status' => $this->status,
            'is_featured' => $this->is_featured ? true : false,
            'icon' => $this->icon,
            'sort_order' => $this->sort_order ?: 0,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ]);

        activity_log('category_created', "Created category: {$this->name}");

        $this->reset([
            'image', 'name', 'slug', 'description', 'parent_id', 'type', 'status', 'is_featured', 
            'icon', 'sort_order', 'meta_title', 'meta_description'
        ]);
        session()->flash('success', 'Category created successfully.');
    }
    
    public function delete($id)
    {
        $category = Category::withCount(['children', 'listings'])->findOrFail($id);
        
        if ($category->children_count > 0 || $category->listings_count > 0) {
            session()->flash('error', 'Cannot delete category. It contains subcategories or listings.');
            return;
        }

        $category->delete();
        activity_log('category_deleted', "Deleted category: {$category->name}");
        session()->flash('success', 'Category deleted.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->editingCategoryId = $id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->parent_id = $category->parent_id;
        $this->type = $category->type;
        $this->status = $category->status;
        $this->is_featured = $category->is_featured;
        $this->icon = $category->icon;
        $this->sort_order = $category->sort_order;
        $this->slug = $category->slug;
        $this->originalSlug = $category->slug;
        $this->slugWarning = false;
        $this->meta_title = $category->meta_title;
        $this->meta_description = $category->meta_description;

        $this->dispatch('open-category-modal');
    }

    public function update()
    {
        $category = Category::findOrFail($this->editingCategoryId);
        
        $this->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $category->id,
            'type' => 'required|in:product,service',
        ]);

        if (Category::where('name', $this->name)->where('parent_id', $this->parent_id ?: null)->where('id', '!=', $category->id)->exists()) {
            session()->flash('error', 'A category with this name already exists under the chosen parent.');
            return;
        }

        if ($this->parent_id) {
            $parent = Category::find($this->parent_id);
            if ($parent && $parent->type !== $this->type) {
                session()->flash('error', "Category type ({$this->type}) must match parent type ({$parent->type}).");
                return;
            }
        }
        
        if ($category->children()->where('type', '!=', $this->type)->exists()) {
             session()->flash('error', "Cannot change type to {$this->type} because it contains children of a different type.");
             return;
        }

        $this->validate([
            'status' => 'required|in:active,inactive',
            'is_featured' => 'boolean',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ]);

        // Slug Change Safety
        if ($this->slug !== $this->originalSlug && !$this->slugWarning) {
            $this->slugWarning = true;
            session()->flash('warning', 'Changing this slug may affect indexed URLs and SEO. Save again to confirm.');
            return;
        }

        // Parent Status Warning
        if ($this->status === 'inactive' && $category->children()->where('status', 'active')->exists()) {
            session()->flash('warning', 'Note: You are deactivating a parent category that still has active children.');
        }

        // Hierarchy Safety Check
        if ($this->parent_id) {
            if ($this->parent_id == $this->editingCategoryId) {
                session()->flash('error', 'Category cannot be its own parent.');
                return;
            }

            // Circular Nesting Detection
            $checkId = $this->parent_id;
            while ($checkId) {
                if ($checkId == $this->editingCategoryId) {
                    session()->flash('error', 'Hierarchy corruption: Circular nesting detected.');
                    return;
                }
                $parent = Category::withTrashed()->find($checkId);
                $checkId = $parent ? $parent->parent_id : null;
            }
        }

        $data = [
            'name' => $this->name,
            'slug' => $this->slug ?: Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id ?: null,
            'type' => $this->type,
            'status' => $this->status,
            'is_featured' => $this->is_featured ? true : false,
            'icon' => $this->icon,
            'sort_order' => $this->sort_order ?: 0,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];

        if ($this->image) {
            $oldImagePath = $category->image_path;
            $newImagePath = $this->image->store('categories', 'public');
            
            if ($newImagePath) {
                $data['image_path'] = $newImagePath;
                if ($oldImagePath) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }
        }

        $category->update($data);

        activity_log('category_updated', "Updated category: {$category->name}");
        if ($this->slug !== $this->originalSlug) {
            activity_log('category_slug_changed', "Changed slug for {$category->name} from {$this->originalSlug} to {$this->slug}");
        }

        $this->resetPage();
        $this->closeEditModal();
        session()->flash('success', 'Category updated successfully.');
    }

    public function closeEditModal()
    {
        $this->reset([
            'editingCategoryId', 'image', 'name', 'slug', 'description', 'parent_id', 
            'type', 'status', 'is_featured', 'icon', 'sort_order', 
            'meta_title', 'meta_description', 'originalSlug', 'slugWarning'
        ]);

        $this->resetErrorBag();
        $this->resetValidation();

        $this->dispatch('close-category-modal');
    }

    public function cancelEdit()
    {
        $this->closeEditModal();
    }

    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        
        // Parent Status Warning
        if ($category->status === 'active' && $category->children()->where('status', 'active')->exists()) {
            session()->flash('warning', 'Warning: Deactivating a parent category with active children.');
        }

        $category->update([
            'status' => $category->status === 'active' ? 'inactive' : 'active'
        ]);

        activity_log('category_status_toggled', "Toggled status for {$category->name} to {$category->status}");
    }

    public function toggleFeatured($id)
    {
        $category = Category::findOrFail($id);
        $category->update([
            'is_featured' => !$category->is_featured
        ]);

        activity_log('category_featured_toggled', "Toggled featured for {$category->name}");
    }

    public function restore($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        activity_log('category_restored', "Restored category: {$category->name}");
        session()->flash('success', 'Category restored successfully.');
    }

    public function regenerateSlug()
    {
        $this->slug = Str::slug($this->name);
    }

    public function moveUp($id)
    {
        $current = Category::findOrFail($id);
        $neighbor = Category::where('sort_order', '<', $current->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($neighbor) {
            \Illuminate\Support\Facades\DB::transaction(function() use ($current, $neighbor) {
                $oldOrder = $current->sort_order;
                $current->update(['sort_order' => $neighbor->sort_order]);
                $neighbor->update(['sort_order' => $oldOrder]);
            });
            activity_log('category_reordered', "Moved category {$current->name} up");
        }
    }

    public function moveDown($id)
    {
        $current = Category::findOrFail($id);
        $neighbor = Category::where('sort_order', '>', $current->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($neighbor) {
            \Illuminate\Support\Facades\DB::transaction(function() use ($current, $neighbor) {
                $oldOrder = $current->sort_order;
                $current->update(['sort_order' => $neighbor->sort_order]);
                $neighbor->update(['sort_order' => $oldOrder]);
            });
            activity_log('category_reordered', "Moved category {$current->name} down");
        }
    }

    public function bulkActivate()
    {
        $count = Category::whereIn('id', $this->selectedCategories)
            ->where('status', 'inactive')
            ->update(['status' => 'active']);
            
        if ($count > 0) {
            activity_log('category_bulk_activated', "Bulk activated {$count} categories");
            session()->flash('success', "{$count} categories activated.");
        }
        $this->reset('selectedCategories');
    }

    public function bulkDeactivate()
    {
        $count = Category::whereIn('id', $this->selectedCategories)
            ->where('status', 'active')
            ->update(['status' => 'inactive']);

        if ($count > 0) {
            activity_log('category_bulk_deactivated', "Bulk deactivated {$count} categories");
            session()->flash('success', "{$count} categories deactivated.");
        }
        $this->reset('selectedCategories');
    }

    public function bulkFeature()
    {
        $count = Category::whereIn('id', $this->selectedCategories)
            ->update(['is_featured' => true]);

        if ($count > 0) {
            activity_log('category_bulk_featured', "Bulk featured {$count} categories");
            session()->flash('success', "{$count} categories featured.");
        }
        $this->reset('selectedCategories');
    }

    public function bulkRestore()
    {
        $count = Category::onlyTrashed()
            ->whereIn('id', $this->selectedCategories)
            ->restore();

        if ($count > 0) {
            activity_log('category_bulk_restored', "Bulk restored {$count} categories");
            session()->flash('success', "{$count} categories restored.");
        }
        $this->reset('selectedCategories');
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Category Management</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage marketplace categories for vendor listings.</p>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20">
            {{ session('error') }}
        </div>
    @endif

    @if (session()->has('warning'))
        <div class="p-4 rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">
            {{ session('warning') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        
        {{-- Create Category Form --}}
        <div class="lg:col-span-1 border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl p-6 shadow-sm h-min">
            <h2 class="text-lg font-bold mb-4">Add New Category</h2>
            <form wire:submit.prevent="store" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Category Name</label>
                    <input type="text" name="name" wire:model.live="name" placeholder="e.g. Appliance Repair" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                    @if($namingWarning)
                        <div class="mt-2 p-3 bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 rounded-xl text-[11px] text-sky-700 dark:text-sky-400 font-medium leading-relaxed">
                            {{ $namingWarning }}
                        </div>
                    @endif
                    @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Parent Category</label>
                    <select wire:model="parent_id" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                        <option value="">None (Main Category)</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Type</label>
                        <select wire:model.live="type" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            <option value="product">Product</option>
                            <option value="service">Service</option>
                        </select>
                        @error('type') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select wire:model="status" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Category Image</label>
                    <input type="file" wire:model="image" accept="image/png,image/jpeg,image/webp" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200 dark:file:bg-zinc-700 dark:file:text-zinc-300">
                    @if ($image)
                        <div class="mt-3 rounded-xl overflow-hidden w-24 h-24 relative border border-zinc-200 dark:border-zinc-700">
                            <img src="{{ $image->temporaryUrl() }}" class="object-cover w-full h-full">
                        </div>
                    @endif
                    @error('image') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Icon (Optional)</label>
                    <input type="text" wire:model="icon" placeholder="heroicon-o-shopping-bag" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                    @error('icon') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Sort Order</label>
                    <input type="number" wire:model="sort_order" min="0" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                    @error('sort_order') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:checked:bg-zinc-100">
                        <span class="text-sm font-medium">Featured Category</span>
                    </label>
                    @error('is_featured') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" wire:model="description" rows="3" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div x-data="{ seoOpen: false }" class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                    <button type="button" @click="seoOpen = !seoOpen" class="flex justify-between items-center w-full px-4 py-2 bg-zinc-50 dark:bg-zinc-800/50 text-sm font-medium text-zinc-700 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span>SEO Settings</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': seoOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="seoOpen" class="p-4 space-y-4 bg-white dark:bg-zinc-900" style="display: none;">
                        <div>
                            <label class="block text-sm font-medium mb-1">Meta Title</label>
                            <input type="text" wire:model.live="meta_title" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            @error('meta_title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium">URL Slug</label>
                                <button type="button" wire:click="regenerateSlug" class="text-[10px] font-bold uppercase text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Regenerate</button>
                            </div>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-zinc-400 text-[10px] uppercase font-bold tracking-tight">/categories/</span>
                                <input type="text" wire:model.live="slug" class="w-full pl-24 rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            </div>
                            @error('slug') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            
                            @if($slugWarning)
                                <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 rounded text-[10px] text-amber-700 dark:text-amber-400 font-bold uppercase tracking-tight">
                                    ⚠️ Changing this slug may affect indexed URLs and SEO.
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Meta Description</label>
                            <textarea wire:model.live="meta_description" rows="2" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                            @error('meta_description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        {{-- Google Search Preview --}}
                        <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50 space-y-1 shadow-inner">
                            <p class="text-[9px] font-bold uppercase tracking-widest text-zinc-400 mb-2">Google Preview</p>
                            <div class="text-[11px] text-zinc-500 truncate">https://sahel.digimart/categories/<span x-text="$wire.slug || 'category-slug'"></span></div>
                            <div class="text-base text-blue-600 dark:text-blue-400 font-medium truncate hover:underline cursor-pointer" x-text="$wire.meta_title || $wire.name || 'Category Name'"></div>
                            <div class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2 leading-relaxed" x-text="$wire.meta_description || $wire.description || 'Enter a meta description to see how this category will appear in search results...'"></div>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Create Category
                </button>
            </form>
        </div>

        {{-- Categories List --}}
        <div class="lg:col-span-2 flex flex-col gap-4">
            
            {{-- Bulk Actions Bar --}}
            @if(count($selectedCategories) > 0)
                <div class="flex items-center gap-4 bg-zinc-900 dark:bg-white dark:text-zinc-900 text-white px-4 py-2.5 rounded-xl shadow-lg sticky top-4 z-20 transition-all">
                    <span class="text-xs font-bold uppercase tracking-widest">{{ count($selectedCategories) }} Selected</span>
                    <div class="h-4 w-px bg-zinc-700 dark:bg-zinc-200"></div>
                    <div class="flex items-center gap-4">
                        <button wire:click="bulkActivate" class="text-xs font-bold uppercase hover:text-emerald-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Activate</button>
                        <button wire:click="bulkDeactivate" class="text-xs font-bold uppercase hover:text-zinc-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Deactivate</button>
                        <button wire:click="bulkFeature" class="text-xs font-bold uppercase hover:text-amber-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Feature</button>
                        @if($filterTrash)
                            <button wire:click="bulkRestore" class="text-xs font-bold uppercase hover:text-blue-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Restore</button>
                        @endif
                    </div>
                    <button @click="$wire.set('selectedCategories', [])" class="ml-auto text-zinc-400 hover:text-white dark:hover:text-zinc-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif
            {{-- Search and Filters --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 bg-white dark:bg-zinc-900 p-4 rounded-2xl border dark:border-zinc-800/50 shadow-sm">
                <div class="sm:col-span-2 lg:col-span-1">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search categories..." class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                </div>
                <div>
                    <select wire:model.live="filterStatus" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div>
                    <select wire:model.live="filterType" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                        <option value="">All Types</option>
                        <option value="product">Products Only</option>
                        <option value="service">Services Only</option>
                    </select>
                </div>
                <div>
                    <select wire:model.live="filterFeatured" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                        <option value="">All Visibility</option>
                        <option value="1">Featured</option>
                        <option value="0">Standard</option>
                    </select>
                </div>
                <div>
                    <select wire:model.live="filterTrash" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                        <option value="">Active Categories</option>
                        <option value="trashed">Trashed Only</option>
                        <option value="all">All Categories</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                @php
                    $officialProductSlugs = [
                        'energy-generation', 'energy-storage', 'power-conversion', 'mounting-systems',
                        'electrical-components', 'lighting', 'water-solutions', 'monitoring', 'accessories'
                    ];
                    $officialServiceSlugs = [
                        'installation', 'maintenance', 'repairs', 'system-design', 'energy-audit',
                        'consultancy', 'cleaning', 'monitoring-service', 'inspection', 'training',
                        'commissioning', 'warranty-support'
                    ];

                    $solarProducts = $productCategories->filter(function($cat) use ($officialProductSlugs) {
                        $rootSlug = $cat->parent_id ? $cat->parent->slug : $cat->slug;
                        return in_array($rootSlug, $officialProductSlugs);
                    })->values();

                    $otherProducts = $productCategories->filter(function($cat) use ($officialProductSlugs) {
                        $rootSlug = $cat->parent_id ? $cat->parent->slug : $cat->slug;
                        return !in_array($rootSlug, $officialProductSlugs);
                    })->values();

                    $energyServices = $serviceCategories->filter(function($cat) use ($officialServiceSlugs) {
                        $rootSlug = $cat->parent_id ? $cat->parent->slug : $cat->slug;
                        return in_array($rootSlug, $officialServiceSlugs);
                    })->values();

                    $otherServices = $serviceCategories->filter(function($cat) use ($officialServiceSlugs) {
                        $rootSlug = $cat->parent_id ? $cat->parent->slug : $cat->slug;
                        return !in_array($rootSlug, $officialServiceSlugs);
                    })->values();

                    $otherCategories = collect()
                        ->merge($legacyCategories)
                        ->merge($otherProducts)
                        ->merge($otherServices)
                        ->sortBy('sort_order')
                        ->values();

                    $accordionGroups = [
                        ['title' => 'Solar Products', 'icon' => '☀️', 'items' => $solarProducts, 'open' => 'true', 'theme' => 'blue'],
                        ['title' => 'Energy Services', 'icon' => '🔧', 'items' => $energyServices, 'open' => 'true', 'theme' => 'emerald'],
                        ['title' => 'Other', 'icon' => '📁', 'items' => $otherCategories, 'open' => 'false', 'theme' => 'zinc']
                    ];
                @endphp

                @foreach($accordionGroups as $group)
                @if($group['items']->count() > 0 || $group['title'] !== 'Other')
                <div x-data="{ open: {{ $group['open'] }} }" class="border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm">
                    <button @click="open = !open" class="w-full flex items-center justify-between p-5 bg-zinc-50 dark:bg-zinc-900/50 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">{{ $group['icon'] }}</span>
                            <div class="text-left">
                                <h3 class="font-bold text-zinc-900 dark:text-white">{{ $group['title'] }}</h3>
                                <p class="text-xs text-zinc-500">{{ $group['items']->count() }} categories • {{ $group['items']->sum('listings_count') }} total listings</p>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-zinc-400 transform transition-transform" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" class="border-t border-zinc-200 dark:border-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-800" style="display: none;">
                        @forelse($group['items']->whereNull('parent_id') as $parent)
                            {{-- Parent Item --}}
                            <div class="p-4 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors {{ $parent->trashed() ? 'opacity-60' : '' }}">
                                <div class="flex items-center gap-4 w-full lg:w-auto">
                                    <input type="checkbox" wire:model.live="selectedCategories" value="{{ $parent->id }}" class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-900">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 font-bold text-zinc-900 dark:text-white">
                                            {{ $parent->name }}
                                            @if($parent->is_featured)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Featured</span>
                                            @endif
                                            @if($parent->status === 'active')
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Active</span>
                                            @else
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-400">Inactive</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-zinc-500">
                                            <span>{{ $parent->slug }}</span>
                                            <span>•</span>
                                            <span>{{ $parent->children_count }} children</span>
                                            <span>•</span>
                                            <span>{{ $parent->listings_count }} listings</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-between w-full lg:w-auto gap-4">
                                    <div class="flex items-center gap-1 text-zinc-400">
                                        <span class="text-xs">Order: {{ $parent->sort_order }}</span>
                                        <div class="flex flex-col ml-1">
                                            <button wire:click="moveUp({{ $parent->id }})" class="hover:text-zinc-900 dark:hover:text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg></button>
                                            <button wire:click="moveDown({{ $parent->id }})" class="hover:text-zinc-900 dark:hover:text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg></button>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 text-sm font-bold">
                                        @if($parent->trashed())
                                            <button wire:click="restore({{ $parent->id }})" class="text-emerald-600 hover:text-emerald-500">Restore</button>
                                        @else
                                            <button wire:click="edit({{ $parent->id }})" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                            <button wire:click="delete({{ $parent->id }})" wire:confirm="Delete this category?" class="text-red-600 hover:text-red-500">Delete</button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Child Items --}}
                            @foreach($group['items']->where('parent_id', $parent->id) as $child)
                                <div class="p-4 pl-12 lg:pl-16 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors relative {{ $child->trashed() ? 'opacity-60' : '' }}">
                                    <div class="absolute left-6 lg:left-8 top-0 bottom-0 w-px bg-zinc-200 dark:bg-zinc-800"></div>
                                    <div class="absolute left-6 lg:left-8 top-1/2 w-4 h-px bg-zinc-200 dark:bg-zinc-800"></div>
                                    
                                    <div class="flex items-center gap-4 w-full lg:w-auto relative z-10">
                                        <input type="checkbox" wire:model.live="selectedCategories" value="{{ $child->id }}" class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-900">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 font-medium text-zinc-800 dark:text-zinc-200">
                                                {{ $child->name }}
                                                @if($child->is_featured)
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Featured</span>
                                                @endif
                                                @if($child->status === 'inactive')
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-400">Inactive</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 mt-1 text-[11px] text-zinc-500">
                                                <span>{{ $child->slug }}</span>
                                                <span>•</span>
                                                <span>{{ $child->listings_count }} listings</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between w-full lg:w-auto gap-4 relative z-10">
                                        <div class="flex items-center gap-1 text-zinc-400">
                                            <span class="text-xs">Order: {{ $child->sort_order }}</span>
                                            <div class="flex flex-col ml-1">
                                                <button wire:click="moveUp({{ $child->id }})" class="hover:text-zinc-900 dark:hover:text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg></button>
                                                <button wire:click="moveDown({{ $child->id }})" class="hover:text-zinc-900 dark:hover:text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg></button>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm font-bold">
                                            @if($child->trashed())
                                                <button wire:click="restore({{ $child->id }})" class="text-emerald-600 hover:text-emerald-500">Restore</button>
                                            @else
                                                <button wire:click="edit({{ $child->id }})" class="text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                                <button wire:click="delete({{ $child->id }})" wire:confirm="Delete this category?" class="text-red-600 hover:text-red-500">Delete</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        @empty
                            <div class="p-8 text-center text-zinc-500 dark:text-zinc-400 text-sm">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-zinc-100 dark:bg-zinc-800 mb-3">
                                    <span class="text-2xl">{{ $group['icon'] }}</span>
                                </div>
                                <p>No categories found in this section.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                @endif
                @endforeach
            </div>

    {{-- Edit Category Modal --}}
    <div x-data="{ open: false }" 
         x-show="open"
         x-on:open-category-modal.window="open = true"
         x-on:close-category-modal.window="open = false"
         x-on:keydown.escape.window="$wire.closeEditModal()"
         wire:key="edit-category-modal"
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" 
         role="dialog" 
         aria-modal="true"
         style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-zinc-500/75 dark:bg-zinc-950/80 transition-opacity backdrop-blur-sm" aria-hidden="true" wire:click="closeEditModal"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="open"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white dark:bg-zinc-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border dark:border-zinc-800">
                    <div class="bg-white dark:bg-zinc-900 px-6 pt-6 pb-6">
                        <div class="flex justify-between items-center mb-8">
                            <div>
                                <h3 class="text-xl font-bold text-zinc-900 dark:text-white" id="modal-title">
                                    Edit Category
                                </h3>
                                <p class="text-sm text-zinc-500 mt-1">Update category details and marketplace settings.</p>
                            </div>
                            <button wire:click="closeEditModal" class="p-2 rounded-full hover:bg-zinc-100 dark:hover:bg-zinc-800 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="update" class="space-y-8">
                            {{-- Basic Info Section --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-1 h-4 bg-zinc-900 dark:bg-white rounded-full"></div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500">Basic Info</h4>
                                </div>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Category Name</label>
                                        <input type="text" wire:model="name" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Description</label>
                                        <textarea wire:model="description" rows="3" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white"></textarea>
                                        @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Hierarchy & Marketplace Section --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-1 h-4 bg-zinc-900 dark:bg-white rounded-full"></div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500">Hierarchy</h4>
                                    </div>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium mb-1">Parent Category</label>
                                            <select wire:model="parent_id" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                                                <option value="">None (Main Category)</option>
                                                @foreach($parentCategories as $parent)
                                                    <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('parent_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-1">Sort Order</label>
                                            <input type="number" wire:model="sort_order" min="0" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                                            @error('sort_order') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-1 h-4 bg-zinc-900 dark:bg-white rounded-full"></div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-500">Marketplace</h4>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium mb-1">Type</label>
                                                <select wire:model.live="type" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                                    <option value="product">Product</option>
                                                    <option value="service">Service</option>
                                                </select>
                                                @error('type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium mb-1">Status</label>
                                                <select wire:model.live="status" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                                @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="flex items-center">
                                            <label class="flex items-center space-x-3 cursor-pointer group">
                                                <div class="relative inline-flex items-center">
                                                    <input type="checkbox" wire:model="is_featured" class="sr-only peer">
                                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer dark:bg-zinc-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-zinc-600 peer-checked:bg-zinc-900 dark:peer-checked:bg-zinc-100"></div>
                                                </div>
                                                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Featured Category</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Assets & SEO --}}
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Icon (Optional)</label>
                                        <input type="text" wire:model="icon" placeholder="heroicon-o-tag" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                        @error('icon') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Update Image</label>
                                        <input type="file" wire:model="image" class="w-full text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200 dark:file:bg-zinc-800 dark:file:text-zinc-300">
                                        @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div x-data="{ seoExpanded: false }" class="border dark:border-zinc-800 rounded-2xl overflow-hidden">
                                    <button type="button" @click="seoExpanded = !seoExpanded" class="flex justify-between items-center w-full px-5 py-4 bg-zinc-50 dark:bg-zinc-800/30 text-xs font-bold text-zinc-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                            SEO SETTINGS
                                        </span>
                                        <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': seoExpanded}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </button>
                                    <div x-show="seoExpanded" x-collapse class="p-5 space-y-4 bg-white dark:bg-zinc-900">
                                        <div>
                                            <label class="block text-sm font-medium mb-1 text-zinc-600 dark:text-zinc-400">Meta Title</label>
                                            <input type="text" wire:model.live="meta_title" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                            @error('meta_title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-1 text-zinc-600 dark:text-zinc-400">Meta Description</label>
                                            <textarea wire:model.live="meta_description" rows="2" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                                            @error('meta_description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="button" wire:click="closeEditModal" class="flex-1 px-6 py-3 border border-zinc-200 dark:border-zinc-700 rounded-xl text-sm font-bold hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Discard Changes
                                </button>
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        wire:target="update"
                                        class="flex-1 px-6 py-3 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 rounded-xl text-sm font-bold shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <span wire:loading.remove wire:target="update">Update Category</span>
                                    <span wire:loading wire:target="update">Updating...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
