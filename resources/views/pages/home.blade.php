@extends('layouts.app')

@section('title', 'Nourishspan Nutrition')
@section('meta_description', 'Seattle dietitians for medical nutrition therapy, sports fueling, and GI-aware meal frameworks — visits, plans, and follow-ups run like a clinic, not a Pinterest board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nourishspan<br>Nutrition</h1>
        <p>Seattle dietitians for medical nutrition therapy, sports fueling, and GI-aware meal frameworks — visits, plans, and follow-ups run like a clinic, not a Pinterest board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a nutrition visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See dietitian services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nourishspan offers medical nutrition therapy, sports nutrition, GI-aware coaching, weight-inclusive counseling, corporate workshops, and telehealth follow-ups across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['medical-nutrition-therapy','Medical Nutrition Therapy','Clinical RD visits with visit continuity.','https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80'],
                ['sports-nutrition','Sports Nutrition','Fueling matched to training weeks.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['telehealth-follow-up','Telehealth Follow-Up','WA video check-ins between visits.','https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound clients choose Nourishspan</h2>
        <p class="lede">RDs who write plans that fit grocery runs and work weeks — with ERP notes so follow-ups build on the last visit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>MNT that cites labs</h3>
                <p>Plans reference labs and meds when clients share them.</p>
            </div>
            <div class="panel">
                <h3>Meal frameworks, not fads</h3>
                <p>Templates adapt to budget, culture, and kitchen time.</p>
            </div>
            <div class="panel">
                <h3>ERP visit continuity</h3>
                <p>Goals, barriers, and handouts stay on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nourishspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Active clients</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>38</strong> Follow-ups due</div>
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
