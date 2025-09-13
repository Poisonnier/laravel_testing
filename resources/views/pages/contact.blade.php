@extends('layouts.app')

@section('title', 'Contact Us')

<!-- @section('page_title', 'Get in Touch')
@section('page_subtitle', 'We would love to hear from you') -->
@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush
@section('content')
<div class="row">
    <div class="col-md-6">
        <h2>Contact Form</h2>
        <form>
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" id="name" class="form-control" placeholder="Enter your name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea id="message" rows="4" class="form-control" placeholder="Type your message"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>

    <div class="col-md-6">
        <h2>Our Office</h2>
        <p><strong>Address:</strong> 123 Laravel Street, PHP City</p>
        <p><strong>Email:</strong> contact@laravelapp.com</p>
        <p><strong>Phone:</strong> +63 912 345 6789</p>

        <div class="map mt-3">
            <iframe
                src="https://maps.google.com/maps?q=manila&t=&z=13&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="250"
                frameborder="0"
                style="border:0;"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    alert(11111)
</script>
@endpush