@extends('layouts.app')

@section('title', 'Calibris Wellness Clinic')
@section('meta_description', 'Medically guided weight-loss plans in uptown Charlotte — intake metrics, coaching checkpoints, and every visit tracked from kickoff to maintenance.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Calibris<br>Wellness Clinic</h1>
        <p>Medically guided weight-loss plans in uptown Charlotte — intake metrics, coaching checkpoints, and every visit tracked from kickoff to maintenance.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a weight-loss consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View program options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calibris offers intake consults, medical weight-loss programs, nutrition coaching, body composition check-ins, maintenance plans, and lab coordination across metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['intake-consult','Intake Consult','Baseline metrics and a written phase plan.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['medical-program','Medical Program','Supervised visits with documented adjustments.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-coaching','Nutrition Coaching','Habits and travel-week accountability.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte adults pick Calibris</h2>
        <p class="lede">Clinicians and coaches who measure, adjust, and document — not a binder of meal photos and hope.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Metric-led plans</h3>
                <p>Weight, waist, and habit scores reviewed at every checkpoint.</p>
            </div>
            <div class="panel">
                <h3>Coaching that sticks</h3>
                <p>Accountability visits timed to real life — travel weeks included.</p>
            </div>
            <div class="panel">
                <h3>ERP-run programs</h3>
                <p>Labs, visits, and invoices live on one patient record for the care team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Calibris ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Active plans</div>
                    <div class="metric"><strong>$126k</strong> Pipeline</div>
                    <div class="metric"><strong>58</strong> Supplement lots</div>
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
