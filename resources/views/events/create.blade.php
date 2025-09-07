@extends('templates.admin-master')
@section('header_content')
<title>Create New Event</title>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Create New Event</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ url('/events/create') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="eventName" class="form-label fw-bold">Event Name</label>
                    <input type="text" class="form-control form-control-lg" name="name" id="eventName" placeholder="Enter event name">
                </div>
                <div class="mb-3">
                    <label for="eventDescription" class="form-label fw-bold">Event Description</label>
                    <textarea class="form-control form-control-lg" name="description" id="eventDescription" rows="3" placeholder="Write a brief description"></textarea>
                </div>
                <div class="mb-3">
                    <label for="eventImportance" class="form-label fw-bold">Event Importance</label>
                    <select class="form-select form-select-lg" name="priority" id="eventImportance">
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="eventDate" class="form-label fw-bold">Event Date</label>
                    <input type="date" class="form-control form-control-lg" name="event_date" id="eventDate">
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle me-1"></i> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
