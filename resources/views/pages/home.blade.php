@extends('layouts.app')

@section('title', 'Growthboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Growthboard</h1>
        <p>Growthboard is a month of new customers, lost customers, and the reason you believe.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Growth</a>
        </div>
        <ul><li><strong>Month</strong> — stored on each Growth Dashboard record.</li><li><strong>Gained</strong> — stored on each Growth Dashboard record.</li><li><strong>Lost</strong> — stored on each Growth Dashboard record.</li><li><strong>Reason you believe</strong> — stored on each Growth Dashboard record.</li></ul>
    </div>
</section>
@endsection
