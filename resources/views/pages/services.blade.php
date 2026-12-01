@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aqacrest offers A-Level Readiness Diagnostic, A-Level Math Coaching, Combined Science Literacy Block, Devas Street Homework Lab, Northern Exam Cohort, and Centre Lead Progress Review across Manchester, Salford, Stockport, Trafford & Greater Manchester.</p>
        <div class="grid-3">
            @foreach([
                ['a-level-readiness-diagnostic','A-Level Readiness Diagnostic','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['a-level-math-coaching','A-Level Math Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['combined-science-literacy-block','Combined Science Literacy Block','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['devas-street-homework-lab','Devas Street Homework Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['northern-exam-cohort','Northern Exam Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['centre-lead-progress-review','Centre Lead Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
