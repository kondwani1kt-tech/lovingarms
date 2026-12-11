@extends('layouts.site')
@section('title', 'About Us | Loving Arms Home Care, SPC')
@section('description', 'Learn about the mission, values and current licensing status of Loving Arms Home Care, SPC, serving King and Pierce Counties, Washington.')
@section('content')
<section class="page-hero">
  <div class="wrap page-hero-in">
    <div>
      <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>About us</span></nav>
      <div class="eyebrow">About Loving Arms</div>
      <h1>A little more care. A lot more peace of mind.</h1>
      <p>Loving Arms Home Care, SPC is being built around a simple belief: every person deserves kindness, patience and respect in the place they call home.</p>
    </div>
    <div class="page-hero-card"><strong>Clear, calm conversations</strong><span>From the first question to the next step</span></div>
  </div>
</section>

<section>
  <div class="wrap two-col">
    <div class="prose">
      <div class="eyebrow">Our story and mission</div>
      <h2>Starting with the person, not a checklist.</h2>
      <p>Loving Arms Home Care, SPC was founded by Twaambo Chakatazya, who brings four years of hands-on experience as a Certified Nursing Assistant. That experience shaped a simple belief: people deserve to feel safe, respected, and heard when they receive care.</p>
      <p>Based in Washington, we are a fully licensed non-medical home care agency serving individuals and families across King and Pierce Counties. Our goal is to help older adults and people with disabilities stay independent at home through support with everyday activities such as personal care, meal preparation, companionship, and light housekeeping.</p>
      <p>We know that welcoming a caregiver into your home is a personal decision. We believe good care starts with listening to what matters to you, respecting your routines, and helping you stay involved in decisions about your daily life. We are also honest about what can be provided and confirm the details before care begins.</p>
      <a class="btn btn-primary" href="{{ route('contact') }}">Talk with our team</a>
    </div>
    <div class="panel">
      <div class="eyebrow">What we value</div>
      <h2>Care with heart, delivered with respect.</h2>
      <ul class="checklist">
        <li>Listen to each person and their family</li>
        <li>Respect personal choices, culture and routines</li>
        <li>Communicate clearly and thoughtfully</li>
        <li>Support dignity, comfort and independence</li>
        <li>Be honest about scope, status and availability</li>
      </ul>
    </div>
  </div>
</section>

<section class="soft">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">How we work</div>
      <h2>Our commitments in practice</h2>
      <p>These are the standards we ask families and facility partners to hold us to.</p>
    </div>
    <div class="cards">
      <article class="card"><div class="card-icon" aria-hidden="true">♡</div><h3>Compassion</h3><p>We treat every person with kindness, empathy and patience.</p></article>
      <article class="card"><div class="card-icon" aria-hidden="true">✦</div><h3>Dignity</h3><p>We respect privacy, preferences, culture and individual choice.</p></article>
      <article class="card"><div class="card-icon" aria-hidden="true">⌂</div><h3>Reliability</h3><p>We value clear communication and dependable, accountable practice.</p></article>
      <article class="card"><div class="card-icon" aria-hidden="true">☾</div><h3>Honesty</h3><p>We explain requirements and never represent unconfirmed coverage or status.</p></article>
      <article class="card"><div class="card-icon" aria-hidden="true">＋</div><h3>Collaboration</h3><p>We include the client or authorized representative in planning.</p></article>
      <article class="card"><div class="card-icon" aria-hidden="true">☕</div><h3>Community</h3><p>We focus our attention on families and facilities in our local service area.</p></article>
    </div>
    <div class="notice page-notice"><strong>Current business status:</strong> Loving Arms Home Care, SPC is fully licensed to provide non-medical home care services in Washington. Services and staffing assignments begin only when the right fit, schedule, and any applicable authorizations or care requirements are confirmed with the client or authorized representative.</div>
  </div>
</section>

<section class="section-tight">
  <div class="wrap">
    <div class="band">
      <div>
        <div class="eyebrow">Next step</div>
        <h2>Let us listen to your situation.</h2>
        <p>Ask about services, payment questions, your area or facility staffing. We aim to respond within {{ config('loving.response_time') }}.</p>
      </div>
      <a class="btn btn-light" href="{{ route('contact') }}">Contact us</a>
    </div>
  </div>
</section>
@endsection
