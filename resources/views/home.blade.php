@extends('layouts.app')

@section('content')
<div class="top">
    <div class="logo">Safari <i>International</i> Marathon</div>
    <nav class="nav">
        @foreach ($menu as $item)
            <a href="{{ $item->url }}">{{ $item->label }}</a>
        @endforeach
    </nav>
</div>

<div @class(['hero', 'has-image' => $sections['hero']->image_path ?? false])>
    @if ($sections['hero']->image_path ?? false)
        <img
            class="hero-photo"
            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($sections['hero']->image_path) }}"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
        >
    @else
        @include('partials.hero-art')
    @endif
    <div class="wrap">
        <div class="eyebrow">Arusha · Tanzania · Date to be announced</div>
        <h1>Run where the safari begins.</h1>
        <p>A marathon at the foot of Mount Meru, in the gateway city to Serengeti, Ngorongoro and Kilimanjaro. Run in the morning, be on safari by afternoon.</p>
        <p style="margin-top:28px"><a class="btn" href="#reg">Register now</a><a class="btn o" href="#cat">View races</a></p>
        <div class="facts"><div><b>21.1 · 10 · 5</b>km races</div><div><b>TZS</b>pricing</div><div><b>Mobile money</b>+ cards</div></div>
    </div>
</div>

<div class="wrap">
    @if ($sections['about']->visible ?? false)
        <h2 id="about">{{ $sections['about']->title }}</h2>
        <p class="sub">{{ $sections['about']->body }}</p>
    @endif

    <h2 id="cat">Choose your distance</h2>
    <div class="grid">
        @foreach ($races as $race)
            <div class="card">
                <div class="km">{{ rtrim(rtrim(number_format($race->distance_km, 1), '0'), '.') }}<small> km</small></div>
                <h3>{{ $race->name }}</h3>
                <div class="price"><span>Entry fee</span><b>TZS {{ number_format($race->price_tzs) }}</b></div>
            </div>
        @endforeach
    </div>

    @if ($sections['how']->visible ?? false)
        <h2 id="how">{{ $sections['how']->title }}</h2>
        <p class="sub">{{ $sections['how']->body }}</p>
        <div class="steps">
            <div><b>Register</b><br>Pick distance and runner type.</div>
            <div><b>Pay your way</b><br>M-Pesa, Tigo Pesa, Airtel Money, Mixx by Yas or card.</div>
            <div><b>Get your pass</b><br>QR bib pass by SMS and email.</div>
        </div>
    @endif

    <h2 id="reg">Register</h2>
    <form method="POST" action="{{ route('registration.store') }}" class="reg">
        @csrf
        <div class="card">
            @if ($errors->any())
                <p class="note" style="color:var(--clay)">{{ $errors->first() }}</p>
            @endif
            <label>Full name</label><input name="full_name" value="{{ old('full_name') }}" required>
            <label>Email address</label><input type="email" name="email" value="{{ old('email') }}" required>
            <label>Phone (for mobile money and SMS pass)</label><input type="tel" name="phone" value="{{ old('phone') }}" required>
            <label>Distance</label>
            <select name="race_id" id="race">
                @foreach ($races as $race)<option value="{{ $race->id }}" @selected(old('race_id') == $race->id)>{{ $race->name }}</option>@endforeach
            </select>
            <label>Runner type</label>
            <select name="runner_type" id="rtype">
                <option value="resident">Tanzania / EAC resident</option>
                <option value="international" @selected(old('runner_type') === 'international')>International</option>
            </select>
            <label>Payment option</label>
            <select name="payment_option">
                <option value="full">Pay in full</option>
                <option value="deposit">Pay a deposit now, balance later</option>
            </select>
            <label>Payment method</label>
            <select name="payment_method">
                <option value="mpesa">M-Pesa</option><option value="tigopesa">Tigo Pesa</option>
                <option value="airtel">Airtel Money</option><option value="mixx">Mixx by Yas</option>
                <option value="card">Visa / Mastercard</option>
            </select>
            <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="accept_terms" value="1" style="width:auto" required> I accept the <a href="#terms">terms &amp; conditions</a></label>
        </div>
        <div class="card">
            <h3>Order summary</h3>
            <div class="row"><span id="a">Race</span><b id="ap">—</b></div>
            <div class="row"><span>Total</span><b id="t" style="font-size:22px">—</b></div>
            <p style="margin-top:16px"><button class="btn" style="width:100%" type="submit">Pay securely</button></p>
            <p class="note">The final price is always calculated on the server.</p>
        </div>
    </form>

    @if ($sections['terms']->visible ?? false)
        <h2 id="terms">{{ $sections['terms']->title }}</h2>
        <div class="card"><p>{{ $sections['terms']->body }}</p></div>
    @endif
</div>

@if ($partners->isNotEmpty())
    <section class="partner-section" aria-labelledby="partners-heading">
        <div class="wrap">
            <h2 id="partners-heading">Our partners</h2>
            <p class="sub">Thank you to the organizations supporting the Safari International Marathon.</p>
            <div class="partner-logo-grid">
                @foreach ($partners as $partner)
                    <article class="partner-logo-card">
                        @if ($partner->logo_path)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path) }}"
                                alt="{{ $partner->name }} logo"
                                loading="lazy"
                                decoding="async"
                            >
                        @endif
                        <span>{{ $partner->name }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

<footer><div class="wrap">{{ $sections['footer']->body ?? '' }}</div></footer>

<script>
const races = @json($races->mapWithKeys(fn ($r) => [$r->id => ['name' => $r->name, 'tzs' => $r->price_tzs]]));
const $ = id => document.getElementById(id);
function calc() {
    const race = races[$('race').value];
    const price = 'TZS ' + race.tzs.toLocaleString('en-US');
    $('a').textContent = race.name; $('ap').textContent = price;
    $('t').textContent = price;
}
$('race').addEventListener('change', calc);
calc();
</script>
@endsection
