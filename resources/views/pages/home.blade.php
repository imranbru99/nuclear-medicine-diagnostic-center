@extends('layouts.app')

@section('title', 'Tracerwell Nuclear Medicine')
@section('meta_description', 'Phoenix nuclear medicine center for PET/CT, bone scans, and thyroid uptake — isotope delivery windows and camera slots share one ERP board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tracerwell<br>Nuclear Medicine</h1>
        <p>Phoenix nuclear medicine center for PET/CT, bone scans, and thyroid uptake — isotope delivery windows and camera slots share one ERP board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a study</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View nuclear services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tracerwell offers PET/CT oncology staging, bone scans, thyroid uptake and scan, renal MAG3, gastric emptying, and therapy consult coordination for Valley referring clinics.</p>
        <div class="grid-3">
            @foreach([
                ['pet-ct','PET/CT','Staging studies with isotope windows.','https://images.unsplash.com/photo-1530497610245-94d3c16cda28?auto=format&fit=crop&w=1600&q=80'],
                ['bone-scan','Bone Scan','Injection plus delayed imaging.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['thyroid-uptake-scan','Thyroid Uptake/Scan','Endocrine pathways with med holds.','https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Valley clinics choose Tracerwell</h2>
        <p class="lede">A center that treats radiopharmacy delivery, patient prep, and camera time as one clock — not three spreadsheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Isotope window discipline</h3>
                <p>Dose arrival and injection times live on the study job.</p>
            </div>
            <div class="panel">
                <h3>Prep that matches the tracer</h3>
                <p>FDG fasting and hydration notes go out with reminders.</p>
            </div>
            <div class="panel">
                <h3>Camera utilization visible</h3>
                <p>Managers see open PET and SPECT capacity before overbooking.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tracerwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>74</strong> Open studies</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Doses inbound</div>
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
