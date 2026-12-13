@extends('layouts.studio')

@section('title', $headline.' — Kartu Sapaan Studio Halo')

@push('styles')
<style>
    .card-stage {
        background: {{ $theme['bg'] }};
        color: {{ $theme['ink'] }};
        border: 2px solid {{ $theme['ink'] }};
        border-radius: 22px;
        padding: 42px 36px;
        box-shadow: 10px 10px 0 {{ $theme['accent'] }};
        position: relative;
    }
    .card-badge {
        display: inline-block;
        background: {{ $theme['badge'] }};
        color: {{ $theme['ink'] }};
        padding: 6px 12px;
        border-radius: 999px;
        font-family: var(--mono);
        font-size: 0.78rem;
        margin-bottom: 22px;
    }
    .card-headline {
        font-family: var(--serif);
        font-size: clamp(2.3rem, 6vw, 4.4rem);
        line-height: 1.06;
        letter-spacing: -0.025em;
        margin: 0 0 18px;
    }
    .card-note {
        font-size: 1.12rem;
        max-width: 620px;
        opacity: 0.88;
        margin: 0 0 28px;
    }
    .card-foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 18px;
        border-top: 1px dashed {{ $theme['accent'] }};
        font-size: 0.84rem;
    }
    .controls {
        margin-top: 26px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 18px;
    }
    .control-box {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px;
    }
    .control-box h3 {
        margin: 0 0 12px;
        font-size: 0.92rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
    }
    .chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .chip {
        text-decoration: none;
        font-size: 0.84rem;
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--paper);
    }
    .chip.active {
        background: var(--ink);
        color: #FFFFFF;
        border-color: var(--ink);
    }
    @media print {
        .topbar, .controls, .footer { display: none; }
        .card-stage { box-shadow: none; }
    }
</style>
@endpush

@section('content')
    <article class="card-stage" dir="{{ $activeLanguage['dir'] }}">
        <div class="card-badge" dir="ltr">
            KARTU SAPAAN PERSONAL · {{ strtoupper($activeLanguage['code']) }} · {{ strtoupper($theme['name']) }}
        </div>

        <h1 class="card-headline">{{ $headline }}</h1>
        <p class="card-note">{{ $customMessage }}</p>

        <div class="card-foot" dir="ltr">
            <span class="mono">Penerima: {{ $recipient }}</span>
            <span class="mono">Studio Halo · Laravel {{ $laravelVersion }}</span>
        </div>
    </article>

    <section class="controls">
        <div class="control-box">
            <h3>Ganti Bahasa</h3>
            <div class="chips">
                @foreach ($languages as $code => $item)
                    <a class="chip {{ $code === $activeLanguage['code'] ? 'active' : '' }}"
                       href="{{ route('studio.card', ['nama' => $recipient, 'lang' => $code, 'theme' => $themeKey]) }}">
                        {{ $item['native'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="control-box">
            <h3>Ganti Palet Tema</h3>
            <div class="chips">
                @foreach ($themes as $key => $palette)
                    <a class="chip {{ $key === $themeKey ? 'active' : '' }}"
                       href="{{ route('studio.card', ['nama' => $recipient, 'lang' => $activeLanguage['code'], 'theme' => $key]) }}">
                        {{ $palette['name'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="control-box">
            <h3>Format Alternatif</h3>
            <div class="chips">
                <a class="chip" href="{{ route('studio.card.plain', ['nama' => $recipient, 'lang' => $activeLanguage['code']]) }}">
                    Lihat Plain Text
                </a>
                <a class="chip" href="{{ route('api.hello.personal', ['nama' => $recipient, 'lang' => $activeLanguage['code']]) }}">
                    Lihat JSON API
                </a>
                <a class="chip" href="javascript:window.print()">Cetak Kartu</a>
            </div>
        </div>
    </section>
@endsection
