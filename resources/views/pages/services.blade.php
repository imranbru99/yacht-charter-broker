@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Azurekeel provides charter briefs, marina desks, crew stacks, Bahamas-Keys itineraries, provisioning routing, and charter-week support for Fort Lauderdale and South Florida clients.</p>
        <div class="grid-3">
            @foreach([
                ['charter-brief','Charter Brief','https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1600&q=80'],
                ['marina-desk','Marina Desk','https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1600&q=80'],
                ['crew-stack','Crew Stack','https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80'],
                ['charter-itinerary','Charter Itinerary','https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?auto=format&fit=crop&w=1600&q=80'],
                ['provisioning-routing','Provisioning Routing','https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1600&q=80'],
                ['charter-week-support','Charter-Week Support','https://images.unsplash.com/photo-1599799177230-4f0f5f4d8d0e?auto=format&fit=crop&w=1600&q=80'],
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
