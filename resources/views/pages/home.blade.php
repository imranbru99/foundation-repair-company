@extends('layouts.app')

@section('title', 'Pierstead Foundation Repair')
@section('meta_description', 'Helical piers, slab lifts, and crawlspace fixes for Charlotte clay soils — engineers and crews who document every pier depth before the invoice goes out.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pierstead<br>Foundation Repair</h1>
        <p>Helical piers, slab lifts, and crawlspace fixes for Charlotte clay soils — engineers and crews who document every pier depth before the invoice goes out.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a foundation assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore repair services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pierstead stabilizes Charlotte foundations with helical piers, slab leveling, crawlspace encapsulation support, drainage corrections, and warranty inspections.</p>
        <div class="grid-3">
            @foreach([
                ['foundation-assessment','Foundation Assessment','Crack maps and elevations before steel.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['helical-pier-install','Helical Pier Install','Documented depths for lenders and inspectors.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['slab-leveling','Slab Leveling','Measured lifts for sunken floors.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte trusts Pierstead</h2>
        <p class="lede">Foundation crews who treat soil reports and pier logs as part of the job — not paperwork after the pour.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Assessment before steel</h3>
                <p>We map cracks, elevations, and moisture before recommending piers or mudjacking.</p>
            </div>
            <div class="panel">
                <h3>Documented pier installs</h3>
                <p>Depths, torque, and photos live on the job file for lenders and inspectors.</p>
            </div>
            <div class="panel">
                <h3>ERP-run schedules</h3>
                <p>Assessments, crew days, materials, and invoices stay in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pierstead ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active jobs</div>
                    <div class="metric"><strong>$420k</strong> Pipeline</div>
                    <div class="metric"><strong>86</strong> Pier kits</div>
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
