@extends('layouts.app')

@section('title', 'Azurekeel Yacht Brokers')
@section('meta_description', 'Fort Lauderdale yacht charters with marina boards, crew windows, and vessel holds on one chart - not a spreadsheet that loses the next cast-off call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Azurekeel<br>Yacht Brokers</h1>
        <p>Fort Lauderdale yacht charters with marina boards, crew windows, and vessel holds on one chart - not a spreadsheet that loses the next cast-off call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a yacht charter</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse charter services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Azurekeel provides charter briefs, marina desks, crew stacks, Bahamas-Keys itineraries, provisioning routing, and charter-week support for Fort Lauderdale and South Florida clients.</p>
        <div class="grid-3">
            @foreach([
                ['charter-brief','Charter Brief','Vessel class and season captured first.','https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1600&q=80'],
                ['marina-desk','Marina Desk','Slip slots before crew.','https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1600&q=80'],
                ['crew-stack','Crew Stack','Captain and chef sequenced with briefs.','https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Fort Lauderdale clients choose Azurekeel</h2>
        <p class="lede">A yacht charter broker that treats marinas, crews, and charter-week support as one continuum clients can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Marina boards that stick</h3>
                <p>Slip slots and LOA notes live with the itinerary.</p>
            </div>
            <div class="panel">
                <h3>Crew holds that do not drift</h3>
                <p>Captain briefs sit beside deposit dates.</p>
            </div>
            <div class="panel">
                <h3>ERP-run charter ops</h3>
                <p>Itineraries, provisioning inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Azurekeel ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Charters in pipeline</div>
                    <div class="metric"><strong>$740k</strong> Booking pipeline</div>
                    <div class="metric"><strong>8</strong> Open brief slots</div>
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
