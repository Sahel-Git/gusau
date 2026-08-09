<?php

use App\Models\Page;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;
use Livewire\WithPagination;

new #[Layout('admin.layouts.app')] class extends Component {
    use WithPagination;

    public $title;
    public $slug;
    public $content;
    public $title_ha;
    public $content_ha;
    public $meta_title;
    public $meta_description;
    public $status = 'draft';
    
    public $originalSlug;
    public $slugWarning = false;
    public $isSystemPage = false;
    
    public $editingPageId = null;
    public $search = '';
    public $filterStatus = '';

    protected $systemSlugs = [
        'about-us', 'our-story', 'mission-vision', 'how-buying-works', 
        'how-selling-works', 'how-services-work', 'delivery-information', 
        'payment-information', 'terms-and-conditions', 'privacy-policy'
    ];

    public function updatedTitle($value)
    {
        // Only auto-generate slug if we are creating a new page and haven't manually modified the slug
        if (!$this->editingPageId && empty($this->slug)) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedSearch() { $this->resetPage(); }
    public function updatedFilterStatus() { $this->resetPage(); }

    public function initializeDefaultPages()
    {
        // Safe mechanism: Only seed if the pages table is entirely empty
        if (Page::count() === 0) {
            $defaultPages = [
                ['title' => 'About Us', 'slug' => 'about-us'],
                ['title' => 'Our Story', 'slug' => 'our-story'],
                ['title' => 'Mission & Vision', 'slug' => 'mission-vision'],
                ['title' => 'How Buying Works', 'slug' => 'how-buying-works'],
                ['title' => 'How Selling Works', 'slug' => 'how-selling-works'],
                ['title' => 'How Services Work', 'slug' => 'how-services-work'],
                ['title' => 'Delivery Information', 'slug' => 'delivery-information'],
                ['title' => 'Payment Information', 'slug' => 'payment-information'],
                ['title' => 'Terms & Conditions', 'slug' => 'terms-and-conditions'],
                ['title' => 'Privacy Policy', 'slug' => 'privacy-policy'],
            ];

            foreach ($defaultPages as $page) {
                Page::create([
                    'title' => $page['title'],
                    'slug' => $page['slug'],
                    'content' => 'Content coming soon...',
                    'status' => 'draft',
                ]);
            }
            
            if (function_exists('activity_log')) {
                activity_log('pages_seeded', "Seeded default system pages");
            }
            
            session()->flash('success', 'Default system pages initialized successfully.');
        }
    }

    public function with()
    {
        return [
            'pages' => Page::query()
                ->when($this->search, function($q) {
                    $q->where(function($inner) {
                        $inner->where('title', 'like', '%' . $this->search . '%')
                              ->orWhere('slug', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
                ->orderBy('title', 'asc')
                ->paginate(15),
        ];
    }

    public function store()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug',
            'content' => 'required|string',
            'title_ha' => 'nullable|string|max:255',
            'content_ha' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        Page::create([
            'title' => $this->title,
            'slug' => Str::slug($this->slug),
            'content' => $this->content,
            'title_ha' => $this->title_ha,
            'content_ha' => $this->content_ha,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'status' => $this->status,
        ]);

        if (function_exists('activity_log')) {
            activity_log('page_created', "Created page: {$this->title}");
        }

        $this->resetForm();
        session()->flash('success', 'Page created successfully.');
    }
    
    public function delete($id)
    {
        $page = Page::findOrFail($id);
        
        if (in_array($page->slug, $this->systemSlugs)) {
            session()->flash('error', 'System pages cannot be deleted.');
            return;
        }

        $pageTitle = $page->title;
        $page->delete();
        
        if (function_exists('activity_log')) {
            activity_log('page_deleted', "Deleted page: {$pageTitle}");
        }
        
        session()->flash('success', 'Page deleted successfully.');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        $this->editingPageId = $id;
        $this->title = $page->title;
        $this->slug = $page->slug;
        $this->originalSlug = $page->slug;
        $this->content = $page->content;
        $this->title_ha = $page->title_ha;
        $this->content_ha = $page->content_ha;
        $this->meta_title = $page->meta_title;
        $this->meta_description = $page->meta_description;
        $this->status = $page->status;
        $this->slugWarning = false;
        $this->isSystemPage = in_array($page->slug, $this->systemSlugs);

        $this->dispatch('open-page-modal');
    }

    public function update()
    {
        $page = Page::findOrFail($this->editingPageId);
        
        // Ensure system page slugs cannot be modified
        if ($this->isSystemPage && $this->slug !== $this->originalSlug) {
            $this->slug = $this->originalSlug;
            session()->flash('warning', 'System page slugs cannot be modified. Other changes were saved.');
        }

        $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required|string',
            'title_ha' => 'nullable|string|max:255',
            'content_ha' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        // Slug Change Safety for non-system pages
        if (!$this->isSystemPage && $this->slug !== $this->originalSlug && !$this->slugWarning) {
            $this->slugWarning = true;
            session()->flash('warning', 'Changing this slug may affect indexed URLs and SEO. Save again to confirm.');
            return;
        }

        $page->update([
            'title' => $this->title,
            'slug' => Str::slug($this->slug),
            'content' => $this->content,
            'title_ha' => $this->title_ha,
            'content_ha' => $this->content_ha,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'status' => $this->status,
        ]);

        if (function_exists('activity_log')) {
            activity_log('page_updated', "Updated page: {$page->title}");
            if ($this->slug !== $this->originalSlug) {
                activity_log('page_slug_changed', "Changed slug for {$page->title} from {$this->originalSlug} to {$this->slug}");
            }
        }

        $this->resetPage();
        $this->closeEditModal();
        if (!session()->has('warning')) {
            session()->flash('success', 'Page updated successfully.');
        }
    }

    public function closeEditModal()
    {
        $this->resetForm();
        $this->dispatch('close-page-modal');
    }

    public function cancelEdit()
    {
        $this->closeEditModal();
    }

    public function toggleStatus($id)
    {
        $page = Page::findOrFail($id);
        
        $page->update([
            'status' => $page->status === 'published' ? 'draft' : 'published'
        ]);

        if (function_exists('activity_log')) {
            activity_log('page_status_toggled', "Toggled status for {$page->title} to {$page->status}");
        }
    }

    public function regenerateSlug()
    {
        if (!$this->isSystemPage) {
            $this->slug = Str::slug($this->title);
        }
    }
    
    private function resetForm()
    {
        $this->reset([
            'editingPageId', 'title', 'slug', 'content', 'title_ha', 
            'content_ha', 'meta_title', 'meta_description', 'status', 
            'originalSlug', 'slugWarning', 'isSystemPage'
        ]);
        $this->resetErrorBag();
        $this->resetValidation();
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Pages Management</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage static pages for the CMS.</p>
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
        
        {{-- Create / Edit Page Form --}}
        <div class="lg:col-span-1 border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl p-6 shadow-sm h-min">
            <h2 class="text-lg font-bold mb-4">{{ $editingPageId ? 'Edit Page' : 'Add New Page' }}</h2>
            <form wire:submit.prevent="{{ $editingPageId ? 'update' : 'store' }}" class="space-y-4">
                
                <div>
                    <label class="block text-sm font-medium mb-1">Page Title</label>
                    <input type="text" wire:model.live="title" placeholder="e.g. About Us" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                    @error('title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select wire:model="status" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    @error('status') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Content (English)</label>
                    <textarea wire:model="content" rows="6" placeholder="Page content..." class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                    @error('content') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div x-data="{ hausaOpen: false }" class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                    <button type="button" @click="hausaOpen = !hausaOpen" class="flex justify-between items-center w-full px-4 py-2 bg-zinc-50 dark:bg-zinc-800/50 text-sm font-medium text-zinc-700 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span>Hausa Translation (Optional)</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': hausaOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="hausaOpen" class="p-4 space-y-4 bg-white dark:bg-zinc-900" style="display: none;">
                        <div>
                            <label class="block text-sm font-medium mb-1">Title (Hausa)</label>
                            <input type="text" wire:model="title_ha" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            @error('title_ha') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Content (Hausa)</label>
                            <textarea wire:model="content_ha" rows="6" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                            @error('content_ha') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div x-data="{ seoOpen: false }" class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                    <button type="button" @click="seoOpen = !seoOpen" class="flex justify-between items-center w-full px-4 py-2 bg-zinc-50 dark:bg-zinc-800/50 text-sm font-medium text-zinc-700 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span>SEO & URL Settings</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': seoOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="seoOpen" class="p-4 space-y-4 bg-white dark:bg-zinc-900" style="display: none;">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium">URL Slug</label>
                                @if(!$isSystemPage)
                                    <button type="button" wire:click="regenerateSlug" class="text-[10px] font-bold uppercase text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Regenerate</button>
                                @else
                                    <span class="text-[10px] font-bold uppercase text-amber-500">System Page</span>
                                @endif
                            </div>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-zinc-400 text-[10px] uppercase font-bold tracking-tight">/</span>
                                <input type="text" wire:model.live="slug" class="w-full pl-6 rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm @if($isSystemPage) bg-zinc-100 dark:bg-zinc-800/50 text-zinc-500 cursor-not-allowed @endif" @if($isSystemPage) disabled @endif>
                            </div>
                            @error('slug') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            
                            @if($slugWarning && !$isSystemPage)
                                <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 rounded text-[10px] text-amber-700 dark:text-amber-400 font-bold uppercase tracking-tight">
                                    ⚠️ Changing this slug may affect indexed URLs and SEO.
                                </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Meta Title</label>
                            <input type="text" wire:model.live="meta_title" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            @error('meta_title') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Meta Description</label>
                            <textarea wire:model.live="meta_description" rows="2" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                            @error('meta_description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-2">
                    @if($editingPageId)
                        <button type="button" wire:click="cancelEdit" class="w-1/3 rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-900 dark:text-white px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Cancel
                        </button>
                        <button type="submit" class="w-2/3 rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Update Page
                        </button>
                    @else
                        <button type="submit" class="w-full rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Create Page
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Pages List --}}
        <div class="lg:col-span-2 flex flex-col gap-4">
            
            @if(\App\Models\Page::count() === 0)
                <div class="bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 rounded-2xl p-8 shadow-sm flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-sky-100 dark:bg-sky-500/20 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-sky-900 dark:text-sky-300 mb-2">Initialize System Pages</h3>
                    <p class="text-sm text-sky-700 dark:text-sky-400 mb-6 max-w-md">Your CMS is currently empty. Initialize the required default system pages to get started with content management.</p>
                    <button wire:click="initializeDefaultPages" class="rounded-xl bg-sky-600 hover:bg-sky-700 text-white px-6 py-3 font-bold shadow-sm transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Initialize Default Pages
                    </button>
                </div>
            @endif

            {{-- Search and Filters --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-white dark:bg-zinc-900 p-4 rounded-2xl border dark:border-zinc-800/50 shadow-sm">
                <div>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search pages..." class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                </div>
                <div>
                    <select wire:model.live="filterStatus" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm focus:ring-zinc-900 dark:focus:ring-white">
                        <option value="">All Statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>

            <div wire:key="pages-table-{{ now() }}" class="border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm flex flex-col h-min">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Page Information</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider sticky right-0 bg-zinc-50 dark:bg-zinc-900/50 z-10 shadow-[-12px_0_12px_-12px_rgba(0,0,0,0.1)]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                        @forelse($pages as $page)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900 dark:text-zinc-200 flex items-center gap-2">
                                        {{ $page->title }}
                                        @if(in_array($page->slug, $this->systemSlugs))
                                            <span class="px-1.5 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded text-[9px] uppercase font-bold tracking-tight text-zinc-500">System</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-zinc-500 mt-1">
                                        /{{ $page->slug }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($page->status === 'published')
                                        <button wire:click="toggleStatus({{ $page->id }})" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 uppercase tracking-wider border border-emerald-200/50 dark:border-emerald-500/20 hover:opacity-80 transition-opacity">
                                            Published
                                        </button>
                                    @else
                                        <button wire:click="toggleStatus({{ $page->id }})" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-zinc-100 text-zinc-800 dark:bg-zinc-500/10 dark:text-zinc-500 uppercase tracking-wider border border-zinc-200 dark:border-zinc-700 hover:opacity-80 transition-opacity">
                                            Draft
                                        </button>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3 sticky right-0 bg-white dark:bg-zinc-900 z-10 shadow-[-12px_0_12px_-12px_rgba(0,0,0,0.1)]">
                                    <button wire:click="edit({{ $page->id }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 font-medium transition-colors">
                                        Edit
                                    </button>
                                    @if(!in_array($page->slug, $this->systemSlugs))
                                        <button wire:confirm="Are you sure you want to delete this page?" wire:click="delete({{ $page->id }})" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 font-medium transition-colors">
                                            Delete
                                        </button>
                                    @else
                                        <span class="text-zinc-300 dark:text-zinc-700 font-medium cursor-not-allowed" title="System pages cannot be deleted">
                                            Delete
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <div class="text-zinc-400 dark:text-zinc-600 mb-2">
                                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <span class="text-zinc-500 dark:text-zinc-400 font-medium">No pages found.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($pages->hasPages())
                <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                    {{ $pages->links(data: ['scrollTo' => false]) }}
                </div>
            @endif
            </div>

        </div>
    </div>
</div>
