@extends('layouts.app')

@section('title', 'About Us')

<!-- @section('page_title', 'About Our Company')
@section('page_subtitle', 'Who we are and what we do') -->

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>Our Story</h2>
        <p>
            We are a Laravel-powered company that loves building modern web apps.
            Our mission is to make development simple and efficient using
            Laravel + Bootstrap.
        </p>
        <p>
            With years of experience, we specialize in full-stack development,
            cloud solutions, and modern UI design.
        </p>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Quick Facts</h5>
                <ul class="list-unstyled">
                    <li>Founded: 2020</li>
                    <li>Team: 15 developers</li>
                    <li>Clients: 100+ worldwide</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
