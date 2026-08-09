@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo-v2.1.png" class="logo" alt="Laravel Logo">
@else
{!! $slot !!}
@endif
</a>
</td>
</tr>
