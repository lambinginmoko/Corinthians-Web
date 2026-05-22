@extends('emails.notification')

@section('content')
<h2 class="email-title">New Agent Registration Verification</h2>

<p class="email-text">An agent has requested to register an account.</p>

<div class="property-info">
    <h3>Agent Details</h3>
    <p><strong>Name:</strong> {{ $agentName }}</p>
    <p><strong>Email:</strong> {{ $agentEmail }}</p>
    <p><strong>Verification Code:</strong> <span style="font-family: monospace; font-size: 1.25rem;">{{ $code }}</span></p>
    <p>Share this code with the agent through your secure channel so they can complete this action.</p>
    <p>If you did not expect this, you may ignore this email.</p>
@endsection


