@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mechatrspan offers Mechatronics Skills Diagnostic, Electromechanical Math Coaching, Circuit Schematic Block, Congress Avenue Build Lab, Mechatronics Learner Cohort, and Faculty Progress Review across Austin, Downtown, East Side, Domain & Greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['mechatronics-skills-diagnostic','Mechatronics Skills Diagnostic','https://images.unsplash.com/photo-1518770660439-463619266af5?auto=format&fit=crop&w=1600&q=80'],
                ['electromechanical-math-coaching','Electromechanical Math Coaching','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['circuit-schematic-block','Circuit Schematic Block','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['congress-avenue-build-lab','Congress Avenue Build Lab','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['mechatronics-learner-cohort','Mechatronics Learner Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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
