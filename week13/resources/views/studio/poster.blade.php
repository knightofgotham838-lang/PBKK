@extends('layouts.studio')

@section('title', 'Studio Halo — Poster Tipografi Multibahasa')

@push('styles')
<style>
    .poster-hero {
        background: var(--surface);
        border: 1.5px solid var(--ink);
        border-radius: 18px;
        padding: 36px;
        position: relative;
        overflow: hidden;
        box-shadow: 8px 8px 0 var(--ink);
    }
    .poster-meta {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 10px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
        margin-bottom: 24px;
    }
    .poster-display {
        font-family: var(--serif);
        font-size: clamp(2.6rem, 7vw, 5.4rem);
        line-height: 1.03;
        letter-spacing: -0.03em;
        margin: 0 0 18px;
        color: var(--ink);
    }
    .poster-accent-bar {
        width: 84px;
        height: 6px;
        background: var(--accent);
        border-radius: 999px;
        margin-bottom: 18px;
    }
    .poster-sub {
        font-size: 1.08rem;
        color: var(--muted);
        max-width: 640px;
        margin: 0 0 28px;
    }
    .lang-switcher {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .lang-pill {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 999px;
        border: 1px solid var(--line);
        font-size: 0.88rem;
        background: var(--paper);
        transition: all 0.15s ease;
    }
    .lang-pill.active,
    .lang-pill:hover {
        background: var(--ink);
        color: #FFFFFF;
        border-color: var(--ink);
    }
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 22px;
        margin-top: 28px;
    }
    .panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 24px;
    }
    .panel h2 {
        margin: 0 0 10px;
        font-size: 1.15rem;
        letter-spacing: -0.01em;
    }
    .panel p {
        margin: 0 0 16px;
        color: var(--muted);
        font-size: 0.94rem;
    }
    .wall-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
        gap: 14px;
        margin-top: 28px;
    }
    .specimen {
        display: block;
        text-decoration: none;
        background: var(--surface);
        border: 1px solid var(--line);
        border-top: 4px solid var(--card-accent, var(--ink));
        border-radius: 14px;
        padding: 18px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .specimen:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.06);
    }
    .specimen-code {
        font-family: var(--mono);
        font-size: 0.74rem;
        color: var(--muted);
        text-transform: uppercase;
    }
    .specimen-word {
        font-family: var(--serif);
        font-size: 1.55rem;
        margin: 8px 0 6px;
        line-height: 1.2;
    }
    .specimen-pron {
        font-size: 0.82rem;
        color: var(--muted);
    }
    .form-stack {
        display: grid;
        gap: 12px;
    }
    .field label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .field input,
    .field select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        font-size: 0.94rem;
        background: var(--paper);
        color: var(--ink);
    }
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 10px;
        border: none;
        background: var(--accent);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.94rem;
        cursor: pointer;
        text-decoration: none;
    }
    .endpoint-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }
    .endpoint-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: var(--paper);
        border-radius: 10px;
        font-size: 0.86rem;
    }
    .badge-get {
        font-family: var(--mono);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 7px;
        border-radius: 6px;
        background: var(--ink);
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    <section class="poster-hero" dir="{{ $activeLanguage['dir'] }}">
        <div class="poster-meta" dir="ltr">
            <span class="mono">EDISI TIPOGRAFI · {{ strtoupper($activeLanguage['code']) }} · {{ $activeLanguage['label'] }}</span>
            <span class="mono">LARAVEL {{ $laravelVersion }}</span>
        </div>

        <div class="poster-accent-bar"></div>
        <h1 class="poster-display">{{ $activeLanguage['world'] }}</h1>
        <p class="poster-sub">
            {{ $activeLanguage['tagline'] }}
            <span class="mono" style="display:inline-block;margin-left:6px;font-size:0.86rem;">/{{ $activeLanguage['pronunciation'] }}/</span>
        </p>

        <div class="lang-switcher" dir="ltr" aria-label="Pilih bahasa poster">
            @foreach ($languages as $code => $item)
                <a href="{{ route('studio.poster', ['lang' => $code]) }}"
                   class="lang-pill {{ $code === $activeLanguage['code'] ? 'active' : '' }}">
                    {{ $item['native'] }}
                </a>
            @endforeach
        </div>
    </section>

    <section aria-label="Dinding spesimen multibahasa">
        <div class="wall-grid">
            @foreach ($languages as $code => $item)
                <a href="{{ route('studio.poster', ['lang' => $code]) }}"
                   class="specimen"
                   style="--card-accent: {{ $item['accent'] }};"
                   dir="{{ $item['dir'] }}">
                    <div class="specimen-code" dir="ltr">{{ $code }} · {{ $item['label'] }}</div>
                    <div class="specimen-word">{{ $item['world'] }}</div>
                    <div class="specimen-pron" dir="ltr">/{{ $item['pronunciation'] }}/</div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="grid-2">
        <div class="panel">
            <h2>Buat Kartu Sapaan Personal</h2>
            <p>Ubah sapaan Studio Halo menjadi kartu pos tipografi khusus untuk nama pilihan Anda.</p>

            <form method="GET" action="{{ route('studio.card') }}" class="form-stack">
                <div class="field">
                    <label for="nama">Nama Penerima</label>
                    <input id="nama" name="nama" type="text" placeholder="Contoh: Nadia Pratama" value="Mahasiswa PBKK" required>
                </div>

                <div class="field">
                    <label for="lang">Bahasa Sapaan</label>
                    <select id="lang" name="lang">
                        @foreach ($languages as $code => $item)
                            <option value="{{ $code }}" @selected($code === $activeLanguage['code'])>
                                {{ $item['label'] }} ({{ $item['native'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="theme">Palet Kartu</label>
                    <select id="theme" name="theme">
                        @foreach ($themes as $key => $palette)
                            <option value="{{ $key }}">{{ $palette['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="pesan">Catatan Singkat (Opsional)</label>
                    <input id="pesan" name="pesan" type="text" placeholder="Selamat belajar Laravel 13 di PBKK Week 13!">
                </div>

                <button type="submit" class="btn">Tampilkan Kartu Sapaan</button>
            </form>
        </div>

        <div class="panel">
            <h2>Eksplorasi Endpoint Aplikasi</h2>
            <p>Selain antarmuka HTML, Studio Halo menyediakan respons plain text dan JSON API untuk latihan integrasi.</p>

            <ul class="endpoint-list">
                <li class="endpoint-item">
                    <span><span class="badge-get">GET</span> <code class="mono">/sapa/Nadia</code></span>
                    <a href="{{ route('studio.card', ['nama' => 'Nadia', 'lang' => $activeLanguage['code']]) }}">Buka →</a>
                </li>
                <li class="endpoint-item">
                    <span><span class="badge-get">GET</span> <code class="mono">/hello.txt</code></span>
                    <a href="{{ route('studio.plain', ['lang' => $activeLanguage['code']]) }}">Buka →</a>
                </li>
                <li class="endpoint-item">
                    <span><span class="badge-get">GET</span> <code class="mono">/api/hello</code></span>
                    <a href="{{ route('api.hello', ['lang' => $activeLanguage['code']]) }}">Buka →</a>
                </li>
                <li class="endpoint-item">
                    <span><span class="badge-get">GET</span> <code class="mono">/api/hello/Nadia</code></span>
                    <a href="{{ route('api.hello.personal', ['nama' => 'Nadia', 'lang' => $activeLanguage['code']]) }}">Buka →</a>
                </li>
                <li class="endpoint-item">
                    <span><span class="badge-get">GET</span> <code class="mono">/api/languages</code></span>
                    <a href="{{ route('api.languages') }}">Buka →</a>
                </li>
            </ul>
        </div>
    </section>
@endsection
