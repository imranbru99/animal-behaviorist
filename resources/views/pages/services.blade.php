@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calmtrail offers dog reactivity consults, puppy socialization plans, feline litter issues, separation distress coaching, multi-pet conflict work, and virtual progress check-ins across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['reactivity-consult','Reactivity Consult','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
                ['puppy-socialization','Puppy Socialization Plan','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['feline-behavior','Feline Behavior Consult','https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=1600&q=80'],
                ['separation-distress','Separation Distress Plan','https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=1600&q=80'],
                ['multi-pet-conflict','Multi-Pet Conflict','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
                ['virtual-progress','Virtual Progress Check','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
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
