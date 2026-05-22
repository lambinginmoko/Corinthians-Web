@extends('emails.notification')

@section('content')
<h2 class="email-title">You're Invited to Join as an Agent</h2>

<p class="email-text">Dear Agent,</p>

<p class="email-text">You have been invited to join our platform as an agent. Click the button below to accept your invitation and create your account.</p>

<div class="property-info">
    <h3>Invitation Details</h3>
    <p><strong>Email:</strong> {{ $invite->email }}</p>
    <p><strong>Invited by:</strong> {{ $invite->inviter->name }}</p>
    <p><strong>Expires:</strong> {{ $expiresAt }}</p>
</div>

<table width="100%" cellpadding="0" cellspacing="0" style="margin: 1.5rem 0;">
    <tr>
        <td align="center">
            <a href="{{ $acceptUrl }}" class="button" style="display: inline-block; padding: 0.875rem 1.5rem; background-color: #3E5F44; color: #ffffff; text-decoration: none; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; text-align: center; border: 2px solid #3E5F44;">
                Accept Invitation
            </a>
        </td>
    </tr>
</table>

<p class="email-text">If you did not expect this invitation, you can safely ignore this email.</p>

<p class="email-text">This invitation will expire on {{ $expiresAt }}.</p>
@endsection
