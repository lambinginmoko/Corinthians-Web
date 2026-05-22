@extends('emails.notification')

@section('content')
<h2 class="email-title">Your Property Viewing Has Been Rescheduled</h2>

<p class="email-text">Dear {{ $inquiry->name }},</p>

<p class="email-text">Your viewing request has been rescheduled to a new time.</p>

<div class="property-info">
    <h3>Property Details</h3>
    <p><strong>Property:</strong> {{ $propertyName }}</p>
    <p><strong>New Scheduled Time:</strong> {{ $newTime->format('F j, Y \a\t g:i A') }}</p>
</div>

@if($rescheduleMessage)
<div class="property-info">
    <h3>Message</h3>
    <p>{{ $rescheduleMessage }}</p>
</div>
@endif

<p class="email-text">Please confirm if this new time works for you by replying to this email.</p>

<table width="100%" cellpadding="0" cellspacing="0" style="margin: 1rem 0;">
    <tr>
        <td align="center">
            <a href="{{ url('/properties/' . $inquiry->property->id) }}" class="button" style="display: inline-block; padding: 0.875rem 1rem; background-color: #3E5F44; color: #ffffff; text-decoration: none; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; text-align: center; border: 2px solid #3E5F44;">
                View Property Details
            </a>
        </td>
    </tr>
</table>

<p class="email-text">Thank you for your understanding!</p>
@endsection
