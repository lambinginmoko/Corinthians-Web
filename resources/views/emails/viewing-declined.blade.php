@extends('emails.notification')

@section('content')
<h2 class="email-title">Your Property Viewing Request Status</h2>

<p class="email-text">Dear {{ $inquiry->name }},</p>

<p class="email-text">We regret to inform you that your viewing request has been declined.</p>

<div class="property-info">
    <h3>Property Details</h3>
    <p><strong>Property:</strong> {{ $propertyName }}</p>
    <p><strong>Reason:</strong> {{ $inquiry->decline_reason ?: 'Currently unavailable for viewings' }}</p>
</div>

<p class="email-text">We apologize for any inconvenience this may cause. We encourage you to explore our other available properties.</p>

<table width="100%" cellpadding="0" cellspacing="0" style="margin: 1rem 0;">
    <tr>
        <td align="center">
            <a href="{{ url('/properties') }}" class="button" style="display: inline-block; padding: 0.875rem 1rem; background-color: #3E5F44; color: #ffffff; text-decoration: none; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; text-align: center; border: 2px solid #3E5F44;">
                Browse Other Properties
            </a>
        </td>
    </tr>
</table>

<p class="email-text">Thank you for your interest in our properties.</p>
@endsection
