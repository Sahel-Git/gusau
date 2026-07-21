<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
<span style="font-size: 24px; font-weight: bold; color: #d97706;">SahelEnergy</span><br>
<span style="font-size: 14px; font-weight: normal; color: #718096; text-transform: none; display: inline-block; margin-top: 4px;">Powering Reliable Energy Across Northern Nigeria</span>
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© 2026 SahelEnergy. All rights reserved.
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
