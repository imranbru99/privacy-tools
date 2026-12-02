@extends('layouts.app')

@section('title', 'Quietnet')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Quietnet</h1>
        <p>Quietnet is a privacy check: the account, the setting you changed, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Privacy</a>
        </div>
        <ul><li><strong>Account</strong> — stored on each Privacy Tools record.</li><li><strong>Setting</strong> — stored on each Privacy Tools record.</li><li><strong>Changed</strong> — stored on each Privacy Tools record.</li><li><strong>Made tighter</strong> — stored on each Privacy Tools record.</li></ul>
    </div>
</section>
@endsection
