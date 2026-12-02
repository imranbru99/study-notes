@extends('layouts.app')

@section('title', 'Studyleaf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Studyleaf</h1>
        <p>Studyleaf ties a note to a subject, a source page, and whether you can explain it aloud.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Study</a>
        </div>
        <ul><li><strong>Subject</strong> — stored on each Study Notes record.</li><li><strong>Source page</strong> — stored on each Study Notes record.</li><li><strong>Note</strong> — stored on each Study Notes record.</li><li><strong>Can explain aloud</strong> — stored on each Study Notes record.</li></ul>
    </div>
</section>
@endsection
