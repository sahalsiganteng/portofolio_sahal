@extends('portofolio.layout')

@section('content')

<!-- NAVBAR -->
<div class="navbar-custom">
    <div><strong>{{ $user->name }}</strong></div>
    <div class="menu">
        <a href="#home">HOME</a>
        <a href="#skills">SKILLS</a>
        <a href="#experience">EXPERIENCES</a>
        <a href="#projects">PROJECT</a>
        <a href="#contact">CONTACTS</a>
        <a href="#about">ABOUT</a>
    </div>
</div>

<!-- HERO -->
<section id="home" class="hero">
    <div>
        <p>Hello my name is</p>
        <h3><strong>{{ $user->name }}</strong></h3>
        <p>{{ $user->short_bio }}</p>

        @foreach($contacts as $contact)
            <p>{{ $contact->contact_value }}</p>
        @endforeach
    </div>

    <div class="hero-text">
    </div>

    <div class="hero-img">
        <div class="circle">
            <img src="{{ asset('images/wa.jpg') }}">
        </div>
    </div>
</section>

<!-- SKILLS -->
<section class="skills">
    <h2>SKILLS</h2>

    <div class="skill-container">
        <div class="skill-card">kepo<br>expert<br>CEO</div>
        <div class="skill-card">kepo<br>expert<br>CEO</div>
        <div class="skill-card">kepo<br>expert<br>CEO</div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="experience">
    <h2>EXPERIENCES</h2>

    @foreach($experiences as $exp)
        <p>
            <strong>{{ $exp->position_title }}</strong> -
            {{ $exp->organization_name }} <br>
            {{ $exp->description }}
        </p>
    @endforeach
</section>

<!-- PROJECT -->
<section id="projects" class="projects">
    <h2>PROJECTS</h2>

    <div class="project-container">
        @foreach($projects as $project)
        <div class="project-card">
            <div class="img-box">
                <img src="{{ asset('storage/'.$project->thumbnail) }}" 
                     alt="{{ $project->project_title }}">
            </div>

            <h6><strong>{{ strtoupper($project->project_title ?? 'PENJELASAN.....') }}</strong></h6>
            <p>{{ $project->description }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="about">
    <div style="max-width:500px;">
        <h2>ABOUT ME</h2>
        <p>{{ $about->description }}</p>
    </div>

    <div class="hero-img">
        <div class="circle">
            <img src="{{ asset('images/waaa.jpg') }}">
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="contact">
    <h2>CONTACTS</h2>

    <div class="contact-container">
        <div>
            <p>{{ $about->location }}</p>
        </div>

        <div>
            @foreach($contacts as $contact)
                <p>{{ $contact->contact_type }}</p>
            @endforeach
        </div>
    </div>
</section>

@endsection