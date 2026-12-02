@extends('layouts.app')

@section('title', 'Eidtable')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Eidtable</h1>
        <p>Eidtable plans the Eid prayer, who will call the takbir, what the family will wear, and the meal after the salah.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Eid</a></div>
        <ul><li><strong>Plan</strong> — recorded on each eid row.</li><li><strong>Eid</strong> — recorded on each eid row.</li><li><strong>Prayer</strong> — recorded on each eid row.</li><li><strong>Masjid</strong> — recorded on each eid row.</li><li><strong>Takbir</strong> — recorded on each eid row.</li><li><strong>Clothes</strong> — recorded on each eid row.</li><li><strong>Meal planned</strong> — recorded on each eid row.</li><li><strong>Family note</strong> — recorded on each eid row.</li></ul>
    </div>
</section>
@endsection
