@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img
    src="http://127.0.0.1:8000/images/logo.png"
    alt="Espinas Palace Hotel"
    style="height: 80px; width: auto;"
>
@else
{!! $slot !!}
@endif
</a>
</td>
</tr>
