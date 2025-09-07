@extends('templates.admin-master')
@section('header_content')
<title>Event List</title>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
            <h4 class="mb-0"><i class="bi bi-calendar-event me-2"></i> Manage Events</h4>
            <a href="{{ url('/events/create') }}" class="btn btn-light btn-sm fw-bold">
                <i class="bi bi-plus-circle me-1"></i> Create New Event
            </a>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Importance</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                        <tr>
                            <td class="fw-semibold">{{ $event->name }}</td>
                            <td>{{ $event->description }}</td>
                            <td>
                                @if($event->priority == 'High')
                                    <span class="badge bg-danger">{{ $event->priority }}</span>
                                @elseif($event->priority == 'Medium')
                                    <span class="badge bg-warning text-dark">{{ $event->priority }}</span>
                                @else
                                    <span class="badge bg-success">{{ $event->priority }}</span>
                                @endif
                            </td>
                            <td>{{ $event->event_date }}</td>
                            <td class="text-center">
                                <a href="{{ url('/events/update/'.$event->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="{{ url('/events/delete/'.$event->id) }}" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
