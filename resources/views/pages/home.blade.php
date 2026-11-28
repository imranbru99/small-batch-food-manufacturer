@extends('layouts.app')

@section('title', 'Ridgebatch Kitchen')
@section('meta_description', 'Boulder small-batch sauces and pantry jars with kettle lots, jar seals, and wholesale routes in one stack — not a clipboard above the cook line.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgebatch<br>Kitchen</h1>
        <p>Boulder small-batch sauces and pantry jars with kettle lots, jar seals, and wholesale routes in one stack — not a clipboard above the cook line.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse pantry products</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgebatch manufactures chili oils, hot sauces, pantry preserves, granola mixes, private-label packs, and wholesale case sales across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['chili-oils','Chili Oils','Infused oils with lot-coded heat notes.','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['hot-sauces','Hot Sauce Runs','Fermented sauces retailers can reorder.','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Route-ready packing for markets.','https://images.unsplash.com/photo-1490818387583-1baba5e638af?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range buyers stock Ridgebatch</h2>
        <p class="lede">A Boulder kitchen that treats brine chemistry, heat holds, and case counts as documented work — not tribal recipe notes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-coded jars</h3>
                <p>Every kettle run carries a lot so retailers can trace heat and pack date.</p>
            </div>
            <div class="panel">
                <h3>Route-ready cases</h3>
                <p>Cases staged for markets, delis, and private-label drop days.</p>
            </div>
            <div class="panel">
                <h3>ERP-run kitchen</h3>
                <p>Recipes, inventory, and invoices stay visible for production and sales.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgebatch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open lots</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>11.2k</strong> Jars packed</div>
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
