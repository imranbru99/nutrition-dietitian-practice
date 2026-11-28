@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nourishspan offers medical nutrition therapy, sports nutrition, GI-aware coaching, weight-inclusive counseling, corporate workshops, and telehealth follow-ups across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['medical-nutrition-therapy','Medical Nutrition Therapy','https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80'],
                ['sports-nutrition','Sports Nutrition','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['gi-aware-coaching','GI-Aware Coaching','https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1600&q=80'],
                ['weight-inclusive-counseling','Weight-Inclusive Counseling','https://images.unsplash.com/photo-1466637574441-749b8f2b7d3e?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-workshop','Corporate Workshop','https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80'],
                ['telehealth-follow-up','Telehealth Follow-Up','https://images.unsplash.com/photo-1493770348161-369560ae357d?auto=format&fit=crop&w=1600&q=80'],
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
