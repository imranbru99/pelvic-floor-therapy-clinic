@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">CoreHarbor provides pelvic floor evaluations, postpartum recovery care, bladder and bowel coaching, pelvic pain therapy, prolapse support, and return-to-function programming across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['pelvic-floor-evaluation','Pelvic Floor Evaluation','https://images.unsplash.com/photo-1551076805-e88050ef6889?auto=format&fit=crop&w=1600&q=80'],
                ['postpartum-recovery','Postpartum Recovery','https://images.unsplash.com/photo-1631217868264-e5b90bb7e305?auto=format&fit=crop&w=1600&q=80'],
                ['bladder-and-bowel-coaching','Bladder & Bowel Coaching','https://images.unsplash.com/photo-1516574186890-2f0fae0a7e6e?auto=format&fit=crop&w=1600&q=80'],
                ['pelvic-pain-support','Pelvic Pain Support','https://images.unsplash.com/photo-1581056771107-24aa2d72acd4?auto=format&fit=crop&w=1600&q=80'],
                ['prolapse-support','Prolapse Support','https://images.unsplash.com/photo-1538104277691-ec2d0b4b0a5b?auto=format&fit=crop&w=1600&q=80'],
                ['return-to-function-program','Return-to-Function Program','https://images.unsplash.com/photo-1666214282417-3a8549e9c8f5?auto=format&fit=crop&w=1600&q=80'],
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
