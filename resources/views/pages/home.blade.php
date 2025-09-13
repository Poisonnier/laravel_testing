@extends('layouts.app')

@section('title', 'Home Page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush
{{-- @section('page_title', 'Hello World')
@section('page_subtitle', 'This is the home page of our Laravel app')--}}

@section('content')
    <div class="row">
        <div class="col-md-8">
            <h2>Main Content</h2>
            <p class="lead">This section comes from the home.blade.php file.</p>
            <a href="#" class="btn btn-primary">Learn More</a>
        </div>
        @push("mycss")
                <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        @endpush
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Sidebar</h5>
                    <p class="card-text">You can put extra content here.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    alert(1)
</script>
@endpush
