@extends('layouts.app')

@section('title', 'Tendora Hand Therapy')
@section('meta_description', 'Portland hand therapy for tendon repairs, fractures, repetitive strain, and custom splints - with home-program clarity patients can actually follow.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tendora<br>Hand Therapy</h1>
        <p>Portland hand therapy for tendon repairs, fractures, repetitive strain, and custom splints - with home-program clarity patients can actually follow.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a hand therapy eval</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse therapy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tendora provides certified hand therapy, custom orthoses, tendon and fracture rehab, edema management, repetitive-strain recovery, and return-to-work conditioning across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['custom-splinting','Custom Splinting','Fit notes and wear schedules on one plan.','https://images.unsplash.com/photo-1576765608866-5b51046452be?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-hand-rehab','Post-Op Hand Rehab','Phase-based recovery with ROM goals.','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
                ['repetitive-strain-recovery','Repetitive-Strain Recovery','Ergonomic and symptom-trigger coaching.','https://images.unsplash.com/photo-1581056771107-24ca5f033842?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland surgeons refer to Tendora</h2>
        <p class="lede">A hand therapy center that treats splints, ROM milestones, and work restrictions as one board - not a packet lost in the waiting room.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Splint notes that stick</h3>
                <p>Custom fits, wear schedules, and adjustments live on the plan.</p>
            </div>
            <div class="panel">
                <h3>ROM tracked week by week</h3>
                <p>Post-op progressions share one file with surgeon instructions.</p>
            </div>
            <div class="panel">
                <h3>ERP-run therapy ops</h3>
                <p>Visits, supplies, invoices, and work-status handoffs stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tendora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Sessions this week</div>
                    <div class="metric"><strong>$132k</strong> Care pipeline</div>
                    <div class="metric"><strong>24</strong> Active splint plans</div>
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
