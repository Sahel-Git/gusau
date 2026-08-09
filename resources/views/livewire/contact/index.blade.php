<?php

use App\Models\ContactMessage;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('user.layouts.app')] class extends Component {
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('nullable|string|max:255')]
    public $phone = '';

    #[Validate('required|email|max:255')]
    public $email = '';

    #[Validate('required|string|max:255')]
    public $subject = '';

    #[Validate('required|string|max:5000')]
    public $message = '';

    public function submit()
    {
        $this->validate();

        ContactMessage::create([
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        $this->reset();
        
        session()->flash('success', 'Your message has been received. Our team will respond as soon as possible.');
    }
}; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
    @section('title', 'Contact Us - ' . config('app.name', 'Market'))
    @section('meta_description', 'Contact SahelEnergy support for marketplace, buying, selling, delivery, payment and service inquiries.')

    <div class="text-center mb-12 md:mb-16">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-4">Contact Us</h1>
        <p class="text-zinc-500 dark:text-zinc-400 max-w-2xl mx-auto">Have a question or need assistance? We're here to help.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        {{-- Contact Information Column --}}
        <div class="lg:col-span-1 space-y-8 bg-zinc-50 dark:bg-zinc-900/50 p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 h-fit">
            <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-6">Get in Touch</h3>
            
            <div class="space-y-6">
                @if(setting('support_phone'))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Phone</p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">{{ setting('support_phone') }}</p>
                        </div>
                    </div>
                @endif

                @if(setting('support_email'))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Email</p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1 break-all">{{ setting('support_email') }}</p>
                        </div>
                    </div>
                @endif

                @if(setting('business_address'))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Address</p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">{{ setting('business_address') }}</p>
                        </div>
                    </div>
                @endif

                @if(setting('business_hours'))
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Business Hours</p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1 whitespace-pre-line">{{ setting('business_hours') }}</p>
                        </div>
                    </div>
                @endif
                
                @if(setting('whatsapp_url') || setting('facebook_url') || setting('instagram_url') || setting('tiktok_url'))
                    <div class="pt-6 mt-6 border-t border-zinc-200 dark:border-zinc-800">
                        <p class="text-sm font-semibold text-zinc-900 dark:text-white mb-4">Connect With Us</p>
                        <div class="flex flex-wrap gap-3">
                            @if(setting('whatsapp_url'))
                                <a href="{{ setting('whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#25D366]/10 text-[#25D366] flex items-center justify-center hover:bg-[#25D366]/20 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                </a>
                            @endif
                            @if(setting('facebook_url'))
                                <a href="{{ setting('facebook_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#1877F2]/10 text-[#1877F2] flex items-center justify-center hover:bg-[#1877F2]/20 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                            @endif
                            @if(setting('instagram_url'))
                                <a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-[#E1306C]/10 text-[#E1306C] flex items-center justify-center hover:bg-[#E1306C]/20 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                </a>
                            @endif
                            @if(setting('tiktok_url'))
                                <a href="{{ setting('tiktok_url') }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-black/10 dark:bg-white/10 text-black dark:text-white flex items-center justify-center hover:bg-black/20 dark:hover:bg-white/20 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93v8.12c0 4.48-3.58 8.28-8.06 8.52-4.66.25-8.88-3.48-8.88-8.15 0-4.66 3.98-8.47 8.65-8.47 1.14 0 2.27.22 3.33.64v4.34c-.81-.46-1.74-.75-2.69-.75-2.31 0-4.36 1.88-4.36 4.19 0 2.33 1.88 4.24 4.21 4.24 2.33 0 4.24-1.91 4.24-4.24V0h-4.24v.02z"/></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Contact Form Column --}}
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8 md:p-10">
            @if (session()->has('success'))
                <div class="mb-8 p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 text-center">
                    <svg class="w-12 h-12 mx-auto mb-3 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <p class="font-bold text-lg mb-1">Message Sent Successfully</p>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
            @else
                <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-6">Send us a message</h3>
                
                <form wire:submit="submit" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Your Name <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" id="name" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:focus:ring-sky-500 transition-colors" placeholder="John Doe">
                            @error('name') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Phone Number <span class="text-zinc-400 font-normal">(Optional)</span></label>
                            <input type="tel" wire:model="phone" id="phone" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:focus:ring-sky-500 transition-colors" placeholder="+1 (555) 000-0000">
                            @error('phone') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" wire:model="email" id="email" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:focus:ring-sky-500 transition-colors" placeholder="john@example.com">
                            @error('email') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Subject <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="subject" id="subject" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:focus:ring-sky-500 transition-colors" placeholder="How can we help you?">
                            @error('subject') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-200 mb-1">Message <span class="text-red-500">*</span></label>
                        <textarea wire:model="message" id="message" rows="5" class="w-full rounded-xl border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:focus:ring-sky-500 transition-colors resize-none" placeholder="Write your message here..."></textarea>
                        @error('message') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-3.5 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-sky-600 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors" wire:loading.attr="disabled" wire:loading.class="opacity-75 cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <span wire:loading.remove wire:target="submit">Send Message</span>
                            <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Sending...
                            </span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    {{-- FAQ Hook --}}
    <div class="mt-16 text-center border-t border-zinc-200 dark:border-zinc-800 pt-12">
        <p class="text-zinc-600 dark:text-zinc-400 mb-4">Before contacting support, you may find an answer in our FAQ.</p>
        <a href="/faq" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-bold rounded-full text-zinc-900 dark:text-white bg-white dark:bg-zinc-800 shadow-sm hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors ring-1 ring-inset ring-zinc-200 dark:ring-zinc-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Browse FAQ
        </a>
    </div>
</div>
