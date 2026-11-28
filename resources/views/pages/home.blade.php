@extends('layouts.app')

@section('title', 'Calmtrail Behavior Studio')
@section('meta_description', 'Fear, reactivity, and household conflict plans for Front Range pets — video intake, in-home coaching, and ERP-tracked progress from first consult to fade-out.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Calmtrail<br>Behavior Studio</h1>
        <p>Fear, reactivity, and household conflict plans for Front Range pets — video intake, in-home coaching, and ERP-tracked progress from first consult to fade-out.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a behavior consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View behavior services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calmtrail offers dog reactivity consults, puppy socialization plans, feline litter issues, separation distress coaching, multi-pet conflict work, and virtual progress check-ins across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['reactivity-consult','Reactivity Consult','Trigger maps and walk-ready management.','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
                ['puppy-socialization','Puppy Socialization Plan','Welfare-first exposure calendars.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['feline-behavior','Feline Behavior Consult','Litter, scratching, and stress plans.','https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Calmtrail</h2>
        <p class="lede">Behavior work that respects welfare and logistics — clear plans, measurable homework, and notes your vet can read.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Video-first intake</h3>
                <p>We review clips before the visit so sessions start on the real problem, not a guess.</p>
            </div>
            <div class="panel">
                <h3>Home-ready plans</h3>
                <p>Management steps fit your rooms, schedule, and other pets — not a generic handout.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cases</h3>
                <p>Consults, kits, invoices, and follow-ups stay on one record for owners and staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Calmtrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Active cases</div>
                    <div class="metric"><strong>$74k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> Follow-ups</div>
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
        <p class="lede">Practical notes for customers and crews.</p>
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
