@extends('layouts.student')

@section('title', 'Message Landlord')

@section('content')
<div class="container py-4">
    <h3>Message {{ $landlord->name }}</h3>

    <p>Email: {{ $landlord->email }}</p>

    <form>
        <textarea class="form-control" rows="4" placeholder="Write your message..."></textarea>
        <button class="btn btn-primary mt-3">Send</button>
    </form>
</div>
@endsection
