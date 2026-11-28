@extends('layouts.app')

@section('title', 'Lexharbor ESL Academy')
@section('meta_description', 'Lexharbor ESL Academy helps Chicago adults and teens build English fluency with structured classes, conversation clubs, and placement testing.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lexharbor<br>ESL Academy</h1>
        <p>Structured English classes, conversation clubs, and exam prep for Chicago learners — fluency paths that stay documented from placement to certificate.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an ESL placement</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View English programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lexharbor provides beginner-to-advanced ESL courses, conversation clubs, TOEFL/IELTS prep, workplace English, and placement testing across Metro Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['core-esl-course','Core ESL Course','Beginner to advanced cohort classes.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['conversation-club','Conversation Club','Weekly speaking practice that transfers.','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1600&q=80'],
                ['exam-prep-toefl-ielts','Exam Prep (TOEFL/IELTS)','Timed drills with score tracking.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Chicago learners choose Lexharbor</h2>
        <p class="lede">English progress that respects busy schedules — clear levels, attendance notes, and make-up plans that actually happen.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Levels that match reality</h3>
                <p>Placement keeps classrooms coherent from day one.</p>
            </div>
            <div class="panel">
                <h3>Conversation that transfers</h3>
                <p>Clubs practice the English people actually use at work.</p>
            </div>
            <div class="panel">
                <h3>ERP-run enrollments</h3>
                <p>Classes, materials, and invoices sync on one learner record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lexharbor ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Open seats</div>
                    <div class="metric"><strong>$71k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> Workbooks</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and staff.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection