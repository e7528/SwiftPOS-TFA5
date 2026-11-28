@extends('layouts.app')
@section('title', 'About SwiftPOS')
@section('content')
<div class="page-heading"><div><p class="eyebrow">The application</p><h1>About SwiftPOS</h1><p class="subtle">A familiar retail workspace, rebuilt with Laravel.</p></div><span class="pill">TFA5 · IT0049</span></div>
<div class="grid">
    <section class="card"><h2>Project scope</h2><p class="subtle">SwiftPOS brings customer and store user directories together in a simple, consistent interface. This Laravel edition is based on the supplied SwiftPOS project and keeps its dark navigation, blue accents, and clear account tables.</p><h3>How the application works</h3><ol class="steps"><li>A named route selects a controller action.</li><li>The controller provides its static PHP array of sample records.</li><li>A Blade template renders escaped values into the shared page layout.</li></ol><p class="subtle">All four pages are available from the main navigation.</p></section>
    <aside class="card"><h2>Project details</h2><dl class="detail-list"><div><dt>Developer</dt><dd>{{ config('app.developer') }}</dd></div><div><dt>Original credit</dt><dd>A.C. Tan</dd></div><div><dt>Framework</dt><dd>Laravel</dd></div><div><dt>Architecture</dt><dd>Model–View–Controller</dd></div><div><dt>Data source</dt><dd>Static PHP arrays</dd></div><div><dt>Course</dt><dd>Web System Technologies</dd></div></dl></aside>
</div>
@endsection
