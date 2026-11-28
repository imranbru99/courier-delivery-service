@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Swiftpocket offers same-day courier, scheduled office loops, medical specimen runs, legal document drops, warehouse will-calls, and multi-stop Eastside routes across metro Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['same-day-courier','Same-Day Courier','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['scheduled-loop','Scheduled Loop','https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1600&q=80'],
                ['medical-specimen','Medical Specimen','https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1600&q=80'],
                ['legal-document-drop','Legal Document Drop','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['warehouse-will-call','Warehouse Will-Call','https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1600&q=80'],
                ['multi-stop-route','Multi-Stop Route','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
