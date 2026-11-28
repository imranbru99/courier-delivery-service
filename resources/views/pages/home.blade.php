@extends('layouts.app')

@section('title', 'Swiftpocket Courier')
@section('meta_description', 'Seattle same-day and scheduled courier runs with chain-of-custody notes, POD photos, and ERP-tracked routes — so legal and clinic drops stay auditable.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Swiftpocket<br>Courier</h1>
        <p>Seattle same-day and scheduled courier runs with chain-of-custody notes, POD photos, and ERP-tracked routes — so legal and clinic drops stay auditable.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a courier run</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse delivery services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Swiftpocket offers same-day courier, scheduled office loops, medical specimen runs, legal document drops, warehouse will-calls, and multi-stop Eastside routes across metro Seattle.</p>
        <div class="grid-3">
            @foreach([
                ['same-day-courier','Same-Day Courier','Photo POD with signature capture.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['medical-specimen','Medical Specimen','Chain-of-custody with cooler notes.','https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1600&q=80'],
                ['multi-stop-route','Multi-Stop Route','Eastside stops with per-stop POD.','https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle offices trust Swiftpocket</h2>
        <p class="lede">A courier desk that treats pickup signatures, temperature notes, and delivery photos as one job — not three apps that disagree.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chain-of-custody ready</h3>
                <p>Pickup and delivery signatures stay on the route job.</p>
            </div>
            <div class="panel">
                <h3>Eastside ETA windows</h3>
                <p>Bellevue and Redmond runs get corridor-aware ETAs.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Bags, scanners, and invoices share one delivery record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Swiftpocket ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Open runs</div>
                    <div class="metric"><strong>$27k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Riders out</div>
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
