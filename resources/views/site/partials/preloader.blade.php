{{--
    Preloader logo. Dirender server dengan CSS dan skrip inline supaya langsung tampil
    sebelum CSS/JS Vite dimuat (tidak ada kilasan isi halaman). Hilang saat window "load",
    paling cepat setelah animasi logo selesai, paling lambat 8 detik.
--}}
@php($preloaderLogo = asset('assets/logo-humam-studio.webp'))
<style>
    /* Ruang scrollbar dipesan sejak awal supaya lebar halaman tidak berubah saat kunci dilepas. */
    html { scrollbar-gutter: stable; }
    html.pl-lock { overflow: hidden; }
    /* Hero baru dianimasikan saat preloader mulai menghilang. */
    html.pl-lock .hero .animate__animated { animation-play-state: paused; }
    #preloader {
        position: fixed; inset: 0; z-index: 10000;
        display: grid; place-items: center;
        background: radial-gradient(120% 90% at 50% 45%, #14101f 0%, #09090b 60%);
        overflow: hidden;
        transition: opacity .7s ease .15s, visibility 0s linear .85s;
    }
    #preloader.is-done { opacity: 0; visibility: hidden; }

    #preloader .pl-glow {
        position: absolute; width: min(110vw, 820px); aspect-ratio: 2 / 1;
        background:
            radial-gradient(closest-side at 32% 55%, rgba(192, 38, 255, .30), transparent),
            radial-gradient(closest-side at 68% 45%, rgba(37, 99, 235, .26), transparent);
        filter: blur(30px);
        animation: pl-breathe 3.2s ease-in-out infinite alternate;
    }

    #preloader .pl-stage {
        position: relative; width: min(78vw, 440px);
        display: flex; flex-direction: column; align-items: center; gap: clamp(1.5rem, 5vw, 2.25rem);
        transition: transform .7s cubic-bezier(.22, 1, .36, 1), opacity .5s ease;
    }
    #preloader.is-done .pl-stage { transform: scale(1.08); opacity: 0; }

    #preloader .pl-logo { position: relative; width: 100%; }
    #preloader .pl-logo img {
        display: block; width: 100%; height: auto;
        animation: pl-reveal 1.2s cubic-bezier(.22, 1, .36, 1) .1s both;
    }

    /* Kilap krom yang hanya mengenai piksel logo (dimasker dengan logonya sendiri). */
    #preloader .pl-shine {
        position: absolute; inset: 0; pointer-events: none;
        -webkit-mask: var(--pl-logo) center / 100% 100% no-repeat;
        mask: var(--pl-logo) center / 100% 100% no-repeat;
        background: linear-gradient(105deg, transparent 40%, rgba(255, 255, 255, .9) 50%, transparent 60%) 100% 0 / 250% 100% no-repeat;
        mix-blend-mode: screen;
        animation: pl-shine 2.4s cubic-bezier(.45, 0, .25, 1) 1.1s infinite;
    }

    /* Kilau di atas bintang logo. */
    #preloader .pl-spark {
        position: absolute; left: 35.2%; top: 12.8%; width: 11%; aspect-ratio: 1;
        translate: -50% -50%; pointer-events: none;
        filter: drop-shadow(0 0 6px #fff) drop-shadow(0 0 14px #c026ff);
        opacity: 0;
        animation: pl-twinkle 2.4s ease-in-out 1.1s infinite;
    }
    #preloader .pl-spark::before {
        content: ""; position: absolute; inset: 0; background: #fff;
        clip-path: polygon(50% 0, 57% 43%, 100% 50%, 57% 57%, 50% 100%, 43% 57%, 0 50%, 43% 43%);
    }

    #preloader .pl-bar {
        width: 58%; height: 3px; border-radius: 999px; overflow: hidden;
        background: rgba(255, 255, 255, .08);
        animation: pl-fade .6s ease .5s both;
    }
    #preloader .pl-bar span {
        display: block; height: 100%;
        background: linear-gradient(90deg, #e11cf5, #8b2cf5 40%, #2563eb 75%, #38bdf8);
        box-shadow: 0 0 12px rgba(168, 85, 247, .8);
        transform-origin: left; transform: scaleX(var(--pl-progress, .05));
        transition: transform .45s ease;
    }

    @keyframes pl-reveal {
        from { clip-path: inset(0 100% 0 0); filter: blur(10px); transform: translateX(-14px); opacity: .4; }
        to { clip-path: inset(0 0 0 0); filter: blur(0); transform: none; opacity: 1; }
    }
    @keyframes pl-shine {
        0% { background-position: 100% 0; }
        55%, 100% { background-position: 0 0; }
    }
    @keyframes pl-twinkle {
        0%, 45%, 100% { opacity: 0; transform: scale(.2) rotate(0deg); }
        58% { opacity: 1; transform: scale(1) rotate(45deg); }
        72% { opacity: 0; transform: scale(.3) rotate(90deg); }
    }
    @keyframes pl-breathe {
        from { opacity: .65; transform: scale(.96); }
        to { opacity: 1; transform: scale(1.04); }
    }
    @keyframes pl-fade { from { opacity: 0; } to { opacity: 1; } }

    @media (prefers-reduced-motion: reduce) {
        #preloader *, #preloader *::before { animation: none !important; }
        #preloader .pl-spark { display: none; }
        #preloader .pl-stage { transition: opacity .3s ease; }
        #preloader.is-done .pl-stage { transform: none; }
    }
</style>
<noscript><style>#preloader { display: none !important; } html.pl-lock { overflow: auto; }</style></noscript>

<div id="preloader" role="status" aria-live="polite" aria-label="Loading" style="--pl-logo: url('{{ $preloaderLogo }}')">
    <div class="pl-glow" aria-hidden="true"></div>
    <div class="pl-stage">
        <div class="pl-logo">
            <img src="{{ $preloaderLogo }}" alt="{{ $settings['brand_text'] ?: 'Humam Studio' }}" width="1000" height="240" fetchpriority="high">
            <span class="pl-shine" aria-hidden="true"></span>
            <span class="pl-spark" aria-hidden="true"></span>
        </div>
        <div class="pl-bar" aria-hidden="true"><span></span></div>
    </div>
</div>

<script>
    (function () {
        var el = document.getElementById('preloader');
        if (!el) return;

        var root = document.documentElement;
        var bar = el.querySelector('.pl-bar span');
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var minShow = reduce ? 300 : 1900; // biarkan animasi logo dan satu kilap selesai
        var started = Date.now();
        var progress = 0.08;
        var finished = false;

        var setProgress = function (value) { bar.style.setProperty('--pl-progress', value); };

        root.classList.add('pl-lock');
        setProgress(progress);

        // Progres "merayap" mendekati 90% selama halaman dimuat, lalu penuh saat selesai.
        var trickle = setInterval(function () {
            progress += (0.9 - progress) * 0.08;
            setProgress(progress.toFixed(3));
        }, 200);

        function finish() {
            if (finished) return;
            finished = true;
            clearInterval(trickle);
            setProgress(1);

            setTimeout(function () {
                el.classList.add('is-done');
                root.classList.remove('pl-lock');
                setTimeout(function () {
                    el.remove();
                    document.dispatchEvent(new CustomEvent('preloader:done'));
                }, 900);
            }, Math.max(minShow - (Date.now() - started), 0) + 350);
        }

        if (document.readyState === 'complete') finish();
        else window.addEventListener('load', finish, { once: true });
        setTimeout(finish, 8000);
    })();
</script>
