@extends('layouts.admin')

@section('content')

<style>
    :root {
        --cream: #FAF9EE;
        --sage: #3E5F44;
        --dark-sage: #2A4030;
        --accent-sage: #5A7B60;
        --accent-red: #B85450;
        --dark-red: #A13D39;
        --warm-cream: #F8F6F0;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
    }

    .page-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 0.25rem;
    }

    /* Invite Form Section */
    .invite-form {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .form-input-wrapper {
        flex: 1;
        max-width: 500px;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid rgba(62, 95, 68, 0.2);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: white;
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--sage);
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }

    .form-input::placeholder {
        color: #9ca3af;
    }

    .btn-invite {
        background: linear-gradient(135deg, var(--sage), var(--dark-sage));
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        border: 2px solid var(--dark-sage);
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.25);
        white-space: nowrap;
    }

    .btn-invite:hover {
        background: linear-gradient(135deg, var(--dark-sage), var(--sage));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(62, 95, 68, 0.35);
    }

    .error-message {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* Section Header */
    .section-header {
        margin-top: 1.25rem;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--sage);
        padding-bottom: 0.75rem;
    }

    /* Invites Grid - 3 columns */
    .invites-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .invite-card {
        background: var(--warm-cream);
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .invite-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }

    .invite-email {
        font-size: 1rem;
        font-weight: 700;
        color: var(--sage);
        margin-bottom: 1rem;
        word-break: break-word;
    }

    .invite-details {
        margin-bottom: 1.25rem;
        flex: 1;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
        color: #6b7280;
        gap: 0.5rem;
    }

    .detail-label {
        font-weight: 500;
        color: #374151;
    }

    .detail-value {
        text-align: right;
        color: #6b7280;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-accepted {
        background: #d1fae5;
        color: #065f46;
    }

    .status-expired {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-revoked {
        background: #e5e7eb;
        color: #374151;
    }

    .expires-text {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-top: 1.25rem;
    }

    /* Invite Actions */
    .invite-actions {
        display: flex;
        gap: 0;
        align-items: center;
    }
    .invite-actions form { display: inline-block; }

    .btn-action {
        flex: initial;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Resend button uses Pending status colors */
    .btn-resend {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #f59e0b;
    }

    .btn-resend:hover {
        background: #fde68a;
    }

    /* Revoke button uses Revoked status colors */
    .btn-revoke {
        background: #e5e7eb;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .btn-revoke:hover {
        background: #d1d5db;
    }

    /* Empty State */
    .no-invites {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
        grid-column: 1 / -1;
    }

    .no-invites-icon {
        width: 5rem;
        height: 5rem;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .no-invites h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: var(--sage);
    }

    .no-invites p {
        font-size: 1rem;
        line-height: 1.5;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .invites-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .invites-grid {
            grid-template-columns: 1fr;
        }

        .invite-form {
            flex-direction: column;
        }

        .form-input-wrapper {
            max-width: none;
        }

        .btn-invite {
            width: 100%;
        }
    }

    /* Pagination */
    .pagination-container {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }
</style>

@section('header', 'Agent Management')

{{-- Alerts are rendered by the layout header. Avoid duplicating here. --}}

<!-- Invite Form Section -->
    <form method="POST" action="{{ route('admin.invites.store') }}" class="invite-form">
        @csrf
        <div class="form-input-wrapper">
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                class="form-input" 
                placeholder="Enter agent email address"
                aria-label="Agent email"
            >
        </div>
        <button type="submit" class="btn-invite">Add Agent</button>
    </form>

<!-- Invites List Section -->
@if($invites->count() > 0)
    <div class="section-header">Agent Invitations</div>
    
    <div class="invites-grid">
        @foreach($invites as $invite)
            <div class="invite-card">
                <div class="invite-email">{{ $invite->email }}</div>

                <div class="invite-details">
                    <div style="color:#374151; font-size:0.875rem; margin-bottom:0.5rem;">
                        {{ $invite->created_at->format('M j, Y, g:i A') }}
                    </div>
                    <div>
                        <span class="status-badge
                            @if($invite->status === 'pending' && !$invite->isExpired()) status-pending
                            @elseif($invite->status === 'accepted') status-accepted
                            @elseif($invite->status === 'expired' || $invite->isExpired()) status-expired
                            @else status-revoked @endif">
                            @if($invite->status === 'pending' && !$invite->isExpired())
                                Pending
                            @elseif($invite->status === 'accepted')
                                Accepted
                            @elseif($invite->status === 'expired' || $invite->isExpired())
                                Expired
                            @else
                                {{ ucfirst($invite->status) }}
                            @endif
                        </span>
                    </div>
                    @if($invite->status === 'pending' && !$invite->isExpired())
                        <div class="expires-text">Expires {{ $invite->expires_at->diffForHumans() }}</div>
                    @endif
                </div>

                @if($invite->status === 'pending' && !$invite->isExpired())
                    <div class="invite-actions">
                        <form method="POST" action="{{ route('admin.invites.resend', $invite) }}">
                            @csrf
                            <button type="submit" class="btn-action btn-resend">Resend</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invites.revoke', $invite) }}">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="btn-action btn-revoke"
                                onclick="return confirm('Are you sure you want to revoke this invitation?')"
                            >
                                Revoke
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    @if($invites->hasPages())
        <div class="pagination-container">
            {{ $invites->links() }}
        </div>
    @endif
@else
    <div class="invites-grid">
        <div class="no-invites">
            <div class="no-invites-icon">
                <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h3>No Agent Invitations</h3>
            <p>Agent invitations will appear here once you send them.</p>
        </div>
    </div>
@endif

@endsection