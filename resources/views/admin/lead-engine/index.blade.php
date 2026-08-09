@component('admin.layouts.app')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border-zinc-800/50 p-6 mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white mb-2">Lead Engine Hub</h1>
        <p class="text-zinc-600 dark:text-zinc-400">Manage customer quote requests and vendor responses across the SahelEnergy marketplace.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- Quote Requests Card --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-blue-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-4">
                <flux:icon.document-text class="h-6 w-6" />
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Quote Requests</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Review and manage inbound customer project requests before they are distributed to vendors.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Manage Requests &rarr;
            </a>
        </div>

        {{-- Vendor Responses Card --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-sky-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center mb-4">
                <flux:icon.chat-bubble-left-right class="h-6 w-6" />
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Vendor Responses</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Monitor quotes submitted by vendors in response to customer project requests.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                View Responses &rarr;
            </a>
        </div>

        {{-- Customer Requests Card --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-emerald-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                <flux:icon.users class="h-6 w-6" />
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Customer Requests</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Manage direct customer inquiries and custom energy solution requests.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Manage Customers &rarr;
            </a>
        </div>

        {{-- Analytics (Coming Soon) --}}
        <div class="bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-2xl p-6 shadow-sm flex flex-col opacity-75">
            <div class="h-12 w-12 rounded-xl bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 flex items-center justify-center mb-4">
                <flux:icon.chart-bar class="h-6 w-6" />
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Lead Analytics</h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6 flex-grow">Track conversion rates, average response times, and overall Lead Engine performance.</p>
            <button disabled class="inline-flex items-center justify-center w-full rounded-lg bg-zinc-200 dark:bg-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-500 dark:text-zinc-400 cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Coming Soon
            </button>
        </div>

        {{-- Reports (Coming Soon) --}}
        <div class="bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-2xl p-6 shadow-sm flex flex-col opacity-75">
            <div class="h-12 w-12 rounded-xl bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 flex items-center justify-center mb-4">
                <flux:icon.document-chart-bar class="h-6 w-6" />
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Export Reports</h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6 flex-grow">Generate downloadable CSV and PDF reports for marketplace activity and lead quality.</p>
            <button disabled class="inline-flex items-center justify-center w-full rounded-lg bg-zinc-200 dark:bg-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-500 dark:text-zinc-400 cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Coming Soon
            </button>
        </div>
    </div>
</div>
@endcomponent
