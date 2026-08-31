<?php

use App\Models\Listing;
use App\Models\Category;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Setting;
use App\Models\Store;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    use WithFileUploads;

    #[Url]
    public $filter = 'product'; // Default to products for this business route

    public $listings = [];
    public bool $hasStore = false;
    public ?int $storeId = null;
    
    // Form fields
    public $title = '';
    public $description = '';
    public $type = 'product';
    public $price = '';
    public $stock = '';
    public $condition = 'Brand New';
    public $warranty = null;
    public $category_id = '';
    public $images = [];
    public $existingImages = [];
    public $video_url = '';
    
    public $technical_specifications = [];
    public $loadedAttributes = [];

    // Service specific fields
    public $service_area = '';
    public $city = '';
    public $state = '';
    public $radius_km = '';
    public $response_time = '';
    
    public $editingId = null;
    public $showModal = false;

    public $maxImageSizeKb = 2048; 

    public function mount()
    {
        if (request()->is('*/services') || request()->query('filter') === 'service') {
            $this->filter = 'service';
        } elseif (request()->has('filter')) {
            $this->filter = request()->query('filter');
        }

        $context = new BusinessContext(auth()->user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
        $this->storeId = $state->metadata['store_id'];

        if ($this->hasStore) {
            $this->refreshListings();
        }
        
        $sizeMb = Setting::get('max_image_upload_size', 2);
        $this->maxImageSizeKb = (int)$sizeMb * 1024;
    }

    public function refreshListings()
    {
        if (!$this->hasStore) {
            return;
        }

        // Retrieve listings through the user's listings relation safely
        $query = auth()->user()->listings()->with('category')->latest();
        
        if ($this->filter === 'product') {
            $query->where('type', 'product');
        } elseif ($this->filter === 'service') {
            $query->where('type', 'service');
        }

        $this->listings = $query->get();
    }

    public function updateStoreAvailability($status)
    {
        if (!$this->hasStore || !$this->storeId) {
            session()->flash('error', 'Store not set.');
            return;
        }

        $store = Store::find($this->storeId);
        if (!$store) {
            session()->flash('error', 'Store not found.');
            return;
        }

        if (in_array($status, ['available_now', 'busy', 'offline'])) {
            $store->update(['availability_status' => $status]);
            session()->flash('success', 'Store availability updated.');
        }
    }

    public function save($action = 'submit')
    {
        if (!$this->hasStore || !$this->storeId) {
            session()->flash('error', 'Store required.');
            return;
        }

        $user = auth()->user();
        $store = Store::find($this->storeId);
        
        if (!$user->isAdmin() && (!$store || !$store->isActive())) {
            session()->flash('error', 'Your store is currently not active. You cannot add or update listings.');
            return;
        }

        $rules = [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:product,service',
            'stock' => $this->type === 'product' ? 'required|integer|min:0' : 'nullable',
            'condition' => $this->type === 'product' ? 'required|in:Brand New,Certified Refurbished,Fairly Used' : 'nullable',
            'warranty' => $this->type === 'product' ? 'nullable|in:No Warranty,3 Months,6 Months,1 Year,2 Years,5 Years,Manufacturer Warranty' : 'nullable',
            'city' => $this->type === 'service' ? 'required|string|max:100' : 'nullable',
            'state' => $this->type === 'service' ? 'required|string|max:100' : 'nullable',
            'response_time' => $this->type === 'service' ? 'nullable|string|max:100' : 'nullable',
            'video_url' => 'nullable|url|max:255',
        ];

        if ($this->type === 'service') {
            $rules['technical_specifications.pricing_model'] = 'required|string';
            $rules['technical_specifications.project_duration'] = 'required|string';
            $rules['technical_specifications.experience_level'] = 'required|string';
            $rules['technical_specifications.workmanship_warranty'] = 'required|string';
            $rules['technical_specifications.customer_notes'] = 'nullable|string';
        }

        $totalImages = count($this->existingImages) + count($this->images);
        if ($totalImages < 1 || $totalImages > 3) {
            $this->addError('images', 'You must provide between 1 and 3 images.');
            return;
        }

        if (!empty($this->images)) {
            $rules['images.*'] = "image|max:{$this->maxImageSizeKb}";
        }

        if ($this->type === 'product') {
            foreach ($this->loadedAttributes as $attribute) {
                $key = 'technical_specifications.' . $attribute->slug;
                $attrRules = [];
                if ($attribute->is_required) {
                    $attrRules[] = 'required';
                } else {
                    $attrRules[] = 'nullable';
                }

                if ($attribute->type === 'number') {
                    $attrRules[] = 'numeric';
                    $attrRules[] = 'min:0';
                } elseif ($attribute->type === 'boolean') {
                    $attrRules[] = 'boolean';
                }

                $rules[$key] = implode('|', $attrRules);
            }
        }

        $this->validate($rules);

        $imagePaths = [];
        if (!empty($this->images)) {
            foreach ($this->images as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
        }

        $specsToSave = null;
        if ($this->type === 'product') {
            if (count($this->loadedAttributes) > 0) {
                $specsToSave = [];
                foreach ($this->loadedAttributes as $attribute) {
                    $val = $this->technical_specifications[$attribute->slug] ?? null;
                    if ($val !== null && $val !== '') {
                        $specsToSave[$attribute->slug] = $attribute->type === 'number' ? (float)$val : $val;
                    }
                }
            }
        } elseif ($this->type === 'service') {
            $specsToSave = [
                'pricing_model' => $this->technical_specifications['pricing_model'] ?? null,
                'project_duration' => $this->technical_specifications['project_duration'] ?? null,
                'experience_level' => $this->technical_specifications['experience_level'] ?? null,
                'workmanship_warranty' => $this->technical_specifications['workmanship_warranty'] ?? null,
                'customer_notes' => $this->technical_specifications['customer_notes'] ?? null,
            ];
            $specsToSave = array_filter($specsToSave, fn($val) => $val !== null && $val !== '');
        }

        if (empty($specsToSave)) {
            $specsToSave = null;
        }

        if ($this->editingId) {
            $listing = Listing::findOrFail($this->editingId);
            Gate::authorize('update', $listing);
            
            $finalImages = $this->existingImages;
            $oldImages = $listing->images ?? [];
            $removedImages = array_diff($oldImages, $finalImages);
            
            foreach ($removedImages as $removedImage) {
                if (Storage::disk('public')->exists($removedImage)) {
                    Storage::disk('public')->delete($removedImage);
                }
            }

            if (!empty($imagePaths)) {
                 $finalImages = array_merge($finalImages, $imagePaths);
            }
            
            $listing->update([
                'category_id' => $this->category_id,
                'type' => $this->type,
                'title' => $this->title,
                'slug' => $listing->title !== $this->title ? Str::slug($this->title) . '-' . uniqid() : $listing->slug,
                'description' => $this->description,
                'price' => $this->price,
                'stock' => $this->type === 'product' ? $this->stock : null,
                'condition' => $this->type === 'product' ? $this->condition : null,
                'warranty' => $this->type === 'product' ? $this->warranty : null,
                'city' => $this->type === 'service' ? $this->city : null,
                'state' => $this->type === 'service' ? $this->state : null,
                'response_time' => $this->type === 'service' ? $this->response_time : null,
                'video_url' => $this->type === 'service' ? $this->video_url : null,
                'technical_specifications' => $specsToSave,
                'status' => $action === 'draft' ? 'draft' : 'pending', 
                'images' => array_values($finalImages),
            ]);
            $msg = $action === 'draft' ? 'Listing saved as draft.' : 'Listing updated and submitted for re-approval.';
            session()->flash('success', $msg);
        } else {
            Listing::create([
                'store_id' => $this->storeId,
                'user_id' => $user->id,
                'category_id' => $this->category_id,
                'type' => $this->type,
                'title' => $this->title,
                'slug' => Str::slug($this->title) . '-' . uniqid(),
                'description' => $this->description,
                'price' => $this->price,
                'stock' => $this->type === 'product' ? $this->stock : null,
                'condition' => $this->type === 'product' ? $this->condition : null,
                'warranty' => $this->type === 'product' ? $this->warranty : null,
                'city' => $this->type === 'service' ? $this->city : null,
                'state' => $this->type === 'service' ? $this->state : null,
                'response_time' => $this->type === 'service' ? $this->response_time : null,
                'video_url' => $this->type === 'service' ? $this->video_url : null,
                'technical_specifications' => $specsToSave,
                'status' => $action === 'draft' ? 'draft' : 'pending',
                'images' => $imagePaths,
            ]);
            $msg = $action === 'draft' ? 'Listing saved as draft.' : 'Listing submitted for approval.';
            session()->flash('success', $msg);
        }

        $this->reset(['title', 'description', 'type', 'price', 'stock', 'condition', 'warranty', 'category_id', 'images', 'existingImages', 'showModal', 'editingId', 'city', 'state', 'response_time', 'video_url', 'technical_specifications', 'loadedAttributes']);
        $this->refreshListings();
    }

    public function createListing($type)
    {
        if (!$this->hasStore || !$this->storeId) {
            session()->flash('error', 'Your store is required.');
            return;
        }

        $store = Store::find($this->storeId);
        if (!$store || !$store->isActive()) {
            session()->flash('error', 'Your store is currently not active. You cannot add listings.');
            return;
        }

        $this->reset(['title', 'description', 'price', 'stock', 'condition', 'warranty', 'category_id', 'images', 'existingImages', 'editingId', 'city', 'state', 'response_time', 'video_url', 'technical_specifications', 'loadedAttributes']);
        $this->type = $type;
        $this->showModal = true;
    }

    public function edit($id)
    {
        if (!$this->hasStore || !$this->storeId) {
            session()->flash('error', 'Your store is required.');
            return;
        }

        $user = auth()->user();
        $store = Store::find($this->storeId);

        if (!$user->isAdmin() && (!$store || !$store->isActive())) {
            session()->flash('error', 'Your store is currently not active. You cannot edit listings.');
            return;
        }

        $listing = Listing::findOrFail($id);
        Gate::authorize('update', $listing);
        
        $this->editingId = $listing->id;
        $this->type = $listing->type;
        $this->title = $listing->title;
        $this->description = $listing->description;
        $this->price = $listing->price;
        $this->stock = $listing->stock;
        $this->category_id = $listing->category_id;
        
        $this->condition = $listing->condition ?? 'Brand New';
        $this->warranty = $listing->warranty;
        
        $this->loadAttributes();
        $this->technical_specifications = $listing->technical_specifications ?? [];
        
        $this->city = $listing->city;
        $this->state = $listing->state;
        $this->response_time = $listing->response_time;
        $this->video_url = $listing->video_url;
        $this->existingImages = $listing->images ?? [];
        $this->images = []; 
        $this->showModal = true;
    }

    public function removeExistingImage($index)
    {
        if (isset($this->existingImages[$index])) {
            unset($this->existingImages[$index]);
            $this->existingImages = array_values($this->existingImages);
        }
    }

    public function removeNewImage($index)
    {
        if (isset($this->images[$index])) {
            unset($this->images[$index]);
            $this->images = array_values($this->images);
        }
    }
    
    public function delete($id)
    {
        $listing = auth()->user()->listings()->findOrFail($id);
        Gate::authorize('delete', $listing);
        
        if (!empty($listing->images)) {
            foreach ($listing->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }
        
        $listing->delete();
        $this->refreshListings();
    }

    public function updatedType($value)
    {
        $this->category_id = '';
        $this->loadedAttributes = [];
        $this->technical_specifications = [];
    }

    public function updatedCategoryId($value)
    {
        $this->technical_specifications = [];
        $this->loadAttributes();
    }

    public function loadAttributes()
    {
        $this->loadedAttributes = [];
        if ($this->category_id) {
            $category = Category::find($this->category_id);
            if ($category) {
                $this->loadedAttributes = $category->attributes()->where('is_active', true)->orderByPivot('sort_order')->get();
            }
        }
    }

    public function getCategoriesProperty()
    {
        return Category::where('type', $this->type)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function getStoreAvailabilityProperty()
    {
        if (!$this->hasStore || !$this->storeId) {
            return 'offline';
        }
        $store = Store::find($this->storeId);
        return $store ? $store->availability_status : 'offline';
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="flex items-center justify-between mt-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                @if($filter === 'product')
                    Products Manager
                @elseif($filter === 'service')
                    Services Manager
                @else
                    My Listings
                @endif
            </h1>
            <p class="text-sm text-zinc-500 mt-1">
                Manage your storefront {{ $filter === 'product' ? 'products' : ($filter === 'service' ? 'services' : 'offerings') }}.
            </p>
        </div>
        
        @if($hasStore)
        <div class="flex items-center gap-4">
            @if($filter === 'service')
                <div class="flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg px-3 py-1">
                    <span class="text-xs font-bold text-zinc-500">Status:</span>
                    <select wire:change="updateStoreAvailability($event.target.value)" class="text-sm border-none bg-transparent focus:ring-0 text-zinc-900 dark:text-zinc-200 py-1 pl-1 pr-6 cursor-pointer font-semibold">
                        <option value="available_now" {{ $this->storeAvailability === 'available_now' ? 'selected' : '' }}>Available Now</option>
                        <option value="busy" {{ $this->storeAvailability === 'busy' ? 'selected' : '' }}>Busy</option>
                        <option value="offline" {{ $this->storeAvailability === 'offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                </div>
            @endif
            @if($filter === '' || $filter === 'product')
                <button wire:click="createListing('product')" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-50 transition-all focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    + Add Product
                </button>
            @endif
            @if($filter === '' || $filter === 'service')
                <button wire:click="createListing('service')" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-50 transition-all focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 dark:focus:ring-offset-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    + Add Service
                </button>
            @endif
        </div>
        @endif
    </div>

    <!-- Tabs Switcher -->
    <div class="border-b border-zinc-200 dark:border-zinc-800 -mt-2">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button wire:click="$set('filter', 'product')" class="border-b-2 py-4 px-1 text-sm font-semibold {{ $filter === 'product' ? 'border-teal-500 text-teal-605 text-teal-600 dark:text-teal-400' : 'border-transparent text-zinc-500 hover:border-zinc-300 hover:text-zinc-700 dark:hover:text-zinc-300' }} transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Products
            </button>
            <button wire:click="$set('filter', 'service')" class="border-b-2 py-4 px-1 text-sm font-semibold {{ $filter === 'service' ? 'border-teal-500 text-teal-605 text-teal-600 dark:text-teal-400' : 'border-transparent text-zinc-500 hover:border-zinc-300 hover:text-zinc-700 dark:hover:text-zinc-300' }} transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Services
            </button>
        </nav>
    </div>

    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20 mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($hasStore)
    {{-- Listing Table --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200 sm:pl-6">Title</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Category</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Price</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Stock / Response</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                    @forelse($listings as $listing)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors duration-150">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                <div class="flex items-center gap-3">
                                    @if(!empty($listing->images))
                                        <img src="{{ Storage::url($listing->images[0]) }}" alt="{{ $listing->title }}" class="h-10 w-10 rounded-lg object-cover bg-zinc-100">
                                    @else
                                        <div class="h-10 w-10 rounded-lg bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="font-medium text-zinc-900 dark:text-zinc-200">{{ $listing->title }}</div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $listing->category->name ?? 'Uncategorized' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-zinc-900 dark:text-zinc-200">
                                ₦{{ number_format($listing->price, 2) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500">
                                @if($listing->status === 'approved')
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Approved</span>
                                @elseif($listing->status === 'pending')
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Pending</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-500/20 dark:text-red-400">Rejected</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                @if($listing->type === 'service')
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20">{{ $listing->response_time ?? 'N/A' }}</span>
                                @else
                                    {{ $listing->stock ?? 0 }}
                                @endif
                            </td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <button wire:click="edit({{ $listing->id }})" class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 mr-3">
                                    Edit
                                </button>
                                <button wire:click="delete({{ $listing->id }})" wire:confirm="Are you sure you want to delete this listing?" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%" class="py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                You haven't added any items yet. Let's create your first listing!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    {{-- Educational Empty State --}}
    <div class="rounded-2xl bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center max-w-3xl mx-auto mt-8">
        <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6">
            <svg class="h-10 w-10 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">No Store Yet</h2>
        <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
            Create your Store Profile to begin publishing products and services. After creating your Store, you'll be able to:
        </p>
        
        <ul class="text-left space-y-4 mb-8 w-full max-w-md">
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Publish Products
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Publish Services
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Receive Orders & Quote Requests
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Manage Inventory
            </li>
        </ul>
        
        <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Set Up Store &rarr;
        </a>
    </div>
    @endif

    {{-- Creation Modal --}}
    @if($showModal)
        <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-zinc-900/75 backdrop-blur-sm transition-opacity"></div>
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative w-full transform overflow-hidden rounded-2xl bg-zinc-50 dark:bg-zinc-900 text-left shadow-2xl transition-all sm:max-w-3xl border border-zinc-200 dark:border-zinc-800 flex flex-col max-h-[90vh]">
                        <form wire:submit="save" class="flex flex-col h-full overflow-hidden">
                            
                            <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 sticky top-0 z-20 shrink-0">
                                <h3 class="text-xl font-bold text-zinc-900 dark:text-white">
                                    {{ $editingId ? 'Edit' : 'Create New' }} Listing
                                </h3>
                                <p class="text-sm text-zinc-500 mt-1">Provide clear, accurate details to build buyer trust.</p>
                            </div>

                            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6 space-y-6">
                                
                                @php
                                    $productBasicSlugs = ['brand', 'model'];
                                    $basicAttributes = collect($loadedAttributes)->filter(fn($attr) => in_array($attr->slug, $productBasicSlugs));
                                    $technicalAttributes = collect($loadedAttributes)->filter(fn($attr) => !in_array($attr->slug, $productBasicSlugs));
                                @endphp

                                {{-- CARD 1: PRODUCT BASICS --}}
                                <div class="bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 rounded-xl overflow-hidden">
                                    <div class="px-4 py-3 bg-zinc-50/50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                                        <h4 class="text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                                            <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                            {{ $type === 'service' ? 'Service Basics' : 'Product Basics' }}
                                        </h4>
                                    </div>
                                    <div class="p-4 sm:p-6 grid gap-6 sm:grid-cols-2">
                                        <div class="sm:col-span-2">
                                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Listing Title <span class="text-red-500">*</span></label>
                                            <input type="text" wire:model="title" placeholder="e.g. 5kVA Felicity Solar Inverter" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                            @error('title') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                        
                                        <div class="sm:col-span-2">
                                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Category <span class="text-red-500">*</span></label>
                                            <select wire:model.live="category_id" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                <option value="">Select Category</option>
                                                @foreach($this->categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('category_id') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        @if($basicAttributes->count() > 0)
                                            @foreach($basicAttributes as $attribute)
                                                <div>
                                                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                                        {{ $attribute->name }} @if($attribute->is_required) <span class="text-red-500">*</span> @endif
                                                    </label>
                                                    @if($attribute->help_text)
                                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">{{ $attribute->help_text }}</p>
                                                    @endif
                                                    <div class="mt-1">
                                                        @include('business.partials.attribute-input', ['attribute' => $attribute])
                                                    </div>
                                                    @error('technical_specifications.'.$attribute->slug) <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                                {{-- CARD 2: TECHNICAL SPECIFICATIONS / SERVICE SPECIFICATIONS --}}
                                @if($type === 'product' && $technicalAttributes->count() > 0)
                                    <div class="bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 rounded-xl overflow-hidden">
                                        <div class="px-4 py-3 bg-zinc-50/50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                                            <h4 class="text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                                                <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                Technical Specifications
                                            </h4>
                                        </div>
                                        <div class="p-4 sm:p-6 grid gap-6 sm:grid-cols-2">
                                            @foreach($technicalAttributes as $attribute)
                                                <div>
                                                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                                        {{ $attribute->name }} @if($attribute->is_required) <span class="text-red-500">*</span> @endif
                                                    </label>
                                                    @if($attribute->help_text)
                                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">{{ $attribute->help_text }}</p>
                                                    @endif
                                                    
                                                    <div class="mt-1">
                                                        @include('business.partials.attribute-input', ['attribute' => $attribute])
                                                    </div>
                                                    @error('technical_specifications.'.$attribute->slug) <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif($type === 'service')
                                    <div class="bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 rounded-xl overflow-hidden">
                                        <div class="px-4 py-3 bg-zinc-50/50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                                            <h4 class="text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                                                <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                Service Specifications
                                            </h4>
                                        </div>
                                        <div class="p-4 sm:p-6 grid gap-6 sm:grid-cols-2">
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Pricing Model <span class="text-red-500">*</span></label>
                                                <select wire:model="technical_specifications.pricing_model" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                    <option value="">Select Pricing Model</option>
                                                    <option value="Fixed Price">Fixed Price</option>
                                                    <option value="Starting From">Starting From</option>
                                                    <option value="Inspection Required">Inspection Required</option>
                                                    <option value="Quote Required">Quote Required</option>
                                                </select>
                                                @error('technical_specifications.pricing_model') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Expected Project Duration <span class="text-red-500">*</span></label>
                                                <input type="text" wire:model="technical_specifications.project_duration" placeholder="e.g. 2-3 Days" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('technical_specifications.project_duration') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Experience Level <span class="text-red-500">*</span></label>
                                                <select wire:model="technical_specifications.experience_level" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                    <option value="">Select Experience Level</option>
                                                    <option value="1-3 Years">1-3 Years</option>
                                                    <option value="3-5 Years">3-5 Years</option>
                                                    <option value="5-10 Years">5-10 Years</option>
                                                    <option value="10+ Years">10+ Years</option>
                                                </select>
                                                @error('technical_specifications.experience_level') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Workmanship Warranty <span class="text-red-500">*</span></label>
                                                <input type="text" wire:model="technical_specifications.workmanship_warranty" placeholder="e.g. 1 Year on Installation" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('technical_specifications.workmanship_warranty') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Customer Preparation Notes</label>
                                                <textarea wire:model="technical_specifications.customer_notes" rows="2" placeholder="e.g. Ensure clear access to the roof..." class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors"></textarea>
                                                @error('technical_specifications.customer_notes') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- CARD 3: PRICING & LOGISTICS --}}
                                <div class="bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 rounded-xl overflow-hidden">
                                    <div class="px-4 py-3 bg-zinc-50/50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                                        <h4 class="text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                                            <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Pricing & Logistics
                                        </h4>
                                    </div>
                                    <div class="p-4 sm:p-6 grid gap-6 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Price (₦) <span class="text-red-500">*</span></label>
                                            <input type="number" step="any" min="0" wire:model="price" placeholder="0.00" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                            @error('price') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                        
                                        @if($type === 'product')
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Stock Quantity <span class="text-red-500">*</span></label>
                                                <input type="number" min="0" wire:model="stock" placeholder="0" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('stock') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Condition <span class="text-red-500">*</span></label>
                                                <select wire:model="condition" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                    <option value="Brand New">Brand New</option>
                                                    <option value="Certified Refurbished">Certified Refurbished</option>
                                                    <option value="Fairly Used">Fairly Used</option>
                                                </select>
                                                @error('condition') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Warranty</label>
                                                <select wire:model="warranty" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                    <option value="">No Warranty</option>
                                                    <option value="3 Months">3 Months</option>
                                                    <option value="6 Months">6 Months</option>
                                                    <option value="1 Year">1 Year</option>
                                                    <option value="2 Years">2 Years</option>
                                                    <option value="5 Years">5 Years</option>
                                                    <option value="Manufacturer Warranty">Manufacturer Warranty</option>
                                                </select>
                                                @error('warranty') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif($type === 'service')
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">City <span class="text-red-500">*</span></label>
                                                <input type="text" wire:model="city" placeholder="e.g. Ikeja" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('city') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">State <span class="text-red-500">*</span></label>
                                                <input type="text" wire:model="state" placeholder="e.g. Lagos" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('state') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Average Response Time</label>
                                                <input type="text" wire:model="response_time" placeholder="e.g. Within 2 hours" class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('response_time') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Video Demo URL</label>
                                                <input type="url" wire:model="video_url" placeholder="https://youtube.com/..." class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors">
                                                @error('video_url') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                        @endif

                                        <div class="sm:col-span-2">
                                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Detailed Description <span class="text-red-500">*</span></label>
                                            <textarea wire:model="description" rows="4" placeholder="Provide full details, specifications, features, and logistics instructions." class="mt-1 block w-full rounded-lg border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-base text-base bg-transparent transition-colors"></textarea>
                                            @error('description') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- CARD 4: MEDIA UPLOADS --}}
                                <div class="bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 rounded-xl overflow-hidden">
                                    <div class="px-4 py-3 bg-zinc-50/50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-800">
                                        <h4 class="text-sm font-bold text-zinc-900 dark:text-white flex items-center gap-2">
                                            <svg class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            Gallery Images <span class="text-red-500">*</span>
                                        </h4>
                                    </div>
                                    <div class="p-4 sm:p-6 space-y-4">
                                        <div>
                                            <input type="file" wire:model="images" multiple accept="image/*" class="block w-full text-sm text-zinc-500 dark:text-zinc-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 dark:file:bg-sky-950/30 dark:file:text-sky-400 file:transition-all cursor-pointer">
                                            <p class="text-xs text-zinc-500 mt-2">Upload 1 to 3 images. JPG, PNG formats up to {{ number_format($maxImageSizeKb / 1024, 1) }}MB.</p>
                                            @error('images') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        {{-- Existing Images (for edit mode) --}}
                                        @if(!empty($existingImages))
                                            <div>
                                                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-2">Current Images</span>
                                                <div class="grid grid-cols-3 gap-4">
                                                    @foreach($existingImages as $index => $img)
                                                        <div class="relative h-20 w-20 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
                                                            <img src="{{ Storage::url($img) }}" class="h-full w-full object-cover">
                                                            <button type="button" wire:click="removeExistingImage({{ $index }})" class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 shadow-md hover:bg-red-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- New Uploads Preview --}}
                                        @if(!empty($images))
                                            <div>
                                                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-2">New Uploads Preview</span>
                                                <div class="grid grid-cols-3 gap-4">
                                                    @foreach($images as $index => $img)
                                                        <div class="relative h-20 w-20 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
                                                            <img src="{{ $img->temporaryUrl() }}" class="h-full w-full object-cover">
                                                            <button type="button" wire:click="removeNewImage({{ $index }})" class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 shadow-md hover:bg-red-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex justify-between gap-3 sticky bottom-0 z-20 shrink-0">
                                <button type="button" wire:click="$set('showModal', false)" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Cancel
                                </button>
                                <div class="flex gap-2">
                                    <button type="button" wire:click="save('draft')" class="rounded-xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-5 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 shadow-sm hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                        Save as Draft
                                    </button>
                                    <button type="submit" class="rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                        Submit Listing
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
</div>
