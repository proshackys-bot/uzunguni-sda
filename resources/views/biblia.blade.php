@extends('layout')

@section('title', 'Biblia - Uzunguni SDA Church Mbeya')

@section('content')
<style>
    main {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    .bible-hero {
        min-height: 70vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #ffffff;
        padding: 56px 20px;
        background:
            linear-gradient(180deg, rgba(15, 23, 42, 0.72) 0%, rgba(30, 58, 95, 0.78) 65%, rgba(15, 23, 42, 0.92) 100%),
            url('{{ asset("images/biblia-bg.jpg") }}') center/cover no-repeat,
            #1e3a5f;
    }

    .bible-eyebrow {
        font-size: 12px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #e2e8f0;
        margin-bottom: 14px;
        font-weight: 600;
    }

    .bible-title {
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(30px, 4.8vw, 52px);
        line-height: 1.15;
        margin: 0 0 16px 0;
        max-width: 720px;
    }

    .bible-subtitle {
        max-width: 580px;
        line-height: 1.6;
        color: #e2e8f0;
        margin: 0 0 26px 0;
    }

    .bible-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .bible-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #0f172a;
        text-decoration: none;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 999px;
    }

    .bible-icon-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        text-decoration: none;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .bible-quote {
        max-width: 600px;
        font-family: Georgia, "Times New Roman", serif;
        line-height: 1.65;
        margin-bottom: 8px;
    }

    .bible-ref {
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #cbd5e1;
    }

    .bible-reader {
        max-width: 820px;
        margin: 36px auto;
        background: #ffffff;
        padding: 24px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .reader-controls {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .reader-controls select,
    .reader-controls input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 15px;
    }

    .verse-output {
        background: #f8fafc;
        border-left: 4px solid #1e3a5f;
        padding: 16px 18px;
        border-radius: 6px;
    }

    .bell-link {
        position: fixed;
        left: 20px;
        bottom: 20px;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #1f2937;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
</style>

<section class="bible-hero">
    <div class="bible-eyebrow">Fungua Neno</div>
    <h1 class="bible-title">Anza na Kifungu Kimoja Leo.</h1>
    <p class="bible-subtitle">
        Jifunze Maandiko kwa utulivu, tafakari ahadi za Mungu, na uweke Neno lake kuwa mwongozo wa kila siku.
    </p>

    <div class="bible-actions">
        <a href="#kisomaji" class="bible-cta">Jifunze Biblia</a>
        <a href="tel:+255700000000" class="bible-icon-btn" title="Piga Simu" aria-label="Piga Simu">☎</a>
        <a href="/maombi" class="bible-icon-btn" title="Omba Nasi" aria-label="Omba Nasi">✉</a>
    </div>

    <p class="bible-quote">“Neno lako ni taa ya miguu yangu, na mwanga wa njia yangu.”</p>
    <div class="bible-ref">Zaburi 119:105</div>
</section>

<section id="kisomaji" class="bible-reader">
    <h2 style="margin-top:0; color:#1e3a5f;">Kisomaji cha Haraka</h2>

    <div class="reader-controls">
        <select id="kitabu" aria-label="Chagua Kitabu">
            <option value="Zaburi">Zaburi</option>
            <option value="Yohana">Yohana</option>
            <option value="Isaya">Isaya</option>
            <option value="Warumi">Warumi</option>
        </select>
        <input type="number" id="sura" min="1" value="23" aria-label="Sura">
        <input type="text" id="mstari" value="1" placeholder="Mstari (mf. 1 au 1-3)" aria-label="Mstari">
    </div>

    <div class="verse-output" id="matokeo-fungu">
        <strong>Zaburi 23:1</strong> — Bwana ndiye mchungaji wangu, sitapungukiwa na kitu.
    </div>
</section>

<a href="/matangazo" class="bell-link" title="Matangazo" aria-label="Matangazo">🔔</a>

<script>
    (function () {
        const sampuli = {
            'Zaburi:119:105': 'Neno lako ni taa ya miguu yangu, na mwanga wa njia yangu.',
            'Zaburi:23:1': 'Bwana ndiye mchungaji wangu, sitapungukiwa na kitu.',
            'Yohana:3:16': 'Kwa maana jinsi hii Mungu aliupenda ulimwengu, hata akamtoa Mwanawe pekee...',
            'Isaya:43:18-19': 'Tazameni, mimi ninafanya kitu kipya. Nitafanya njia nyikani...',
            'Warumi:8:28': 'Nasi twajua ya kuwa katika mambo yote Mungu hufanya kazi pamoja...'
        };

        const kitabu = document.getElementById('kitabu');
        const sura = document.getElementById('sura');
        const mstari = document.getElementById('mstari');
        const pato = document.getElementById('matokeo-fungu');

        function sasisha() {
            const ref = `${kitabu.value}:${sura.value || 1}:${mstari.value.trim() || 1}`;
            const maandiko = sampuli[ref] || 'Weka hifadhi/API ya Biblia ya Kiswahili hapa ili kupakia mistari yote kiotomatiki.';
            pato.innerHTML = `<strong>${ref.replace(':', ' ')}</strong> — ${maandiko}`;
        }

        kitabu.addEventListener('change', sasisha);
        sura.addEventListener('input', sasisha);
        mstari.addEventListener('input', sasisha);
    })();
</script>
@endsection
