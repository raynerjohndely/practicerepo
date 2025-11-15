@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">

    <h2 class="fw-bold mb-1">Room Choices For You</h2>
    <p class="text-muted">Choose from a variety of available room options</p>

    @if($rooms->isEmpty())
        <p>No rooms available right now.</p>
    @else
        <div class="row mt-4">

            @foreach($rooms as $room)
                <div class="col-lg-4 col-md-6 mb-5">
                    <a href="{{ route('student.room.show', $room) }}" class="text-decoration-none text-dark">
                        <div class="card shadow-sm border-0">
                            
                            {{-- Carousel --}}
                            @if($room->photos->isNotEmpty())
                                <div id="carouselDashboard{{ $room->id }}" class="carousel slide" data-bs-ride="carousel">

                                    <div class="carousel-inner">
                                        @foreach($room->photos as $index => $photo)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $photo->path) }}"
                                                     class="card-img-top"
                                                     style="height:250px; object-fit:cover; border-radius:10px;">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <img src="/images/default.jpg"
                                     class="card-img-top"
                                     style="height:250px; object-fit:cover; border-radius:10px;">
                            @endif

                            <div class="p-3">

                                <h5 class="fw-bold">{{ $room->name }}</h5>
                                <p class="text-muted">{{ Str::limit($room->description, 100) }}</p>

                                <div class="bg-light p-2 rounded text-center small mb-2">
                                    {{ $room->location }}
                                </div>

                                <div class="fw-bold">
                                    ₱{{ number_format($room->price, 2) }}
                                </div>

                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    @endif

</div>
@endsection
