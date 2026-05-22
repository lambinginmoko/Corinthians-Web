@extends('layouts.admin')

@section('header', 'Property Viewing Calendar')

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

    .calendar-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(62, 95, 68, 0.1);
        overflow: hidden;
        max-width: 7xl;
        margin: 2rem auto;
    }

    .calendar-header {
        background: var(--sage);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }

    .calendar-header h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .back-button {
        background: var(--accent-sage);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s ease;
        cursor: pointer;
        border: none;
    }

    .back-button:hover {
        background: var(--dark-sage);
    }

    #calendar {
        padding: 1.5rem 2rem 2rem 2rem;
        min-height: 700px;
    }

    /* FullCalendar custom styles */
    .fc-toolbar {
        background: var(--warm-cream);
        padding: 1rem 1.5rem;
        margin: 0 !important;
        border-bottom: 1px solid rgba(62, 95, 68, 0.1);
        border-radius: 0 0 1rem 1rem;
    }

    .fc-toolbar-title {
        color: var(--sage);
        font-weight: 700;
        font-size: 1.25rem;
    }

    .fc-button {
        background: var(--accent-sage) !important;
        border: none !important;
        color: white !important;
        border-radius: 0.5rem !important;
        font-weight: 600 !important;
        padding: 0.4rem 1rem !important;
        transition: background-color 0.2s ease !important;
    }

    .fc-button:hover {
        background: var(--dark-sage) !important;
    }

    .fc-day-today {
        background-color: var(--warm-cream) !important;
    }

    .fc-event {
        border: none;
        border-radius: 0.5rem;
        padding: 0.25rem 0.5rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .fc-event:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .no-events {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
        font-size: 1.125rem;
        font-weight: 500;
    }

    .no-events-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #d1d5db;
        user-select: none;
    }
</style>

<div class="calendar-container">
<div class="calendar-header">
    <div style="display: flex; align-items: center; gap: 2rem;">
        <h1 style="margin: 0;">Schedule</h1>
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; opacity: 0.9;">
        <span style="background: #CC9900; padding: 0.2rem 0.5rem; border-radius: 0.25rem; font-weight: 600;"></span>
            <span>Rescheduled</span>
        </div>
    </div>
    <a href="{{ route('admin.inquiries.index') }}" class="back-button" aria-label="Back to Inquiries">
        ← Back to Inquiries
    </a>
</div>

    @if(empty($events))
        <div class="no-events" role="alert" aria-live="polite">
            <div class="no-events-icon" aria-hidden="true">📅</div>
            <h3>No Scheduled Viewings</h3>
            <p>There are no scheduled property viewings to display.</p>
        </div>
    @else
        <div id="calendar"></div>
    @endif
</div>

@unless(empty($events))
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth'
            },
            scrollTime: '09:00:00',
            events: @json($events),
            eventClick: function(info) {
                info.jsEvent.preventDefault();
                if (info.event.url) {
                    window.location.href = info.event.url;
                }
            },
            eventDisplay: 'block',
            height: 'auto',
            dayMaxEvents: true,
            views: {
                timeGrid: {
                    dayMaxEvents: 6,
                    slotMinTime: '09:00:00',
                    slotMaxTime: '14:00:00'
                }
            },
            eventContent: function(arg) {
                var event = arg.event;
                var view = arg.view;
                var time = event.extendedProps.time || '';
                var inquirer = event.extendedProps.inquirer || '';
                var status = event.extendedProps.status || '';
                
                // Different display formats for different views
                if (view.type === 'dayGridMonth') {
                    // Month view: show time and inquirer name
                    return {
                        html: '<div style="font-size: 0.75rem; line-height: 1.2;">' +
                              '<div style="font-weight: 600;">' + time + '</div>' +
                              '<div style="margin-top: 2px;">' + inquirer + '</div>' +
                              '</div>'
                    };
                } else if (view.type === 'timeGridWeek') {
                    // Week view: show time and inquirer name
                    return {
                        html: '<div style="font-size: 0.8rem; line-height: 1.3;">' +
                              '<div style="font-weight: 600;">' + time + '</div>' +
                              '<div style="margin-top: 2px;">' + inquirer + '</div>' +
                              '</div>'
                    };
                } else if (view.type === 'timeGridDay') {
                    // Day view: show time and inquirer name
                    return {
                        html: '<div style="font-size: 0.85rem; line-height: 1.3;">' +
                              '<div style="font-weight: 600;">' + time + '</div>' +
                              '<div style="margin-top: 2px;">' + inquirer + '</div>' +
                              '</div>'
                    };
                }
                
                // Fallback to default
                return { html: event.title };
            }
        });
        calendar.render();
    });
</script>
@endunless
@endsection