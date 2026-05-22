@extends('layouts.admin')

@section('header', 'Inquiry Details')

@section('content')

@php
$documentTypeNames = [
    'proof_income' => 'Proof of Income & Employment',
    'proof_billing' => 'Proof of Billing',
    'valid_ids' => 'Valid Government IDs',
    'birth_marriage_cert' => 'Birth/Marriage Certificate'
];
@endphp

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

    .inquiry-container {
        background: linear-gradient(180deg, var(--cream) 0%, var(--warm-cream) 100%);
        min-height: 100vh;
        padding: 1rem 0;
    }

    .content-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.1);
        margin: 0 auto;
        max-width: 6xl;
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

    .page-subtitle {
        color: #6b7280;
        font-size: 1rem;
        font-weight: 500;
    }

    .inquiry-card {
        background: white;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(62, 95, 68, 0.08);
    }

    .inquiry-header {
        text-align: left;
        padding-bottom: 1.5rem;
    }

    .inquiry-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .status-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 0.25rem;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    margin-left: 1rem;
    position: relative;
}

    .status-pending { background: #fbd38d; color: #9c4221; }
    .status-confirmed { background: #9ae6b4; color: #2f855a; }
    .status-declined { background: #feb2b2; color: #c53030; }
    .status-rescheduled { background: #d8b4fe; color: #6b21a8; }

    .details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.details-grid-row2 {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

    .detail-item {
        background: var(--warm-cream);
        border-radius: 0.75rem;
        padding: 1.25rem;
        border: 1px solid rgba(62, 95, 68, 0.1);
    }

    .detail-item-message {
    background: var(--warm-cream);
    border-radius: 0.75rem;
    padding: 1.25rem;
    border: 1px solid rgba(62, 95, 68, 0.1);
    display: flex;
    flex-direction: column;
    height: 200px; /* Fixed height */
}

.detail-item-message .message-content {
    flex: 1;
    min-height: 0; /* Allow shrinking */
    margin: 0;
    border: 1px solid rgba(62, 95, 68, 0.1);
    border-radius: 0.5rem;
    padding: 1rem;
    background: white;
    overflow-y: auto;
}

    .detail-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 500;
        color: var(--dark-sage);
        line-height: 1.6;
    }

    .property-link {
        color: var(--accent-sage);
        font-weight: 600;
        text-decoration: underline;
    }

    .property-link:hover {
        color: var(--dark-sage);
    }

    .message-section {
        background: var(--warm-cream);
        border-radius: 0.75rem;
        padding: 1.75rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(62, 95, 68, 0.1);
    }

    .message-header {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--sage);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .message-content {
        background: white;
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0.5rem;
        padding: 1.25rem;
        font-size: 1rem;
        color: var(--dark-sage);
        line-height: 1.6;
        min-height: 120px;
        max-height: 320px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .actions-section {
        display: flex;
        gap: 1.25rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-confirm,
    .btn-decline,
    .btn-reschedule,
    .btn-change-status,
    .btn-secondary {
        padding: 1rem 2rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
        min-width: 140px;
        justify-content: center;
        transition: background-color 0.2s ease;
    }

    .btn-confirm { 
        background: var(--sage);
        color: white; 
    }
    .btn-confirm:hover {
        background: var(--dark-sage);
    }
    
    .btn-decline { 
        background: #fbeaea; 
        color: var(--dark-red); 
        border: 2px solid var(--dark-red); 
    }
    .btn-decline:hover {
        background: #f9d5d5;
    }
    
    .btn-reschedule { 
        background: #fff8e1; 
        color: #b8860b; 
        border: 2px solid #b8860b; 
    }
    .btn-reschedule:hover {
        background: #ffefcc;
    }
    
    .btn-change-status { 
        background: #e3f2fd; 
        color: #1976d2; 
        border: 2px solid #1976d2; 
    }
    .btn-change-status:hover {
        background: #bbdefb;
    }
    
    .btn-secondary { 
        background: #f8f9fa; 
        color: var(--sage); 
        border: 2px solid var(--sage); 
    }
    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal-content {
        background: #fff;
        padding: 2rem;
        border-radius: 1rem;
        width: 90%;
        max-width: 500px;
        border: 1px solid rgba(62, 95, 68, 0.1);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 1rem;
    }

    .modal-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-sage);
        margin: 0;
    }

    .modal-close {
        font-size: 1.75rem;
        font-weight: 400;
        color: #6b7280;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
        line-height: 1;
    }

    .modal-footer {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 1.5rem;
    }

    .form-group { margin-bottom: 1.5rem; }
    .form-group label { 
        display: block; 
        margin-bottom: 0.5rem; 
        font-weight: 600; 
        color: var(--sage); 
        font-size: 0.875rem;
    }
    .form-control { 
        width: 100%; 
        padding: 0.875rem; 
        border: 2px solid rgba(62, 95, 68, 0.1); 
        border-radius: 0.5rem; 
        font-size: 1rem; 
        font-family: inherit;
    }
    .form-control:focus { 
        outline: none; 
        border-color: var(--sage); 
        box-shadow: 0 0 0 3px rgba(62, 95, 68, 0.1);
    }

    .grid {
        display: grid;
    }
    .grid-cols-1 {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
    @media (min-width: 768px) {
        .md\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .lg\:grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    .gap-4 {
        gap: 1rem;
    }
    
    .document-card {
        background: white;
        border-radius: 0;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }
    .document-card:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .document-preview {
        position: relative;
        cursor: pointer;
        overflow: hidden;
    }

    .document-preview .preview-image {
        width: 100%;
        height: 12rem;
        object-fit: cover;
    }

    .document-preview .preview-placeholder {
        width: 100%;
        height: 12rem;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .document-preview .hover-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0);
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .document-preview:hover .hover-overlay {
        background: rgba(0, 0, 0, 0.3);
    }

    .document-preview .hover-icon {
        opacity: 0;
        transition: opacity 0.2s ease;
        width: 2rem;
        height: 2rem;
        color: white;
    }

    .document-preview:hover .hover-icon {
        opacity: 1;
    }

    .document-info {
        padding: 0.75rem;
        margin-top: -0.5rem;
    }

    .document-title {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }

    .document-filename {
        font-size: 0.75rem;
        color: #6b7280;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Improved modal styles */
    #documentModal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        opacity: 1;
    }

    .modal-document-container {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        width: auto;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        transform: scale(1);
    }

    .modal-document-content {
        position: relative;
        background: transparent;
        border-radius: 0;
        overflow: visible;
        max-width: 90vw;
        max-height: 90vh;
    }

    .modal-document-header {
        position: absolute;
        top: -20px;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 0.75rem 1.25rem;
        border-radius: 0;
        backdrop-filter: blur(10px);
        z-index: 10;
    }

    .modal-document-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: white;
        margin: 0 0 0.25rem 0;
    }

    .modal-document-filename {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.8);
        margin: 0;
    }

    .modal-document-viewer {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        max-width: 90vw;
        max-height: 90vh;
    }

    .modal-document-viewer img {
        max-width: 90vw;
        max-height: 90vh;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 0;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
        opacity: 0.9;
    }

    .modal-document-viewer iframe {
        width: 90vw;
        height: 90vh;
        border: none;
        border-radius: 0;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
        background: white;
        opacity: 0.9;
    }

    .modal-document-placeholder {
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 3rem;
        border-radius: 0;
        text-align: center;
        backdrop-filter: blur(10px);
        opacity: 0.9;
    }

    .modal-document-placeholder .text-gray-400 {
        color: rgba(255, 255, 255, 0.6) !important;
    }

    .modal-document-placeholder .text-gray-600 {
        color: rgba(255, 255, 255, 0.8) !important;
    }

    .modal-close-btn {
        position: fixed;
        top: 2rem;
        right: 2rem;
        z-index: 10001;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        border-radius: 50%;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.2);
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .modal-close-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.4);
        transform: scale(1.1);
    }

    .modal-nav-btn {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10001;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        border-radius: 50%;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.2);
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .modal-nav-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-50%) scale(1.1);
    }

    .modal-nav-prev {
        left: 2rem;
    }

    .modal-nav-next {
        right: 2rem;
    }

    .modal-download-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 10001;
        background: rgba(37, 99, 235, 0.9);
        color: white;
        padding: 0.875rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-download-btn:hover {
        background: rgba(29, 78, 216, 0.95);
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(37, 99, 235, 0.4);
        color: white;
        text-decoration: none;
    }

    .modal-document-counter {
        position: fixed;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.875rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.1);
        z-index: 10001;
    }

    .modal-open {
        overflow: hidden;
    }

    .hidden {
        display: none !important;
    }
</style>

<div class="inquiry-container">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inquiry-card">
            <div class="inquiry-header">
                <h2 class="inquiry-title">{{ $inquiry->name }}</h2>
                    <span class="status-badge status-{{ strtolower($inquiry->status) }}">
                        {{ $inquiry->status }}
                    </span>
                </div>

                <div class="details-grid">
    <!-- Row 1: Email, Phone, Scheduled Time, Received At -->
    <div class="detail-item">
        <div class="detail-label">Email Address</div>
        <div class="detail-value">{{ $inquiry->email }}</div>
    </div>

    <div class="detail-item">
        <div class="detail-label">Phone Number</div>
        <div class="detail-value">{{ $inquiry->phone ?? 'Not provided' }}</div>
    </div>

    @if($inquiry->scheduled_at || ($inquiry->viewing_date && $inquiry->viewing_time))
    <div class="detail-item">
        <div class="detail-label">Scheduled Time</div>
        <div class="detail-value">
            @if($inquiry->scheduled_at)
                {{ \Carbon\Carbon::parse($inquiry->scheduled_at)->format('M d, Y g:i A') }}
            @elseif($inquiry->viewing_date && $inquiry->viewing_time)
                {{ \Carbon\Carbon::parse($inquiry->viewing_date . ' ' . $inquiry->viewing_time)->format('M d, Y g:i A') }}
            @endif
            @if($inquiry->status === 'Pending')
                <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem;">(Awaiting confirmation)</div>
            @endif
        </div>
    </div>
    @else
    <div class="detail-item">
        <div class="detail-label">Scheduled Time</div>
        <div class="detail-value">Not scheduled</div>
    </div>
    @endif

    <div class="detail-item">
        <div class="detail-label">Received At</div>
        <div class="detail-value">
            {{ $inquiry->created_at->format('M d, Y g:i A') }}
        </div>
    </div>
</div>

<div class="details-grid-row2">
    <!-- Row 2: Property Interest, Customer Message -->
    <div class="detail-item">
        <div class="detail-label">Property Interest</div>
        <div class="detail-value">
            <a href="{{ route('admin.properties.show', $inquiry->property) }}" class="property-link">
                {{ $inquiry->property->house_model_name }} in {{ $inquiry->property->subdivision_name }}
            </a>
            <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                {{ $inquiry->property->subdivision->location ?? 'Location not specified' }}
            </div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                ₱{{ number_format($inquiry->property->price, 0) }}
            </div>
        </div>
    </div>

    <div class="detail-item-message">
        <div class="detail-label">Customer Message</div>
        <div class="message-content">{{ $inquiry->message }}</div>
    </div>
</div>

            <!-- Documents Section -->
            @if($inquiry->documents && count($inquiry->documents) > 0)
            <div class="message-section">
                <div class="message-header">Submitted Documents</div>
                <div class="detail-value" style="margin-bottom: 1rem;">
                    <strong>Occupation Type:</strong> 
                    {{ ucfirst(str_replace('_', ' ', $inquiry->occupation_type)) }}
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($inquiry->documents as $document)
                    <div class="document-card">
                        @php
                            $displayName = $documentTypeNames[$document->document_type] ?? ucfirst(str_replace('_', ' ', $document->document_type));
                            $fileExtension = strtolower(pathinfo($document->original_name, PATHINFO_EXTENSION));
                            $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $isPdf = $fileExtension === 'pdf';
                        @endphp
                        
                        <!-- Document Preview -->
                        <div class="document-preview" onclick="openDocumentModal('{{ route('admin.inquiries.download', ['inquiry' => $inquiry->id, 'document' => $document->id, 'preview' => 1]) }}', '{{ addslashes($displayName) }}', '{{ addslashes($document->original_name) }}', '{{ route('admin.inquiries.download', ['inquiry' => $inquiry->id, 'document' => $document->id]) }}')">
                            @if($isImage)
                                <img src="{{ route('admin.inquiries.download', ['inquiry' => $inquiry->id, 'document' => $document->id, 'preview' => 1]) }}" 
                                     alt="{{ $displayName }}" 
                                     class="preview-image">
                            @elseif($isPdf)
                                <div class="preview-placeholder" style="background: #fef2f2;">
                                    <div style="text-align: center;">
                                        <svg style="width: 4rem; height: 4rem; color: #ef4444; margin: 0 auto 0.5rem;" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p style="color: #dc2626; font-weight: 500;">PDF Document</p>
                                    </div>
                                </div>
                            @else
                                <div class="preview-placeholder" style="background: #f9fafb;">
                                    <div style="text-align: center;">
                                        <svg style="width: 4rem; height: 4rem; color: #6b7280; margin: 0 auto 0.5rem;" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p style="color: #374151; font-weight: 500;">{{ strtoupper($fileExtension) }} Document</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Hover overlay -->
                            <div class="hover-overlay">
                                <div class="hover-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Document Info -->
                        <div class="document-info">
                            <p class="document-title">{{ $displayName }}</p>
                            <p class="document-filename">{{ $document->original_name }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Document Modal -->
            <div id="documentModal">
                <div class="modal-document-container">
                    <!-- Document Content -->
                    <div class="modal-document-content">
                        <!-- Document Header (floating above image) -->
                        <div class="modal-document-header">
                            <h3 id="modalDocumentType" class="modal-document-title"></h3>
                            <p id="modalFileName" class="modal-document-filename"></p>
                        </div>
                        
                        <!-- Document Viewer -->
                        <div class="modal-document-viewer">
                            <img id="modalImage" src="" alt="" class="hidden" style="transition: opacity 0.3s ease;">
                            <iframe id="modalPdf" src="" class="hidden" style="transition: opacity 0.3s ease;"></iframe>
                            <div id="modalOther" class="modal-document-placeholder hidden" style="transition: opacity 0.3s ease;">
                                <div style="color: rgba(255, 255, 255, 0.6); margin-bottom: 1rem;">
                                    <svg style="width: 6rem; height: 6rem; margin: 0 auto;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.125rem;">Preview not available for this file type</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Controls -->
                <!-- Close Button -->
                <button onclick="closeDocumentModal()" class="modal-close-btn" title="Close (Esc)">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                
                <!-- Navigation Arrows (only show if multiple documents) -->
                @if(count($inquiry->documents) > 1)
                <button onclick="prevDocument()" class="modal-nav-btn modal-nav-prev" title="Previous (←)">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button onclick="nextDocument()" class="modal-nav-btn modal-nav-next" title="Next (→)">
                    <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                @endif
                
                <!-- Download Button -->
                <a id="modalDownloadBtn" href="" class="modal-download-btn" title="Download Document">
                    <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Download</span>
                </a>
                
                <!-- Document Counter (only show if multiple documents) -->
                @if(count($inquiry->documents) > 1)
                <div id="modalCounter" class="modal-document-counter"></div>
                @endif
            </div>
            @endif

            <!-- ACTION BUTTONS -->
            <div class="actions-section">
                @if($inquiry->status_change_count == 0)
                    <!-- Show action buttons for first time -->
                    <button type="button" class="btn-confirm" onclick="openConfirmModal()">
                        Confirm Viewing
                    </button>

                    <button type="button" class="btn-decline" onclick="openDeclineModal()">
                        Decline Viewing
                    </button>

                    <button type="button" class="btn-reschedule" onclick="openRescheduleModal()">
                        Reschedule
                    </button>
                @else
                    <!-- Show change status button for subsequent changes -->
                    <button type="button" class="btn-change-status" onclick="showStatusChangeConfirmation()">
                        Change Inquiry Status
                    </button>
                    
                    <!-- Hidden action buttons (shown after confirmation) -->
                    <div id="status-action-buttons" style="display: none;">
                        <button type="button" class="btn-confirm" onclick="openConfirmModal()">
                            Confirm Viewing
                        </button>

                        <button type="button" class="btn-decline" onclick="openDeclineModal()">
                            Decline Viewing
                        </button>

                        <button type="button" class="btn-reschedule" onclick="openRescheduleModal()">
                            Reschedule
                        </button>
                    </div>
                @endif

                <a href="{{ route('admin.inquiries.index') }}" class="btn-secondary">Back to Inquiries</a>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Modal -->
<div id="confirmModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Viewing</h3>
            <button type="button" class="modal-close" onclick="closeConfirmModal()">&times;</button>
        </div>
        <form id="confirmForm" action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Confirmed">
            <div class="form-group">
                <label for="confirm_message">Message (Optional)</label>
                <textarea id="confirm_message" name="confirm_message" class="form-control" rows="4" 
                          placeholder="Add a personal message for the customer...">{{ old('confirm_message') }}</textarea>
                <small class="form-text text-muted">This message will be sent to the customer via email.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeConfirmModal()">Cancel</button>
                <button type="button" class="btn-confirm" onclick="confirmAction('confirm')">Confirm Viewing</button>
            </div>
        </form>
    </div>
</div>

<!-- Reschedule Modal -->
<div id="rescheduleModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Reschedule Viewing</h3>
            <button type="button" class="modal-close" onclick="closeRescheduleModal()">&times;</button>
        </div>
        <form id="rescheduleForm" action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Rescheduled">
            <div class="form-group">
                <label for="reschedule_date">New Date</label>
                <input type="date" id="reschedule_date" name="scheduled_date" class="form-control" required 
                       min="{{ date('Y-m-d') }}" value="{{ old('scheduled_date', $inquiry->scheduled_at ? date('Y-m-d', strtotime($inquiry->scheduled_at)) : '') }}">
            </div>
            <div class="form-group">
                <label for="reschedule_time">New Time <span style="font-weight: 500; color: #6b7280;">(9am to 2pm ONLY)</span></label>
                <input type="time" id="reschedule_time" name="scheduled_time" class="form-control" required 
                       value="{{ old('scheduled_time', $inquiry->scheduled_at ? date('H:i', strtotime($inquiry->scheduled_at)) : '09:00') }}">
            </div>
            <div class="form-group">
                <label for="reschedule_message">Message (Optional)</label>
                <textarea id="reschedule_message" name="reschedule_message" class="form-control" rows="4" 
                          placeholder="Add a personal message for the customer...">{{ old('reschedule_message') }}</textarea>
                <small class="form-text text-muted">This message will be sent to the customer via email.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeRescheduleModal()">Cancel</button>
                <button type="button" class="btn-confirm" onclick="confirmAction('reschedule')">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Decline Modal -->
<div id="declineModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Reason for Declining</h3>
            <button type="button" class="modal-close" onclick="closeDeclineModal()">&times;</button>
        </div>
        <form id="declineForm" action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Declined">
            <div class="form-group">
                <textarea id="decline_reason" name="decline_reason" class="form-control" rows="4" required 
                          placeholder="Please provide a reason for declining this viewing request...">{{ old('decline_reason') }}</textarea>
                <small class="form-text text-muted">This message will be sent to the customer via email.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeDeclineModal()">Cancel</button>
                <button type="button" class="btn-decline" onclick="confirmAction('decline')">Decline Viewing</button>
            </div>
        </form>
    </div>
</div>

<script>
// Document navigation variables
const documents = [
    @if($inquiry->documents && count($inquiry->documents) > 0)
    @foreach($inquiry->documents as $doc)
    {
        id: {{ $doc->id }},
        previewUrl: "{{ route('admin.inquiries.download', ['inquiry' => $inquiry->id, 'document' => $doc->id, 'preview' => 1]) }}",
        downloadUrl: "{{ route('admin.inquiries.download', ['inquiry' => $inquiry->id, 'document' => $doc->id]) }}",
        title: "{{ addslashes($documentTypeNames[$doc->document_type] ?? ucfirst(str_replace('_', ' ', $doc->document_type))) }}",
        fileName: "{{ addslashes($doc->original_name) }}",
        type: "{{ $doc->document_type }}"
    }{{ !$loop->last ? ',' : '' }}
    @endforeach
    @endif
];
let currentDocumentIndex = 0;

function openDocumentModal(previewUrl, title, fileName, downloadUrl) {
    // Find the document index
    currentDocumentIndex = documents.findIndex(doc => doc.previewUrl === previewUrl);
    if (currentDocumentIndex === -1) {
        currentDocumentIndex = 0;
    }
    
    // Update modal content
    document.getElementById('modalDocumentType').textContent = title;
    document.getElementById('modalFileName').textContent = fileName;
    document.getElementById('modalDownloadBtn').href = downloadUrl;
    
    // Show appropriate content based on file type
    const fileExtension = fileName.split('.').pop().toLowerCase();
    const modalImage = document.getElementById('modalImage');
    const modalPdf = document.getElementById('modalPdf');
    const modalOther = document.getElementById('modalOther');
    
    // Hide all content first
    modalImage.classList.add('hidden');
    modalPdf.classList.add('hidden');
    modalOther.classList.add('hidden');
    
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension)) {
        modalImage.src = previewUrl;
        modalImage.alt = title;
        modalImage.classList.remove('hidden');
    } else if (fileExtension === 'pdf') {
        // Use preview URL for PDF iframe to prevent auto-download
        modalPdf.src = previewUrl;
        modalPdf.classList.remove('hidden');
    } else {
        modalOther.classList.remove('hidden');
    }
    
    // Update counter if multiple documents
    const modalCounter = document.getElementById('modalCounter');
    if (modalCounter && documents.length > 1) {
        modalCounter.textContent = `${currentDocumentIndex + 1} / ${documents.length}`;
        modalCounter.style.display = 'block';
    } else if (modalCounter) {
        modalCounter.style.display = 'none';
    }
    
    // Show navigation buttons only if multiple documents
    const prevBtn = document.querySelector('.modal-nav-prev');
    const nextBtn = document.querySelector('.modal-nav-next');
    if (documents.length > 1) {
        if (prevBtn) prevBtn.style.display = 'flex';
        if (nextBtn) nextBtn.style.display = 'flex';
    } else {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
    }
    
    // Show the modal
    const modal = document.getElementById('documentModal');
    modal.style.display = 'flex';
    document.body.classList.add('modal-open');
}

function showDocument(index) {
    const doc = documents[index];
    const modalDocumentType = document.getElementById('modalDocumentType');
    const modalFileName = document.getElementById('modalFileName');
    const modalImage = document.getElementById('modalImage');
    const modalPdf = document.getElementById('modalPdf');
    const modalOther = document.getElementById('modalOther');
    const modalDownloadBtn = document.getElementById('modalDownloadBtn');
    const modalCounter = document.getElementById('modalCounter');
    
    // Update document info
    modalDocumentType.textContent = doc.title;
    modalFileName.textContent = doc.fileName;
    modalDownloadBtn.href = doc.downloadUrl; // Use download URL for download button
    
    // Update counter
    if (modalCounter && documents.length > 1) {
        modalCounter.textContent = `${index + 1} / ${documents.length}`;
    }
    
    // Hide all content
    modalImage.classList.add('hidden');
    modalPdf.classList.add('hidden');
    modalOther.classList.add('hidden');
    
    const fileExtension = doc.fileName.split('.').pop().toLowerCase();
    
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension)) {
        modalImage.src = doc.previewUrl; // Use preview URL for images
        modalImage.alt = doc.title;
        modalImage.classList.remove('hidden');
    } else if (fileExtension === 'pdf') {
        modalPdf.src = doc.previewUrl; // Use preview URL for PDFs
        modalPdf.classList.remove('hidden');
    } else {
        modalOther.classList.remove('hidden');
    }
}

function prevDocument() {
    if (documents.length > 1) {
        currentDocumentIndex = (currentDocumentIndex - 1 + documents.length) % documents.length;
        showDocument(currentDocumentIndex);
    }
}

function nextDocument() {
    if (documents.length > 1) {
        currentDocumentIndex = (currentDocumentIndex + 1) % documents.length;
        showDocument(currentDocumentIndex);
    }
}

function closeDocumentModal() {
    const modal = document.getElementById('documentModal');
    
    modal.style.display = 'none';
    document.body.classList.remove('modal-open');
    
    // Clear image sources to prevent memory issues
    document.getElementById('modalImage').src = '';
    document.getElementById('modalPdf').src = '';
}

// Enhanced event listeners
document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('documentModal');
    if (modal.style.display === 'flex') {
        switch(event.key) {
            case 'Escape':
                closeDocumentModal();
                break;
            case 'ArrowLeft':
                event.preventDefault();
                prevDocument();
                break;
            case 'ArrowRight':
                event.preventDefault();
                nextDocument();
                break;
        }
    }
});

// Close modal when clicking on the dark background
document.getElementById('documentModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeDocumentModal();
    }
});

// Prevent image drag
document.addEventListener('dragstart', function(event) {
    if (event.target.tagName === 'IMG' && event.target.closest('#documentModal')) {
        event.preventDefault();
    }
});

// Confirm modal functions
function openConfirmModal() {
    document.getElementById('confirmModal').style.display = 'flex';
}

function closeConfirmModal() {
    document.getElementById('confirmModal').style.display = 'none';
}

// Reschedule modal functions
function openRescheduleModal() {
    document.getElementById('rescheduleModal').style.display = 'flex';
}

function closeRescheduleModal() {
    document.getElementById('rescheduleModal').style.display = 'none';
}

// Decline modal functions
function openDeclineModal() {
    document.getElementById('declineModal').style.display = 'flex';
}

function closeDeclineModal() {
    document.getElementById('declineModal').style.display = 'none';
}

// Confirmation dialog function
function confirmAction(action) {
    let message = '';
    let formId = '';
    
    switch(action) {
        case 'confirm':
            message = 'Are you sure you want to confirm this viewing?';
            formId = 'confirmForm';
            break;
        case 'reschedule':
            message = 'Are you sure you want to reschedule this viewing?';
            formId = 'rescheduleForm';
            break;
        case 'decline':
            // Check if decline reason is provided
            const declineReason = document.getElementById('decline_reason').value.trim();
            if (!declineReason) {
                alert('Please provide a reason for declining this viewing request.');
                document.getElementById('decline_reason').focus();
                return;
            }
            message = 'Are you sure you want to decline this viewing?';
            formId = 'declineForm';
            break;
    }
    
    if (confirm(message)) {
        document.getElementById(formId).submit();
    }
}

// Close modal when clicking outside
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmModal();
    }
});

document.getElementById('rescheduleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRescheduleModal();
    }
});

document.getElementById('declineModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeclineModal();
    }
});

// Status change confirmation function
function showStatusChangeConfirmation() {
    if (confirm('Are you sure you want to change the inquiry status?')) {
        // Show the hidden action buttons
        document.getElementById('status-action-buttons').style.display = 'block';
        // Hide the change status button
        document.querySelector('.btn-change-status').style.display = 'none';
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('confirmModal').style.display === 'flex') {
        closeConfirmModal();
    }
    if (e.key === 'Escape' && document.getElementById('rescheduleModal').style.display === 'flex') {
        closeRescheduleModal();
    }
    if (e.key === 'Escape' && document.getElementById('declineModal').style.display === 'flex') {
        closeDeclineModal();
    }
});

// Handle form submission
document.getElementById('rescheduleForm').addEventListener('submit', function(e) {
    const date = document.getElementById('reschedule_date').value;
    const time = document.getElementById('reschedule_time').value;
    
    if (date && time) {
        const existingInput = document.querySelector('input[name="scheduled_at"]');
        if (existingInput) existingInput.remove();
        
        const datetimeInput = document.createElement('input');
        datetimeInput.type = 'hidden';
        datetimeInput.name = 'scheduled_at';
        datetimeInput.value = date + ' ' + time + ':00';
        this.appendChild(datetimeInput);
    } else {
        e.preventDefault();
        alert('Please select both date and time');
    }
});

// Enforce admin reschedule time window 09:00–14:00 and keep minutes modifiable
(function initAdminRescheduleTimeLimits(){
    const dateEl = document.getElementById('reschedule_date');
    const timeEl = document.getElementById('reschedule_time');
    if (!dateEl || !timeEl) return;

    const applyBounds = () => {
        timeEl.min = '09:00';
        timeEl.max = '14:00';

        const todayStr = new Date().toISOString().split('T')[0];
        if (dateEl.value === todayStr) {
            const now = new Date();
            const h = now.getHours();
            const m = now.getMinutes();
            if (h < 9) {
                timeEl.min = '09:00';
            } else if (h >= 14) {
                // Past business hours: set min just above max to effectively block
                timeEl.min = '14:01';
                timeEl.max = '14:01';
            } else {
                timeEl.min = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}`;
                timeEl.max = '14:00';
            }
        }
    };

    const clampValue = () => {
        if (!timeEl.value) return;
        const min = timeEl.min || '09:00';
        const max = timeEl.max || '14:00';
        let [hh, mm] = timeEl.value.split(':').map(Number);
        if (isNaN(hh) || isNaN(mm)) return;
        let candidate = `${String(hh).padStart(2,'0')}:${String(mm).padStart(2,'0')}`;
        if (candidate < min) candidate = min;
        if (candidate > max) candidate = max;
        timeEl.value = candidate;
    };

    // Initialize
    applyBounds();
    clampValue();

    // React to date/time changes
    dateEl.addEventListener('change', () => { applyBounds(); clampValue(); });
    ['input','change','blur'].forEach(evt => timeEl.addEventListener(evt, clampValue));
})();
</script>
@endsection