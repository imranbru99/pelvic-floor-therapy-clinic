@extends('layouts.app')

@section('title', 'CoreHarbor Pelvic Floor Therapy')
@section('meta_description', 'Nashville pelvic floor therapy for postpartum recovery, bladder control, pelvic pain, and core return-to-function - with progress boards patients can actually follow.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>CoreHarbor<br>Pelvic Floor Therapy</h1>
        <p>Nashville pelvic floor therapy for postpartum recovery, bladder control, pelvic pain, and core return-to-function - with progress boards patients can actually follow.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a pelvic eval</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse therapy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">CoreHarbor provides pelvic floor evaluations, postpartum recovery care, bladder and bowel coaching, pelvic pain therapy, prolapse support, and return-to-function programming across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['pelvic-floor-evaluation','Pelvic Floor Evaluation','Goal mapping with symptom context.','https://images.unsplash.com/photo-1551076805-e88050ef6889?auto=format&fit=crop&w=1600&q=80'],
                ['postpartum-recovery','Postpartum Recovery','Healing and core milestones with clear next steps.','https://images.unsplash.com/photo-1631217868264-e5b90bb7e305?auto=format&fit=crop&w=1600&q=80'],
                ['return-to-function-program','Return-to-Function Program','Confidence progression patients can actually follow.','https://images.unsplash.com/photo-1516574186890-2f0fae0a7e6e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Middle Tennessee chooses CoreHarbor</h2>
        <p class="lede">A pelvic floor clinic that treats symptoms, exercise progression, and confidence rebuilding as one board - not awkward handouts after a rushed visit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Recovery boards that stick</h3>
                <p>Goals and symptom changes live on one plan file.</p>
            </div>
            <div class="panel">
                <h3>Postpartum checkpoints tracked</h3>
                <p>Return-to-run and core milestones share one board.</p>
            </div>
            <div class="panel">
                <h3>ERP-run pelvic rehab ops</h3>
                <p>Visits, supplies, invoices, and referrals stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the CoreHarbor ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>73</strong> Active plans</div>
                    <div class="metric"><strong>$164k</strong> Care pipeline</div>
                    <div class="metric"><strong>27</strong> Postpartum blocks</div>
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
