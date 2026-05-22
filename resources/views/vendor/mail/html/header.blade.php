<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="{{ asset('images/company-logo.jpg') }}" class="logo" alt="Corinthians Realty Services Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
