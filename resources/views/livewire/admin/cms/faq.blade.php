<?php

use App\Models\FaqCategory;
use App\Models\Faq;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Str;
use Livewire\WithPagination;

new #[Layout('admin.layouts.app')] class extends Component {
    use WithPagination;

    public $activeTab = 'categories';
    
    // Category Properties
    public $editingCategoryId = null;
    public $category_name = '';
    public $category_name_ha = '';
    public $category_sort_order = 0;
    public $category_is_active = true;

    protected $systemCategorySlugs = [
        'buyers', 'vendors', 'services', 'payments', 'delivery'
    ];

    // FAQ Properties
    public $editingFaqId = null;
    public $faq_category_id = '';
    public $question = '';
    public $question_ha = '';
    public $answer = '';
    public $answer_ha = '';
    public $faq_sort_order = 0;
    public $faq_is_active = true;

    public function mount()
    {
        if (FaqCategory::count() > 0) {
            $this->activeTab = 'faqs';
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // --- Category Management ---
    
    public function initializeDefaultCategories()
    {
        if (FaqCategory::count() === 0) {
            $defaults = ['Buyers', 'Vendors', 'Services', 'Payments', 'Delivery'];
            foreach ($defaults as $index => $name) {
                FaqCategory::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
            if (function_exists('activity_log')) {
                activity_log('faq_categories_seeded', "Seeded default FAQ categories");
            }
            session()->flash('success', 'Default FAQ Categories initialized.');
            $this->activeTab = 'faqs';
        }
    }

    public function storeCategory()
    {
        $this->validate([
            'category_name' => 'required|string|max:255',
            'category_name_ha' => 'nullable|string|max:255',
            'category_sort_order' => 'required|integer|min:0',
        ]);

        FaqCategory::create([
            'name' => $this->category_name,
            'slug' => Str::slug($this->category_name),
            'name_ha' => $this->category_name_ha,
            'sort_order' => $this->category_sort_order,
            'is_active' => $this->category_is_active,
        ]);

        $this->resetCategoryForm();
        session()->flash('success', 'Category created successfully.');
    }

    public function editCategory($id)
    {
        $category = FaqCategory::findOrFail($id);
        $this->editingCategoryId = $category->id;
        $this->category_name = $category->name;
        $this->category_name_ha = $category->name_ha;
        $this->category_sort_order = $category->sort_order;
        $this->category_is_active = $category->is_active;
    }

    public function updateCategory()
    {
        $category = FaqCategory::findOrFail($this->editingCategoryId);

        $this->validate([
            'category_name' => 'required|string|max:255',
            'category_name_ha' => 'nullable|string|max:255',
            'category_sort_order' => 'required|integer|min:0',
        ]);

        // Note: Slug is strictly preserved and not exposed or editable.
        $category->update([
            'name' => $this->category_name,
            'name_ha' => $this->category_name_ha,
            'sort_order' => $this->category_sort_order,
            'is_active' => $this->category_is_active,
        ]);

        $this->resetCategoryForm();
        session()->flash('success', 'Category updated successfully.');
    }

    public function deleteCategory($id)
    {
        $category = FaqCategory::withCount('faqs')->findOrFail($id);
        
        if (in_array($category->slug, $this->systemCategorySlugs)) {
            session()->flash('error', 'System categories cannot be deleted.');
            return;
        }

        if ($category->faqs_count > 0) {
            session()->flash('error', 'Cannot delete category because it contains FAQs. Remove or reassign them first.');
            return;
        }

        $category->delete();
        session()->flash('success', 'Category deleted successfully.');
    }

    public function toggleCategoryStatus($id)
    {
        $category = FaqCategory::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);
    }

    private function resetCategoryForm()
    {
        $this->reset(['editingCategoryId', 'category_name', 'category_name_ha', 'category_sort_order']);
        $this->category_is_active = true;
        $this->resetValidation();
    }

    public function cancelCategoryEdit()
    {
        $this->resetCategoryForm();
    }

    // --- FAQ Management ---

    public function storeFaq()
    {
        $this->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string',
            'answer' => 'required|string',
            'question_ha' => 'nullable|string',
            'answer_ha' => 'nullable|string',
            'faq_sort_order' => 'required|integer|min:0',
        ]);

        Faq::create([
            'faq_category_id' => $this->faq_category_id,
            'question' => $this->question,
            'answer' => $this->answer,
            'question_ha' => $this->question_ha,
            'answer_ha' => $this->answer_ha,
            'sort_order' => $this->faq_sort_order,
            'is_active' => $this->faq_is_active,
        ]);

        $this->resetFaqForm();
        session()->flash('success', 'FAQ created successfully.');
    }

    public function editFaq($id)
    {
        $faq = Faq::findOrFail($id);
        $this->editingFaqId = $faq->id;
        $this->faq_category_id = $faq->faq_category_id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->question_ha = $faq->question_ha;
        $this->answer_ha = $faq->answer_ha;
        $this->faq_sort_order = $faq->sort_order;
        $this->faq_is_active = $faq->is_active;
    }

    public function updateFaq()
    {
        $faq = Faq::findOrFail($this->editingFaqId);

        $this->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string',
            'answer' => 'required|string',
            'question_ha' => 'nullable|string',
            'answer_ha' => 'nullable|string',
            'faq_sort_order' => 'required|integer|min:0',
        ]);

        $faq->update([
            'faq_category_id' => $this->faq_category_id,
            'question' => $this->question,
            'answer' => $this->answer,
            'question_ha' => $this->question_ha,
            'answer_ha' => $this->answer_ha,
            'sort_order' => $this->faq_sort_order,
            'is_active' => $this->faq_is_active,
        ]);

        $this->resetFaqForm();
        session()->flash('success', 'FAQ updated successfully.');
    }

    public function deleteFaq($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();
        session()->flash('success', 'FAQ deleted successfully.');
    }

    public function toggleFaqStatus($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->update(['is_active' => !$faq->is_active]);
    }

    private function resetFaqForm()
    {
        $this->reset(['editingFaqId', 'faq_category_id', 'question', 'answer', 'question_ha', 'answer_ha', 'faq_sort_order']);
        $this->faq_is_active = true;
        $this->resetValidation();
    }

    public function cancelFaqEdit()
    {
        $this->resetFaqForm();
    }

    public function with()
    {
        $categories = FaqCategory::withCount('faqs')->orderBy('sort_order')->get();
        
        $faqs = Faq::with('faqCategory')
            // Apply requested listing order: Category -> Sort Order -> Question
            ->join('faq_categories', 'faqs.faq_category_id', '=', 'faq_categories.id')
            ->orderBy('faq_categories.sort_order')
            ->orderBy('faqs.sort_order')
            ->orderBy('faqs.question')
            ->select('faqs.*')
            ->paginate(15);

        return [
            'categories' => $categories,
            'faqs' => $faqs,
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">FAQ Management</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage FAQs and their Categories.</p>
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

    <div class="flex gap-4 border-b border-zinc-200 dark:border-zinc-700 mb-2">
        <button wire:click="setActiveTab('categories')" class="pb-2 px-1 text-sm font-bold border-b-2 transition-colors {{ $activeTab === 'categories' ? 'border-zinc-900 text-zinc-900 dark:border-white dark:text-white' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Categories
        </button>
        <button wire:click="setActiveTab('faqs')" class="pb-2 px-1 text-sm font-bold border-b-2 transition-colors {{ $activeTab === 'faqs' ? 'border-zinc-900 text-zinc-900 dark:border-white dark:text-white' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            FAQs
        </button>
    </div>

    @if($activeTab === 'categories')
        {{-- ================= CATEGORIES TAB ================= --}}
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Category Form --}}
            <div class="lg:col-span-1 border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl p-6 shadow-sm h-min">
                <h2 class="text-lg font-bold mb-4">{{ $editingCategoryId ? 'Edit Category' : 'Add New Category' }}</h2>
                <form wire:submit.prevent="{{ $editingCategoryId ? 'updateCategory' : 'storeCategory' }}" class="space-y-4">
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Category Name</label>
                        <input type="text" wire:model="category_name" placeholder="e.g. Payments" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                        @error('category_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div x-data="{ hausaOpen: false }" class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                        <button type="button" @click="hausaOpen = !hausaOpen" class="flex justify-between items-center w-full px-4 py-2 bg-zinc-50 dark:bg-zinc-800/50 text-sm font-medium text-zinc-700 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <span>Hausa Name (Optional)</span>
                            <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': hausaOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="hausaOpen" class="p-4 bg-white dark:bg-zinc-900" style="display: none;">
                            <input type="text" wire:model="category_name_ha" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            @error('category_name_ha') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Sort Order</label>
                            <input type="number" wire:model="category_sort_order" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm" min="0">
                            @error('category_sort_order') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Status</label>
                            <select wire:model="category_is_active" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('category_is_active') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        @if($editingCategoryId)
                            <button type="button" wire:click="cancelCategoryEdit" class="w-1/3 rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-900 dark:text-white px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Cancel
                            </button>
                            <button type="submit" class="w-2/3 rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Update
                            </button>
                        @else
                            <button type="submit" class="w-full rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Create Category
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Categories List --}}
            <div class="lg:col-span-2 flex flex-col gap-4">
                @if(count($categories) === 0)
                    <div class="bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 rounded-2xl p-8 shadow-sm flex flex-col items-center justify-center text-center">
                        <h3 class="text-lg font-bold text-sky-900 dark:text-sky-300 mb-2">Initialize Categories</h3>
                        <p class="text-sm text-sky-700 dark:text-sky-400 mb-6 max-w-md">Your FAQ categories are empty. Initialize the required default categories to get started.</p>
                        <button wire:click="initializeDefaultCategories" class="rounded-xl bg-sky-600 hover:bg-sky-700 text-white px-6 py-3 font-bold shadow-sm transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Initialize Default FAQ Categories
                        </button>
                    </div>
                @endif

                <div class="border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm flex flex-col h-min">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                            <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                @forelse($categories as $category)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-zinc-900 dark:text-zinc-200 flex items-center gap-2">
                                                {{ $category->name }}
                                                @if(in_array($category->slug, $this->systemCategorySlugs))
                                                    <span class="px-1.5 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded text-[9px] uppercase font-bold tracking-tight text-zinc-500">System</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-zinc-500 mt-1">
                                                {{ $category->faqs_count }} {{ Str::plural('FAQ', $category->faqs_count) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button wire:click="toggleCategoryStatus({{ $category->id }})" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider transition-opacity hover:opacity-80 {{ $category->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-500/20' : 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/10 dark:text-zinc-500 border border-zinc-200 dark:border-zinc-700' }}">
                                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                            <button wire:click="editCategory({{ $category->id }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 font-medium transition-colors">Edit</button>
                                            @if(!in_array($category->slug, $this->systemCategorySlugs))
                                                <button wire:confirm="Are you sure you want to delete this category?" wire:click="deleteCategory({{ $category->id }})" class="text-red-600 dark:text-red-400 hover:text-red-900 font-medium transition-colors">Delete</button>
                                            @else
                                                <span class="text-zinc-300 dark:text-zinc-700 font-medium cursor-not-allowed">Delete</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-12 text-center text-zinc-500">No categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- ================= FAQS TAB ================= --}}
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- FAQ Form --}}
            <div class="lg:col-span-1 border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl p-6 shadow-sm h-min">
                <h2 class="text-lg font-bold mb-4">{{ $editingFaqId ? 'Edit FAQ' : 'Add New FAQ' }}</h2>
                <form wire:submit.prevent="{{ $editingFaqId ? 'updateFaq' : 'storeFaq' }}" class="space-y-4">
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Category</label>
                        <select wire:model="faq_category_id" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('faq_category_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Question (English)</label>
                        <textarea wire:model="question" rows="2" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                        @error('question') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Answer (English)</label>
                        <textarea wire:model="answer" rows="6" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                        @error('answer') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div x-data="{ hausaOpen: false }" class="border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden">
                        <button type="button" @click="hausaOpen = !hausaOpen" class="flex justify-between items-center w-full px-4 py-2 bg-zinc-50 dark:bg-zinc-800/50 text-sm font-medium text-zinc-700 dark:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <span>Hausa Translation (Optional)</span>
                            <svg class="w-4 h-4 transform transition-transform" :class="{'rotate-180': hausaOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="hausaOpen" class="p-4 space-y-4 bg-white dark:bg-zinc-900" style="display: none;">
                            <div>
                                <label class="block text-sm font-medium mb-1">Question (Hausa)</label>
                                <textarea wire:model="question_ha" rows="2" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                                @error('question_ha') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Answer (Hausa)</label>
                                <textarea wire:model="answer_ha" rows="6" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm"></textarea>
                                @error('answer_ha') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Sort Order</label>
                            <input type="number" wire:model="faq_sort_order" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm" min="0">
                            @error('faq_sort_order') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Status</label>
                            <select wire:model="faq_is_active" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 text-sm">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('faq_is_active') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        @if($editingFaqId)
                            <button type="button" wire:click="cancelFaqEdit" class="w-1/3 rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-900 dark:text-white px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Cancel
                            </button>
                            <button type="submit" class="w-2/3 rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Update
                            </button>
                        @else
                            <button type="submit" class="w-full rounded-lg bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 font-bold shadow-sm hover:scale-[1.02] transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                Create FAQ
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            {{-- FAQs List --}}
            <div class="lg:col-span-2 flex flex-col gap-4">
                <div class="border dark:border-zinc-800/50 bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm flex flex-col h-min">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                            <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">FAQ Information</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status & Order</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                                @forelse($faqs as $faq)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-zinc-900 dark:text-zinc-200 line-clamp-2">
                                                {{ $faq->question }}
                                            </div>
                                            <div class="text-xs text-zinc-500 mt-1 flex items-center gap-2">
                                                <span class="px-1.5 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded font-medium">{{ $faq->faqCategory->name }}</span>
                                                <span>•</span>
                                                <span>{{ $faq->created_at->format('M d, Y') }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col items-start gap-2">
                                                <button wire:click="toggleFaqStatus({{ $faq->id }})" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider transition-opacity hover:opacity-80 {{ $faq->is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-500/20' : 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/10 dark:text-zinc-500 border border-zinc-200 dark:border-zinc-700' }}">
                                                    {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                                <span class="text-xs text-zinc-500">Order: {{ $faq->sort_order }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                            <button wire:click="editFaq({{ $faq->id }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-900 font-medium transition-colors">Edit</button>
                                            <button wire:confirm="Are you sure you want to delete this FAQ?" wire:click="deleteFaq({{ $faq->id }})" class="text-red-600 dark:text-red-400 hover:text-red-900 font-medium transition-colors">Delete</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-12 text-center text-zinc-500">No FAQs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($faqs->hasPages())
                        <div class="p-4 border-t border-zinc-200 dark:border-zinc-800">
                            {{ $faqs->links(data: ['scrollTo' => false]) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
