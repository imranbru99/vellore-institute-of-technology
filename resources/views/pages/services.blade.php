@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vellorewell offers Campus Gateway Skills Diagnostic, Innovation Methods Coaching, Patent Review Block, Katpadi Lab Studio, Graduate Innovation Cohort, and Director Progress Review across Vellore, Katpadi, Arcot, Ranipet & Northern Tamil Nadu.</p>
        <div class="grid-3">
            @foreach([
                ['campus-gateway-skills-diagnostic','Campus Gateway Skills Diagnostic','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
                ['innovation-methods-coaching','Innovation Methods Coaching','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['patent-review-block','Patent Review Block','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['katpadi-lab-studio','Katpadi Lab Studio','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-innovation-cohort','Graduate Innovation Cohort','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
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
