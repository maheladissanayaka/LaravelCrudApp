

@extends('templates.admin-master')
@section('header_content')
<title>Dashboard</title>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body text-center p-5">
            <h1 class="card-title fw-bold text-primary mb-3">
                <i class="bi bi-speedometer2 me-2"></i> Welcome to the Admin Dashboard
            </h1>
            <p class="card-text text-muted fs-5">
                Manage events, users, and settings easily using the menu on the left.
            </p>
        </div>
    </div>
</div>
@endsection

@section('optional_scripts')
@endsection
