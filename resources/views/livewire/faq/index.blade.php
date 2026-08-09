<?php

use App\Models\FaqCategory;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('user.layouts.app')] class extends Component {
    public function with()
    {
        return [
            'categories' => FaqCategory::where('is_active', true)
                ->whereHas('faqs', function ($query) {
                    $query->where('is_active', true);
                })
                ->with(['faqs' => function ($query) {
                    $query->where('is_active', true)
                          ->orderBy('sort_order')
                          ->orderBy('question');
                }])
                ->orderBy('sort_order')
                ->get()
        ];
    }
}; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20" x-data="{ activeAccordion: null }">
    @section('title', 'Frequently Asked Questions - ' . config('app.name', 'Market'))
    @section('meta_description', 'Find answers to common questions about buying, selling, services, payments, delivery and using SahelEnergy.')

    <div class="text-center mb-12 md:mb-16">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-4">Frequently Asked Questions</h1>
        <p class="text-zinc-500 dark:text-zinc-400 max-w-2xl mx-auto">Find answers to the most common questions about using our marketplace.</p>
    </div>

    <div class="space-y-12">
        @forelse($categories as $category)
            <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                <div class="px-6 py-5 border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50">
                    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $category->name }}</h2>
                </div>
                
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($category->faqs as $faq)
                        <div class="px-6">
                            <button 
                                @click="activeAccordion = activeAccordion === {{ $faq->id }} ? null : {{ $faq->id }}"
                                class="w-full text-left py-5 flex items-center justify-between focus:outline-none group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                            >
                                <span class="font-semibold text-zinc-900 dark:text-zinc-200 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors pr-4">{{ $faq->question }}</span>
                                <span class="ml-2 flex-shrink-0 text-zinc-400 group-hover:text-sky-500 transition-colors">
                                    <svg class="w-5 h-5 transition-transform duration-200" :class="activeAccordion === {{ $faq->id }} ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </button>
                            <div 
                                x-show="activeAccordion === {{ $faq->id }}"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-[-10px]"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                style="display: none;"
                                class="pb-5 text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed"
                            >
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800">
                <div class="w-16 h-16 bg-zinc-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Check Back Soon</h3>
                <p class="text-zinc-500 mt-1">We are currently updating our knowledge base.</p>
            </div>
        @endforelse
    </div>

    {{-- Support Shortcut --}}
    <div class="mt-16 text-center border-t border-zinc-200 dark:border-zinc-800 pt-12">
        <p class="text-zinc-600 dark:text-zinc-400 mb-4">Didn't find what you're looking for?</p>
        <a href="/contact" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-bold rounded-full text-sky-600 bg-sky-50 hover:bg-sky-100 dark:text-sky-400 dark:bg-sky-500/10 dark:hover:bg-sky-500/20 transition-colors ring-1 ring-inset ring-sky-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Contact our support team
        </a>
    </div>
</div>
