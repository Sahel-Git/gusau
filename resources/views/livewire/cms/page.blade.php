<?php

use App\Models\Page;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('user.layouts.app')] class extends Component {
    public $page;

    protected $approvedSlugs = [
        'about-us', 'our-story', 'mission-and-vision', 'careers', 'press-media',
        'terms-and-conditions', 'privacy-policy', 'how-buying-works', 
        'how-selling-works', 'how-services-work', 'delivery-information', 'payment-information'
    ];

    public function mount()
    {
        $slug = request()->path();
        
        if (!in_array($slug, $this->approvedSlugs)) {
            abort(404);
        }

        $this->page = Page::where('slug', $slug)
                          ->where('status', 'published')
                          ->firstOrFail();
    }
}; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
    @section('title', $page->meta_title ?: ($page->title . ' - ' . config('app.name')))
    @if($page->meta_description)
        @section('meta_description', $page->meta_description)
    @endif

    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="px-6 py-10 md:px-12 md:py-16 border-b border-zinc-100 dark:border-zinc-800">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-4">{{ $page->title }}</h1>
            <div class="w-20 h-1.5 bg-indigo-600 rounded-full"></div>
        </div>
        
        <div class="px-6 py-8 md:px-12 md:py-12 prose prose-zinc dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-indigo-600 dark:prose-a:text-indigo-400 hover:prose-a:text-indigo-500">
            {{-- We use raw unescaped output here because CMS content usually contains HTML from editors. 
                 Since this is Admin-generated content only, it's considered safe. --}}
            {!! $page->content !!}
        </div>
    </div>
</div>
