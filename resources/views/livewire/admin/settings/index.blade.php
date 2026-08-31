<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('admin.layouts.app')] class extends Component {

    public $product_commission_percentage;
    public $service_commission_percentage;
    public $delivery_fee_per_km;
    public $min_withdrawal;
    public $payout_delay_hours;
    public $cod_enabled;

    public $support_phone;
    public $support_email;
    public $business_address;
    public $business_hours;
    
    public $facebook_url;
    public $instagram_url;
    public $tiktok_url;
    public $whatsapp_url;

    public function mount()
    {
        $this->product_commission_percentage = setting('product_commission_percentage', 10);
        $this->service_commission_percentage = setting('service_commission_percentage', 5);
        $this->delivery_fee_per_km = setting('delivery_fee_per_km', 100);
        $this->min_withdrawal = setting('min_withdrawal', 5000);
        $this->payout_delay_hours = setting('payout_delay_hours', 48);
        $this->cod_enabled = setting('cod_enabled', true);

        $this->support_phone = setting('support_phone');
        $this->support_email = setting('support_email');
        $this->business_address = setting('business_address');
        $this->business_hours = setting('business_hours');
        
        $this->facebook_url = setting('facebook_url');
        $this->instagram_url = setting('instagram_url');
        $this->tiktok_url = setting('tiktok_url');
        $this->whatsapp_url = setting('whatsapp_url');
    }

    public function save()
    {
        $this->validate([
            'support_phone' => 'nullable|string',
            'support_email' => 'nullable|email',
            'business_address' => 'nullable|string',
            'business_hours' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'whatsapp_url' => 'nullable|url',
        ]);

        $settings = [
            'product_commission_percentage' => $this->product_commission_percentage,
            'service_commission_percentage' => $this->service_commission_percentage,
            'delivery_fee_per_km' => $this->delivery_fee_per_km,
            'min_withdrawal' => $this->min_withdrawal,
            'payout_delay_hours' => $this->payout_delay_hours,
            'cod_enabled' => $this->cod_enabled ? 'true' : 'false',
            
            'support_phone' => $this->support_phone,
            'support_email' => $this->support_email,
            'business_address' => $this->business_address,
            'business_hours' => $this->business_hours,
            
            'facebook_url' => $this->facebook_url,
            'instagram_url' => $this->instagram_url,
            'tiktok_url' => $this->tiktok_url,
            'whatsapp_url' => $this->whatsapp_url,
        ];

        foreach ($settings as $key => $value) {
            \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            \Illuminate\Support\Facades\Cache::forget("setting_{$key}"); // Clear cache
        }
        
        // Log the change
        if (function_exists('activity_log')) {
            activity_log('Settings Updated', 'Business settings were updated by admin.');
        }

        session()->flash('success', 'Settings saved successfully.');
    }

}; ?>

<div class="space-y-6 max-w-4xl mx-auto">

    <h1 class="text-2xl font-bold">Business Settings</h1>

    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        {{-- Financial Settings (Existing) --}}
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Financial & Operational</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Product Commission -->
                <div>
                    <label class="block text-sm font-medium mb-1">Product Commission (%)</label>
                    <input type="number" wire:model="product_commission_percentage"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Service Commission -->
                <div>
                    <label class="block text-sm font-medium mb-1">Service Commission (%)</label>
                    <input type="number" wire:model="service_commission_percentage"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-medium mb-1">Delivery Fee (per km)</label>
                    <input type="number" wire:model="delivery_fee_per_km"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Min Withdrawal -->
                <div>
                    <label class="block text-sm font-medium mb-1">Minimum Withdrawal</label>
                    <input type="number" wire:model="min_withdrawal"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Payout Delay -->
                <div>
                    <label class="block text-sm font-medium mb-1">Payout Delay (hours)</label>
                    <input type="number" wire:model="payout_delay_hours"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>
            </div>

            <!-- COD Toggle -->
            <div class="flex items-center gap-3">
                <input type="checkbox" wire:model="cod_enabled" class="rounded border-gray-300 dark:border-zinc-700 dark:bg-zinc-800" />
                <span class="text-sm font-medium">Enable Cash on Delivery</span>
            </div>
        </div>

        {{-- Contact Information --}}
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Marketplace Contact Information</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Support Phone</label>
                    <input type="text" wire:model="support_phone" placeholder="+234 800 000 0000"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('support_phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Support Email</label>
                    <input type="email" wire:model="support_email" placeholder="hello@example.com"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('support_email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Business Address</label>
                    <input type="text" wire:model="business_address" placeholder="123 Market Street, Gusau"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('business_address') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Business Hours</label>
                    <input type="text" wire:model="business_hours" placeholder="Mon-Fri, 9:00 AM - 5:00 PM"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('business_hours') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Social Links --}}
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Marketplace Social Links</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Facebook URL</label>
                    <input type="url" wire:model="facebook_url" placeholder="https://facebook.com/saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('facebook_url') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Instagram URL</label>
                    <input type="url" wire:model="instagram_url" placeholder="https://instagram.com/saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('instagram_url') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">TikTok URL</label>
                    <input type="url" wire:model="tiktok_url" placeholder="https://tiktok.com/@saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('tiktok_url') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp URL</label>
                    <input type="url" wire:model="whatsapp_url" placeholder="https://wa.me/2348000000000"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    @error('whatsapp_url') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Save -->
        <div class="flex justify-end">
            <button wire:click="save"
                class="bg-sky-600 hover:bg-sky-700 text-white px-6 py-2.5 font-bold rounded-lg transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Save All Settings
            </button>
        </div>

    </div>
</div>