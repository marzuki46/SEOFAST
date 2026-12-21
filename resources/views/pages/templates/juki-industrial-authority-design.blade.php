@extends('layouts.frontend')
@php
    $base = asset('assets/website-designs/industrial');
    $category = url('/jasa/website/contoh-desain/company-profile');
    $canonical = $category.'/industrial-authority';
    $wa = 'https://wa.me/'.preg_replace('/\D/', '', App\Models\SystemSetting::get('contact_inquiry_whatsapp', '6282213028718'));
    $metrics = [
        ['Production capacity','240 / mo','Machined shafts'], ['Quality control','100%','Critical diameters checked'],
        ['Experience','18 years','Plant engineering'], ['Service coverage','3 regions','Indonesia'],
    ];
    $capabilities = [
        ['M2 21V9l7 4V9l7 4V3h4l2 18H2ZM6 17h2m3 0h2m3 0h2','Advanced manufacturing','From a first article to a repeat batch, we machine shafts, weld frames and record critical dimensions against the approved drawing.'],
        ['M3 21 21 3v18H3Zm10-4h4v-4ZM3 3h8M3 3v8','Industrial engineering','We measure connection points and operating clearances before detailing fixtures. The review package includes assembly drawings and a bill of materials.'],
        ['M4 4h16v17H4zM8 2v5m8-5v5M7 11h10M7 15h6','Project management','We schedule fabrication around shutdown windows, assign inspection hold points and agree on a restart checklist with the site team.'],
        ['M14 4a6 6 0 0 0-7 8L2 17l5 5 5-5a6 6 0 0 0 8-7l-4 4-5-5Z','Technical support & spares','Send a part number, wear photos and operating hours. We check interchangeability, identify likely wear points and prepare a spares list.'],
    ];
    $facilities = [
        ['mill','CNC machining','Cutting tool milling a metal workpiece'], ['grinding','Fabrication workshop','Operator grinding a steel edge'],
        ['lab','Quality control lab','Technician working at a laboratory inspection bench'], ['dispatch','Dispatch storage','Pallets stacked in a warehouse aisle'],
    ];
    $sectors = [
        ['assembly','Manufacturing','Machine line on a production floor','Replacement shafts and jigs for repeat assembly.'],
        ['construction','Construction & engineering','Construction crew on a concrete deck','Steel connections checked against site dimensions.'],
        ['warehouse','Logistics & warehousing','Distribution facility with picking aisles','Conveyor rollers sized for load and belt speed.'],
        ['pipeline','Energy & utilities','Pipelines crossing a forest','Pipe supports designed for thermal movement.'],
        ['mine','Mining & mineral processing','Excavators loading haul trucks in an open pit','Replaceable liners for abrasive ore transfer points.'],
        ['bearings','Industrial supply','Rows of machined bearing rings','Batch identification and matched replacement kits.'],
    ];
    $projects = [
        ['robot','Robotic press transfer','Robot arms on an assembly line','Cikarang / Manufacturing / 2025','The transfer arm waited for a timer after each press stroke. Variations in travel time held up the entire line.','Fit a position sensor and synchronize pickup with the press-ready signal. Compare cycle logs for the same part before and after commissioning.','18% shorter cycle','Average cycle time: 50 to 41 seconds.'],
        ['pipework','Valve skid replacement','Pipework and valves in a processing plant','Balikpapan / Energy / 2024','Restricted access left little room to align replacement valves during the planned stop.','Survey flange positions, assemble the skid off-site and check each interface against a fixture before dispatch.','8 hours saved','Installation window: 24 to 16 hours.'],
    ];
    $faq = [
        ['What should I include in an RFQ?', 'State the drawing revision, material, quantity, delivery address and required date. For repairs, add the machine model and shutdown window.'],
        ['Can you quote a single replacement part?', 'Yes. Identify the mating surfaces and provide a drawing or a sample for measurement. Tooling and setup are priced separately.'],
        ['Which documents accompany a batch?', 'Specify material certificates, dimensional reports and witness points before ordering so they can be included in the inspection plan.'],
        ['How is lead time calculated?', 'The schedule starts after drawing approval and accounts for material availability, machining, inspection and transport to site.'],
    ];
@endphp
@section('title', 'Industrial Engineering & Manufacturing | Industrial Authority Demo')
@section('meta_description', 'Explore a sample Indonesian engineering company profile with fabrication facilities, equipment specifications, project examples and a WhatsApp quotation form.')
@section('canonical_url', $canonical)
@section('og_image', $base.'/forge.webp')
{{-- The shared layout emits styles and head_extra twice. Use the single head slot. --}}
@section('schema_markup')
    <link rel="stylesheet" href="{{ $base }}/precision.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&amp;family=IBM+Plex+Sans:wght@600;700&amp;display=swap">
    <script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','url'=>$canonical,'mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],$faq)], JSON_HEX_TAG) !!}</script>
@endsection
@section('content')
<div id="ia" lang="en">
    <nav class="ia-nav dark" aria-label="Industrial Authority">
        <div class="wrap row">
            <a class="brand" href="#ia"><b>IA</b> Industrial<br>Authority</a>
            <button type="button" class="toggle" aria-controls="ia-links" aria-expanded="false" hidden>Menu</button>
            <div class="links" id="ia-links">
                @foreach(['about','capabilities','facilities','specifications','industries','projects','standards','inquiry'] as $id)
                    <a href="#{{ $id }}">{{ $id === 'inquiry' ? 'Contact' : ucfirst($id) }}</a>
                @endforeach
            </div>
            <a class="btn" href="#inquiry">Request a quote ↗</a>
        </div>
    </nav>
    <header class="ia-hero dark">
        <div class="wrap grid split">
            <div>
                <div class="tag">Industrial systems / Demo profile</div>
                <h1>Built for<br>serious work<span class="accent">.</span></h1>
                <p>From precision parts to plant retrofits, we engineer, manufacture and install equipment for industrial operations across Indonesia.</p>
                <div class="row actions">
                    <a class="btn" href="#inquiry">Request a quote ↗</a>
                    <a class="btn ghost" href="#capabilities">Explore capabilities ↓</a>
                </div>
            </div>
            <figure>
                <img src="{{ $base }}/forge.webp" srcset="{{ $base }}/forge-small.webp 720w, {{ $base }}/forge.webp 1440w" sizes="(max-width:979px) 91vw, 660px" width="1440" height="960" alt="Overhead crane and steel structures inside a heavy manufacturing hall" loading="eager" fetchpriority="high">
                <figcaption class="row"><span>Fig. 01 / Production hall</span><span>Illustrative photo</span></figcaption>
            </figure>
        </div>
    </header>
    <div class="metrics">
        <dl class="wrap ia-metrics-grid" aria-label="Illustrative operational metrics">
            @foreach($metrics as [$label,$value,$note])
                <div class="ia-metric-card"><dt>{{ $label }}</dt><dd><strong>{{ $value }}</strong><small>{{ $note }} · Demo</small></dd></div>
            @endforeach
        </dl>
    </div>
    <section class="band" id="about">
        <div class="wrap grid split">
            <div><span class="tag">01 / Company overview</span><h2>One team from drawing to start-up.</h2></div>
            <div class="copy"><p>Industrial Authority brings mechanical designers, machinists and field engineers into the same project team. The people who plan the installation review each drawing before steel is cut.</p>
            <p>Procurement teams receive a defined scope, an inspection plan and a delivery schedule before issuing a purchase order.</p></div>
        </div>
    </section>
    <section class="band light" id="capabilities">
        <div class="wrap grid split">
            <div><span class="tag">02 / Core capabilities</span><h2>What we build and support.</h2></div>
            <div>
                @foreach($capabilities as [$path,$title,$text])
                    <details @if($loop->first) open @endif>
                        <summary><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>0{{ $loop->iteration }} / {{ $title }}</summary>
                        <p>{{ $text }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
    <section class="band dark" id="facilities">
        <div class="wrap">
            <span class="tag">03 / Facilities & equipment</span><h2>Inside the production floor.</h2>
            <p>Illustrative photography follows a part from machining to dispatch.</p>
            <div class="grid facilities">
                @foreach($facilities as [$image,$title,$alt])
                    <figure><img src="{{ $base }}/{{ $image }}.webp" width="960" height="640" loading="lazy" alt="{{ $alt }}"><figcaption>0{{ $loop->iteration }} / {{ $title }}</figcaption></figure>
                @endforeach
            </div>
        </div>
    </section>
    <section class="band light" id="specifications">
        <div class="wrap grid split">
            <div><span class="tag">04 / Technical specifications</span><h2>Drive shaft specification.</h2><p>Example drawing IA–DS–01, revision B. These dimensions apply to the sample part only. Confirm fit and tolerances before ordering.</p></div>
            <table aria-label="Sample drive shaft dimensions">
                @foreach(['Material grade'=>'AISI 1045 steel','Overall length'=>'420 ± 0.5 mm','Bearing seat'=>'Ø 40.000 to 40.016 mm','Seat finish'=>'Ra ≤ 0.8 µm','Inspection'=>'Both seats on every shaft','Monthly capacity'=>$metrics[0][1].' · single shift'] as $key=>$value)
                    <tr><th scope="row">{{ $key }}</th><td>{{ $value }}</td></tr>
                @endforeach
            </table>
        </div>
    </section>
    <section class="band" id="industries">
        <div class="wrap">
            <span class="tag">05 / Industries served</span><h2>Equipment in context.</h2>
            <div class="grid sectors">
                @foreach($sectors as [$image,$title,$alt,$text])
                    <article><img src="{{ $base }}/{{ $image }}.webp" width="960" height="640" loading="lazy" alt="{{ $alt }}"><h3>{{ $title }}</h3><p>{{ $text }}</p></article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="band dark" id="projects">
        <div class="wrap">
            <span class="tag">06 / Featured projects</span><h2>On the line and in the field.</h2>
            <p>Fictional case studies. All locations, measurements and results are illustrative.</p>
            @foreach($projects as [$image,$title,$alt,$location,$challenge,$solution,$result,$measure])
                <article class="grid pairs case">
                    <figure><img src="{{ $base }}/{{ $image }}.webp" width="960" height="640" loading="lazy" alt="{{ $alt }}"></figure>
                    <div><span class="tag">{{ $location }}</span><h3>{{ $title }}</h3>
                        <p><b>Challenge.</b> {{ $challenge }}</p><p><b>Solution.</b> {{ $solution }}</p>
                        <strong>{{ $result }}</strong><p>{{ $measure }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <section class="band" id="standards">
        <div class="wrap grid split">
            <div><span class="tag">07 / Standards & certifications</span><h2>Supplier review checklist.</h2><p>Reference standards for procurement. This demo does not claim certification. Verify the issuer, site, scope and expiry of any supplier certificate.</p></div>
            <dl class="docs">
                <div><dt>ISO 9001 / Quality</dt><dd>Review calibration records and trace each batch to its material report.</dd></div>
                <div><dt>ISO 14001 / Environment</dt><dd>Check disposal records for machining fluids and metal scrap.</dd></div>
                <div><dt>ISO 45001 / Workplace safety</dt><dd>Review equipment isolation procedures before site work.</dd></div>
            </dl>
        </div>
    </section>
    <section class="band light" id="process">
        <div class="wrap"><span class="tag">08 / Engineering process</span><h2>Four stages to handover.</h2>
            <ol class="grid steps">
                @foreach(['Assess'=>'Record loads, access limits and downtime constraints.','Specify'=>'Agree on drawings, materials and acceptance criteria.','Execute'=>'Build the first article and check it before batch production.','Verify'=>'Compare test results with the drawing and issue the handover pack.'] as $title=>$text)
                    <li><b>0{{ $loop->iteration }}</b><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>
    <section class="band dark" id="coverage">
        <div class="wrap grid split"><div><span class="tag">09 / Service coverage</span><h2>Field support in Indonesia.</h2></div>
            <div class="copy"><p>Our sample service area covers Java, Sumatra and Kalimantan. For field work, include the nearest freight terminal, site access rules and planned shutdown dates in your request.</p><p>Remote drawing reviews can start before a site visit.</p></div>
        </div>
    </section>
    <section class="band" id="faq">
        <div class="wrap grid split"><div><span class="tag">10 / Procurement FAQ</span><h2>Before you order.</h2></div>
            <div>@foreach($faq as [$question,$answer])
                <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
            @endforeach</div>
        </div>
    </section>
    <section class="band dark" id="inquiry">
        <div class="wrap grid split">
            <div><span class="tag">11 / Procurement desk</span><h2>Request a quotation.</h2>
                <p>Include the part, quantity, project location and target delivery date. All fields are required.</p>
                <p>Demo only. Review your draft in WhatsApp before sending it to the website designer. Use sample data only.</p>
            </div>
            <form class="grid pairs" data-recipient="{{ $wa }}" hidden>
                <label>Full name<input name="Name" autocomplete="name" maxlength="80" required pattern=".*\S.*"></label>
                <label>Company<input name="Company" autocomplete="organization" maxlength="100" required pattern=".*\S.*"></label>
                <label>Work email<input type="email" name="Email" autocomplete="email" maxlength="120" required></label>
                <label>Industry<select name="Industry" required><option value="">Choose a sector</option>
                    @foreach($sectors as $sector)<option>{{ $sector[1] }}</option>@endforeach
                    <option>Other</option></select></label>
                <label class="wide">Technical requirements (10–600 characters)<textarea name="Scope" rows="5" required minlength="10" maxlength="600"></textarea></label>
                <button type="submit" class="btn wide">Review in WhatsApp ↗</button>
            </form>
            <noscript><a class="btn" href="{{ $wa }}">Open WhatsApp ↗</a></noscript>
        </div>
    </section>
    <footer class="dark"><div class="wrap row">
        <a class="brand" href="#ia"><b>IA</b>Industrial<br>Authority</a>
        <a href="#process">Process</a><a href="#coverage">Coverage</a><a href="#faq">FAQ</a>
        <a href="{{ $wa }}?text={{ rawurlencode('Halo, saya tertarik dengan desain Industrial Authority.') }}">WhatsApp</a><a href="#inquiry">Quotation ↑</a>
    </div></footer>
    <aside class="wrap row credit"><a href="{{ $category }}">Company profiles</a><a href="{{ url('/jasa/website/contoh-desain') }}">Design gallery</a><a href="{{ url('/jasa/website') }}">Website design by Juki</a></aside>
</div>
@endsection
@section('scripts')
<script>
(() => {
    const root = document.getElementById('ia');
    const nav = root.querySelector('nav');
    const toggle = nav.querySelector('button');
    const expand = state => toggle.setAttribute('aria-expanded', String(state));
    toggle.addEventListener('click', () => expand(toggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', e => { if (e.target.closest('a')) expand(false); });
    nav.addEventListener('keydown', e => {
        if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            expand(false);
            toggle.focus();
        }
    });
    nav.addEventListener('focusout', e => { if (e.relatedTarget && !nav.contains(e.relatedTarget)) expand(false); });
    toggle.hidden = false;

    const form = root.querySelector('form');
    const scope = form.elements.namedItem('Scope');
    scope.addEventListener('input', () => scope.setCustomValidity(scope.value.trim().length < 10 ? 'Describe the scope in at least 10 characters.' : ''));
    form.addEventListener('submit', e => {
        e.preventDefault();
        const draft = ['Industrial Authority — demo RFQ'];
        for (const [key, value] of new FormData(form)) draft.push(`${key}: ${value.trim()}`);
        window.open(form.dataset.recipient + '?text=' + encodeURIComponent(draft.join('\n')), '_blank', 'noopener,noreferrer');
    });
    form.hidden = false;
})();
</script>
@endsection
