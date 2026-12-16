<!-- === GLOBAL: Bootstrap Icons === -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  html,
  body {
    overflow-x: hidden;
  }

  .btn,
  .btn:hover,
  .btn:focus {
    text-decoration: none !important;
  }

  /* ====== HERO ====== */
  .hero-split {
    position: relative;
    isolation: isolate;
    padding: 4.2rem 0 3.2rem;
    background:
      radial-gradient(1100px 520px at 100% -8%, rgba(106, 17, 203, .18), transparent 60%),
      radial-gradient(1000px 520px at -8% 110%, rgba(37, 117, 252, .15), transparent 60%),
      linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
  }

  .hero-split .container {
    position: relative;
    z-index: 1;
  }

  .hs-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    align-items: center;
  }

  @media(min-width:992px) {
    .hs-grid {
      grid-template-columns: 1.05fr .95fr;
      gap: 2.6rem;
    }
  }

  .pre-badge {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .44rem .78rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: var(--ink-soft);
    font-weight: 800;
    font-size: .92rem;
  }

  .h-title {
    font-family: var(--font-display);
    color: var(--ink);
    font-weight: 800;
    letter-spacing: .2px;
    line-height: 1.06;
  }

  .h-desc {
    color: var(--ink-soft);
    font-size: 1.08rem;
    line-height: 1.65;
    font-weight: 500;
  }

  .btn-cta {
    background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
    border: 0;
    color: #fff;
    font-weight: 700;
    padding: .72rem 1.15rem;
    border-radius: var(--radius-sm);
    box-shadow: 0 14px 30px rgba(42, 160, 255, .20);
    transition: transform .18s ease, filter .18s ease, box-shadow .18s ease;
  }

  .btn-cta:hover {
    transform: translateY(-1px);
    filter: brightness(.99);
    box-shadow: 0 16px 34px rgba(42, 160, 255, .24);
  }

  .reveal {
    opacity: 0;
    transform: translateY(10px);
    animation: rev .6s ease forwards;
  }

  .reveal.d1 {
    animation-delay: .06s
  }

  .reveal.d2 {
    animation-delay: .14s
  }

  @keyframes rev {
    to {
      opacity: 1;
      transform: none
    }
  }

  .features {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 1rem;
  }

  .feature {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: .6rem .8rem;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 14px;
    box-shadow: 0 12px 26px rgba(0, 0, 0, .06);
  }

  .fx-icon {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .30);
  }

  .fx-purple {
    background: linear-gradient(135deg, #8e2de2, #4a00e0);
  }

  .fx-blue {
    background: linear-gradient(135deg, #2193b0, #6dd5ed);
  }

  .fx-green {
    background: linear-gradient(135deg, #56ab2f, #a8e063);
  }

  .illustration {
    position: relative;
    min-height: 320px;
  }

  .ill-tilt {
    perspective: 1000px
  }

  .ill-layer {
    transform-style: preserve-3d;
    transition: transform .35s ease;
  }

  .ill-tilt:hover .ill-layer {
    transform: rotateX(4deg) rotateY(-4deg) scale(1.01);
  }

  .ill-card {
    position: relative;
    background: rgba(255, 255, 255, .9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(15, 23, 42, .10);
    border-radius: 20px;
    box-shadow: 0 26px 70px rgba(2, 6, 23, .12);
    padding: 1rem;
    max-width: 560px;
    margin-left: auto;
  }

  .ill-ring {
    position: absolute;
    right: -28px;
    top: -28px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: conic-gradient(from 0deg, #6a11cb, #2575fc, #38ef7d, #ffd200, #6a11cb);
    filter: blur(6px);
    opacity: .35;
    animation: spin 10s linear infinite;
  }

  @keyframes spin {
    to {
      transform: rotate(360deg)
    }
  }

  @keyframes growBar {
    from {
      transform: scaleY(0.1)
    }

    to {
      transform: scaleY(1)
    }
  }

  @keyframes spinPie {
    from {
      stroke-dashoffset: 380
    }

    to {
      stroke-dashoffset: 0
    }
  }

  @keyframes slideIn {
    from {
      transform: translateY(14px);
      opacity: 0
    }

    to {
      transform: translateY(0);
      opacity: 1
    }
  }

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1)
    }

    50% {
      transform: scale(1.06)
    }
  }

  @media(max-width:991.98px) {
    .ill-card {
      margin-inline: auto
    }

    .ill-tilt:hover .ill-layer {
      transform: none
    }
  }

  /* ====== QUICK ACTIONS ====== */
  .qa-wrap {
    position: relative;
    overflow: clip;
    padding: 2.8rem 0 1.6rem;
    background: radial-gradient(820px 360px at 98% -10%, rgba(106, 17, 203, .10), transparent 60%), radial-gradient(820px 360px at -10% 108%, rgba(37, 117, 252, .08), transparent 60%);
  }

  .qa-head {
    text-align: center;
    margin-bottom: 1.6rem;
  }

  .qa-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: #375277;
    font-weight: 800;
    font-size: .92rem;
  }

  .qa-title {
    margin: .5rem 0 .25rem;
    color: #172234;
    letter-spacing: .2px;
    font-weight: 900;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem);
  }

  .qa-sub {
    color: #4a5b70;
    font-weight: 500;
  }

  .qcard {
    position: relative;
    border-radius: 18px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .42), rgba(37, 117, 252, .42), rgba(56, 239, 125, .32));
    transition: transform .22s ease, box-shadow .22s ease;
  }

  .qcard-inner {
    position: relative;
    border-radius: 17px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    backdrop-filter: blur(8px);
    overflow: hidden;
    height: 100%;
  }

  .qicon {
    position: absolute;
    top: 16px;
    left: 16px;
    width: 58px;
    height: 58px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 24px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35), 0 12px 26px rgba(0, 0, 0, .10);
    animation: bob2 5.8s ease-in-out infinite;
  }

  @keyframes bob2 {

    0%,
    100% {
      transform: translateY(0)
    }

    50% {
      transform: translateY(-7px)
    }
  }

  .qi-blue {
    background: linear-gradient(135deg, #2193b0, #6dd5ed)
  }

  .qi-violet {
    background: linear-gradient(135deg, #8e2de2, #4a00e0)
  }

  .qi-green {
    background: linear-gradient(135deg, #20c997, #00c2a8)
  }

  .qbody {
    padding: 1.25rem;
    margin-top: 64px;
  }

  .qtitle {
    color: #121c2b;
    font-weight: 900;
    font-size: clamp(1.15rem, .6vw + 1rem, 1.45rem);
    margin-bottom: .25rem;
  }

  .qdesc {
    color: #516276;
    font-weight: 500;
    margin-bottom: 1rem;
  }

  .qbtn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: .48rem;
    width: 100%;
    border: 0;
    border-radius: var(--radius-sm);
    padding: .70rem 1rem;
    color: #fff;
    font-weight: 600;
    background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
    box-shadow: 0 12px 24px rgba(42, 160, 255, .20);
    transition: transform .18s ease, filter .18s ease, box-shadow .18s ease;
    text-decoration: none !important;
  }

  .qbtn i {
    transition: transform .18s ease
  }

  .qbtn:hover {
    transform: translateY(-1px);
    filter: brightness(.98);
    box-shadow: 0 14px 28px rgba(42, 160, 255, .24)
  }

  .qbtn:hover i {
    transform: translateX(4px)
  }

  .qcard:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 46px rgba(16, 24, 40, .12)
  }

  .stagger {
    opacity: 0;
    transform: translateY(10px);
    animation: show .6s ease forwards
  }

  .stagger.s1 {
    animation-delay: .08s
  }

  .stagger.s2 {
    animation-delay: .18s
  }

  .stagger.s3 {
    animation-delay: .28s
  }

  @keyframes show {
    to {
      opacity: 1;
      transform: none
    }
  }

  /* ====== HOW IT WORKS ====== */
  .hiw-clean {
    position: relative;
    padding: 2.8rem 0;
    background: radial-gradient(900px 360px at 105% -8%, rgba(124, 58, 237, .10), transparent 60%), radial-gradient(900px 360px at -5% 108%, rgba(59, 130, 246, .08), transparent 60%), linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
  }

  .hiw-block {
    margin-bottom: 2.2rem
  }

  .hiw-head {
    text-align: center;
    margin-bottom: 1.2rem
  }

  .hiw-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: #375277;
    font-weight: 800;
    font-size: .92rem
  }

  .hiw-title {
    margin: .5rem 0 .2rem;
    color: #172234;
    letter-spacing: .2px;
    font-weight: 900;
    font-size: clamp(1.4rem, 1.1vw + 1rem, 1.8rem)
  }

  .hiw-sub {
    color: #4a5b70;
    font-weight: 500;
    margin: 0
  }

  .hiw-card {
    position: relative;
    border-radius: 18px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .42), rgba(37, 117, 252, .42), rgba(56, 239, 125, .32));
    transition: transform .22s ease, box-shadow .22s ease
  }

  .hiw-inner {
    border-radius: 17px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    backdrop-filter: blur(8px);
    padding: 1.15rem
  }

  .hiw-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 42px rgba(16, 24, 40, .12)
  }

  .steps {
    display: grid;
    gap: .9rem;
    grid-template-columns: 1fr
  }

  @media(min-width:576px) {
    .steps {
      grid-template-columns: repeat(2, 1fr)
    }
  }

  @media(min-width:992px) {
    .steps.itrs {
      grid-template-columns: repeat(5, 1fr)
    }

    .steps.gst4 {
      grid-template-columns: repeat(4, 1fr)
    }
  }

  .step {
    position: relative;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 14px;
    padding: 1rem .9rem;
    display: flex;
    flex-direction: column;
    gap: .55rem;
    box-shadow: 0 12px 26px rgba(0, 0, 0, .06);
    transition: transform .15s ease, box-shadow .15s ease;
    min-height: 120px
  }

  .step:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, .08)
  }

  .s-ico {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3)
  }

  .g-blue {
    background: linear-gradient(135deg, #3b82f6, #60a5fa)
  }

  .g-cyan {
    background: linear-gradient(135deg, #06b6d4, #22d3ee)
  }

  .g-purple {
    background: linear-gradient(135deg, #8b5cf6, #6366f1)
  }

  .g-green {
    background: linear-gradient(135deg, #22c55e, #86efac)
  }

  .g-amber {
    background: linear-gradient(135deg, #f59e0b, #fbbf24)
  }

  .step h6 {
    margin: 0;
    color: #172234;
    font-weight: 900;
    font-size: 1rem
  }

  .step p {
    margin: 0;
    color: #5a6e86;
    font-weight: 600;
    font-size: .92rem
  }

  .fade {
    opacity: 0;
    transform: translateY(8px);
    animation: f .5s ease forwards
  }

  .fd1 {
    animation-delay: .06s
  }

  .fd2 {
    animation-delay: .12s
  }

  .fd3 {
    animation-delay: .18s
  }

  .fd4 {
    animation-delay: .24s
  }

  .fd5 {
    animation-delay: .30s
  }

  @keyframes f {
    to {
      opacity: 1;
      transform: none
    }
  }

  /* ====== SERVICES SLIDER ====== */
  .svc-wrap {
    position: relative;
    padding: 2.8rem 0 2.4rem;
    background: radial-gradient(950px 420px at 110% -10%, rgba(37, 117, 252, .10), transparent 60%), radial-gradient(950px 420px at -10% 110%, rgba(56, 239, 125, .10), transparent 60%);
  }

  .svc-head {
    text-align: center;
    margin-bottom: 1.2rem
  }

  .svc-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: var(--ink-soft);
    font-weight: 800;
    font-size: .92rem
  }

  .svc-title {
    margin: .5rem 0 .25rem;
    font-family: var(--font-display);
    color: var(--ink);
    letter-spacing: .2px;
    font-weight: 800;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem)
  }

  .svc-sub {
    color: #4a5b70;
    font-weight: 500
  }

  .svc-slider {
    position: relative;
    max-width: 1140px;
    margin-inline: auto
  }

  .svc-viewport {
    overflow: hidden;
    border-radius: 18px;
    position: relative;
    background: #ffffffb3;
    backdrop-filter: blur(6px);
    border: 1px solid rgba(0, 0, 0, .06)
  }

  .svc-track {
    display: flex;
    will-change: transform;
    transition: transform .6s cubic-bezier(.22, .7, .18, 1)
  }

  .svc-slide {
    flex: 0 0 100%;
    padding: 1rem
  }

  .svc-grid {
    display: grid;
    gap: .9rem;
    grid-template-columns: repeat(2, 1fr)
  }

  @media(min-width:576px) {
    .svc-grid {
      grid-template-columns: repeat(3, 1fr)
    }
  }

  @media(min-width:992px) {
    .svc-grid {
      grid-template-columns: repeat(4, 1fr)
    }
  }

  .svc-card {
    display: flex;
    align-items: center;
    gap: .7rem;
    padding: .9rem .95rem;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 14px;
    box-shadow: 0 12px 26px rgba(0, 0, 0, .06);
    transition: transform .16s ease, box-shadow .16s ease
  }

  .svc-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, .08)
  }

  .svc-ico {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
  }

  .svc-title-sm {
    margin: 0;
    color: #172234;
    font-weight: 800;
    font-size: 1rem
  }

  .gs1 {
    background: linear-gradient(135deg, #8e2de2, #4a00e0)
  }

  .gs2 {
    background: linear-gradient(135deg, #2193b0, #6dd5ed)
  }

  .gs3 {
    background: linear-gradient(135deg, #56ab2f, #a8e063)
  }

  .gs4 {
    background: linear-gradient(135deg, #ff6a88, #ff99ac)
  }

  .gs5 {
    background: linear-gradient(135deg, #f59e0b, #fbbf24)
  }

  .gs6 {
    background: linear-gradient(135deg, #06b6d4, #22d3ee)
  }

  .svc-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: .6rem;
    margin-top: .9rem
  }

  .svc-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    border: 1px solid rgba(2, 6, 23, .12);
    background: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 10px 22px rgba(2, 6, 23, .06);
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease
  }

  .svc-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 26px rgba(2, 6, 23, .08)
  }

  .svc-dots {
    display: flex;
    gap: .4rem
  }

  .svc-dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: #d1d9e6;
    transition: width .2s ease, background .2s ease
  }

  .svc-dot.active {
    width: 22px;
    background: #5b7cfa;
    border-radius: 999px
  }

  @keyframes cardPop {
    from {
      transform: translateY(6px);
      opacity: .0
    }

    to {
      transform: none;
      opacity: 1
    }
  }

  .svc-slide.active .svc-card {
    animation: cardPop .45s ease both
  }

  .svc-slide.active .svc-card:nth-child(1) {
    animation-delay: .04s
  }

  .svc-slide.active .svc-card:nth-child(2) {
    animation-delay: .08s
  }

  .svc-slide.active .svc-card:nth-child(3) {
    animation-delay: .12s
  }

  .svc-slide.active .svc-card:nth-child(4) {
    animation-delay: .16s
  }

  .svc-slide.active .svc-card:nth-child(5) {
    animation-delay: .20s
  }

  .svc-slide.active .svc-card:nth-child(6) {
    animation-delay: .24s
  }

  .svc-slide.active .svc-card:nth-child(7) {
    animation-delay: .28s
  }

  .svc-slide.active .svc-card:nth-child(8) {
    animation-delay: .32s
  }

  /* ====== WHY CHOOSE ====== */
  .why-wrap {
    position: relative;
    padding: 2.8rem 0 2.6rem;
    isolation: isolate;
    background: radial-gradient(900px 380px at 105% -10%, rgba(124, 58, 237, .10), transparent 60%), radial-gradient(900px 380px at -8% 108%, rgba(59, 130, 246, .10), transparent 60%), linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
  }

  .why-head {
    text-align: center;
    margin-bottom: 1.4rem
  }

  .why-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: #375277;
    font-weight: 800;
    font-size: .92rem
  }

  .why-title {
    margin: .5rem 0 .25rem;
    color: #172234;
    letter-spacing: .2px;
    font-weight: 900;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem)
  }

  .why-sub {
    color: #4a5b70;
    font-weight: 500;
    margin: 0
  }

  .why-grid {
    display: grid;
    gap: 1rem;
    grid-template-columns: 1fr
  }

  @media(min-width:576px) {
    .why-grid {
      grid-template-columns: repeat(2, 1fr)
    }
  }

  @media(min-width:992px) {
    .why-grid {
      grid-template-columns: repeat(3, 1fr)
    }
  }

  .wcard {
    position: relative;
    border-radius: 18px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .42), rgba(37, 117, 252, .42), rgba(56, 239, 125, .32));
    transition: transform .22s ease, box-shadow .22s ease;
  }

  .wcard-inner {
    border-radius: 17px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    backdrop-filter: blur(8px);
    padding: 1.05rem 1rem;
    min-height: 132px;
    display: flex;
    gap: .9rem;
    align-items: flex-start;
  }

  .w-ico {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
  }

  .w-blue {
    background: linear-gradient(135deg, #2193b0, #6dd5ed)
  }

  .w-violet {
    background: linear-gradient(135deg, #8e2de2, #4a00e0)
  }

  .w-green {
    background: linear-gradient(135deg, #22c55e, #86efac)
  }

  .w-amber {
    background: linear-gradient(135deg, #f59e0b, #fbbf24)
  }

  .w-rose {
    background: linear-gradient(135deg, #ff6a88, #ff99ac)
  }

  .w-cyan {
    background: linear-gradient(135deg, #06b6d4, #22d3ee)
  }

  .w-title {
    margin: .15rem 0 .2rem;
    color: #1b2637;
    font-weight: 900;
    font-size: 1.05rem
  }

  .w-desc {
    margin: 0;
    color: #5a6e86;
    font-weight: 600
  }

  .wcard:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 46px rgba(16, 24, 40, .12)
  }

  .w-fade {
    opacity: 0;
    transform: translateY(10px);
    animation: wf .55s ease forwards
  }

  .wd1 {
    animation-delay: .06s
  }

  .wd2 {
    animation-delay: .12s
  }

  .wd3 {
    animation-delay: .18s
  }

  .wd4 {
    animation-delay: .24s
  }

  .wd5 {
    animation-delay: .30s
  }

  .wd6 {
    animation-delay: .36s
  }

  @keyframes wf {
    to {
      opacity: 1;
      transform: none
    }
  }

  /* ====== PRICING ====== */
  .price-wrap {
    position: relative;
    padding: 2.8rem 0 2.6rem;
    background: radial-gradient(900px 380px at 105% -10%, rgba(59, 130, 246, .10), transparent 60%), radial-gradient(900px 380px at -8% 108%, rgba(56, 239, 125, .10), transparent 60%), linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
  }

  .price-head {
    text-align: center;
    margin-bottom: 1.4rem
  }

  .price-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: var(--ink-soft);
    font-weight: 800;
    font-size: .92rem
  }

  .price-title {
    margin: .5rem 0 .25rem;
    font-family: var(--font-display);
    color: var(--ink);
    letter-spacing: .2px;
    font-weight: 800;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem)
  }

  .price-sub {
    color: #4a5b70;
    font-weight: 500;
    margin: 0
  }

  .pgrid {
    display: grid;
    gap: 1rem;
    grid-template-columns: 1fr
  }

  @media(min-width:992px) {
    .pgrid {
      grid-template-columns: repeat(2, 1fr)
    }
  }

  .pcard {
    position: relative;
    border-radius: 20px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .38), rgba(37, 117, 252, .38), rgba(56, 239, 125, .28));
    transition: transform .22s ease, box-shadow .22s ease
  }

  .pcard-inner {
    border-radius: 19px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    backdrop-filter: blur(8px);
    padding: 1.2rem
  }

  .pcard:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 46px rgba(16, 24, 40, .12)
  }

  .p-badge {
    position: absolute;
    top: 10px;
    right: -26px;
    transform: rotate(35deg);
    background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    color: #0b4a6e;
    padding: .38rem 2rem;
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .3px;
    border-radius: 6px;
    box-shadow: 0 10px 18px rgba(0, 0, 0, .06)
  }

  .p-title {
    font-weight: 900;
    color: #172234;
    margin-bottom: .35rem;
    font-size: 1.2rem
  }

  .p-desc {
    color: #5a6e86;
    font-weight: 600;
    margin-bottom: .6rem
  }

  .p-price {
    display: flex;
    align-items: baseline;
    gap: .35rem;
    margin: .3rem 0 1rem
  }

  .p-price .amt {
    font-size: 2.1rem;
    font-weight: 900;
    color: #121c2b
  }

  .p-price .per {
    color: #62748b;
    font-weight: 700
  }

  .p-feat {
    display: grid;
    gap: .55rem;
    margin-bottom: 1rem
  }

  .p-feat li {
    list-style: none;
    display: flex;
    align-items: center;
    gap: .55rem;
    color: #445a74;
    font-weight: 600
  }

  .p-feat i {
    color: #10b981
  }

  .p-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: .48rem;
    width: 100%;
    border: 0;
    border-radius: 12px;
    padding: .74rem 1rem;
    color: #fff;
    font-weight: 700;
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
    box-shadow: 0 12px 24px rgba(42, 160, 255, .20);
    transition: transform .18s ease, filter .18s ease, box-shadow .18s ease;
    text-decoration: none !important;
  }

  .p-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.98);
    box-shadow: 0 14px 28px rgba(42, 160, 255, .24)
  }

  /* ====== FAQ (new) ====== */
  .faq-wrap {
    position: relative;
    padding: 2.8rem 0 2.6rem;
    background:
      radial-gradient(950px 420px at 110% -10%, rgba(37, 117, 252, .08), transparent 60%),
      radial-gradient(950px 420px at -10% 110%, rgba(124, 58, 237, .08), transparent 60%),
      linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
  }

  .faq-head {
    text-align: center;
    margin-bottom: 1.4rem
  }

  .faq-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: var(--ink-soft);
    font-weight: 800;
    font-size: .92rem
  }

  .faq-title {
    margin: .5rem 0 .25rem;
    font-family: var(--font-display);
    color: var(--ink);
    letter-spacing: .2px;
    font-weight: 800;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem)
  }

  .faq-sub {
    color: #4a5b70;
    font-weight: 500;
    margin: 0
  }

  .faq-grid {
    max-width: 980px;
    margin: 1.2rem auto 0;
    display: grid;
    gap: .8rem
  }

  .faq-item {
    border-radius: 14px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .34), rgba(37, 117, 252, .34), rgba(56, 239, 125, .24));
  }

  .faq-inner {
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 13px;
    overflow: hidden
  }

  .faq-q {
    width: 100%;
    text-align: left;
    background: #fff;
    border: 0;
    padding: 1rem 1rem;
    display: flex;
    align-items: center;
    gap: .7rem;
    cursor: pointer;
    font-weight: 800;
    color: #142337;
  }

  .faq-q .ico {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff)
  }

  .faq-q .caret {
    margin-left: auto;
    transition: transform .2s ease;
    color: #355071
  }

  .faq-q[aria-expanded="true"] .caret {
    transform: rotate(180deg)
  }

  .faq-a {
    max-height: 0;
    overflow: hidden;
    transition: max-height .3s ease
  }

  .faq-a .content {
    padding: 0 1rem 1rem;
    color: #4a5b70;
    font-weight: 600;
    line-height: 1.6
  }

  .faq-a.open {
    /* just a helper for no-flash */
  }

  /* ====== CONTACT & ENQUIRY ====== */
  .contact-wrap {
    position: relative;
    padding: 2.8rem 0 2.8rem;
    background: radial-gradient(950px 420px at 110% -10%, rgba(37, 117, 252, .10), transparent 60%), radial-gradient(950px 420px at -10% 110%, rgba(56, 239, 125, .10), transparent 60%), linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
  }

  .contact-head {
    text-align: center;
    margin-bottom: 1.4rem
  }

  .contact-pre {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #eef4ff, #f7fbff);
    color: var(--ink-soft);
    font-weight: 800;
    font-size: .92rem
  }

  .contact-title {
    margin: .5rem 0 .25rem;
    font-family: var(--font-display);
    color: var(--ink);
    letter-spacing: .2px;
    font-weight: 800;
    font-size: clamp(1.6rem, 1.2vw + 1.1rem, 2rem)
  }

  .contact-sub {
    color: #4a5b70;
    font-weight: 500;
    margin: 0
  }

  .cgrid {
    display: grid;
    gap: 1rem;
    grid-template-columns: 1fr
  }

  @media(min-width:992px) {
    .cgrid {
      grid-template-columns: 1.1fr .9fr
    }
  }

  .cinfo {
    display: grid;
    gap: 1rem
  }

  .cinfo-card {
    display: flex;
    gap: .9rem;
    align-items: flex-start;
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .06);
    border-radius: 16px;
    padding: 1rem;
    box-shadow: 0 12px 26px rgba(0, 0, 0, .06);
    transition: transform .18s ease, box-shadow .18s ease
  }

  .cinfo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, .08)
  }

  .ci-ico {
    width: 54px;
    min-width: 54px;
    height: 54px;
    border-radius: 14px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35)
  }

  .ci-blue {
    background: linear-gradient(135deg, #2193b0, #6dd5ed)
  }

  .ci-green {
    background: linear-gradient(135deg, #20c997, #00c2a8)
  }

  .ci-violet {
    background: linear-gradient(135deg, #8e2de2, #4a00e0)
  }

  .cinfo-card h6 {
    margin: .15rem 0;
    color: #172234;
    font-weight: 900
  }

  .cinfo-card p {
    margin: 0;
    color: #52667e;
    font-weight: 600
  }

  .cform-shell {
    position: relative;
    border-radius: 18px;
    padding: 1px;
    background: linear-gradient(140deg, rgba(106, 17, 203, .42), rgba(37, 117, 252, .42), rgba(56, 239, 125, .32))
  }

  .cform {
    border-radius: 17px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    backdrop-filter: blur(8px);
    padding: 1rem
  }

  .cgroup {
    position: relative;
    margin-bottom: .9rem
  }

  .cgroup label {
    font-weight: 800;
    color: #203045;
    margin-bottom: .35rem;
    display: block
  }

  .c-input {
    display: flex;
    align-items: center;
    gap: .6rem;
    border: 1px solid rgba(0, 0, 0, .08);
    border-radius: 12px;
    padding: .65rem .8rem;
    background: #fff;
    box-shadow: 0 8px 18px rgba(0, 0, 0, .04) inset;
  }

  .c-input i {
    color: #6b7f99;
    font-size: 18px
  }

  .c-input input,
  .c-input select,
  .c-input textarea {
    border: 0;
    outline: none;
    width: 100%;
    font-weight: 600;
    color: #233246;
    background: transparent
  }

  .c-input textarea {
    min-height: 110px;
    resize: vertical
  }

  .cbtn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: .5rem;
    width: 100%;
    border: 0;
    border-radius: 12px;
    padding: .78rem 1rem;
    color: #fff;
    font-weight: 700;
    background: linear-gradient(135deg, #5b7cfa, #2aa0ff);
    box-shadow: 0 12px 24px rgba(42, 160, 255, .20);
    transition: transform .18s ease, filter .18s ease, box-shadow .18s ease;
  }

  .cbtn:hover {
    transform: translateY(-1px);
    filter: brightness(.98);
    box-shadow: 0 14px 28px rgba(42, 160, 255, .24)
  }

  .csmall {
    color: #5e7390;
    font-weight: 600;
    font-size: .9rem;
    margin-top: .35rem
  }

  /* ====== ITR TIMER BANNER ====== */
  .itr-timer-banner-section {
    padding: 1.5rem 0;
    background: linear-gradient(135deg, #f0fdf4 0%, #e6fced 100%);
    border-top: 1px solid rgba(16, 185, 129, 0.15);
    border-bottom: 1px solid rgba(16, 185, 129, 0.15);
    position: relative;
    overflow: hidden;
  }

  .itr-timer-banner-section::before,
  .itr-timer-banner-section::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
    pointer-events: none;
  }
  .itr-timer-banner-section::before {
    width: 300px;
    height: 300px;
    top: -150px;
    left: -50px;
  }
  .itr-timer-banner-section::after {
    width: 400px;
    height: 400px;
    bottom: -200px;
    right: -100px;
  }

  .itr-banner-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    gap: 1.5rem;
    position: relative;
    z-index: 2;
  }

  @media (min-width: 992px) {
    .itr-banner-card {
      flex-direction: row;
      gap: 3rem;
    }
  }

  .itr-banner-left {
    flex: 1;
    text-align: center;
  }

  @media (min-width: 992px) {
    .itr-banner-left {
      text-align: left;
    }
  }

  .itr-banner-badge-row {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
  }

  @media (min-width: 992px) {
    .itr-banner-badge-row {
      justify-content: flex-start;
    }
  }

  .itr-banner-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: #14532d;
    margin: 0;
    line-height: 1.15;
  }

  .itr-live-badge {
    background: #ef4444;
    color: #fff;
    font-size: 0.75rem;
    font-weight: 800;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    animation: livePulse 1.8s infinite ease-in-out;
  }

  @keyframes livePulse {
    0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
    50% { transform: scale(1.05); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
  }

  .itr-banner-subtitle {
    font-size: 1rem;
    color: #166534;
    font-weight: 500;
    margin: 0 0 1rem;
  }

  .itr-countdown-wrap {
    display: inline-flex;
    gap: 0.75rem;
    align-items: center;
    margin-top: 0.5rem;
  }

  .countdown-box {
    background: #ffffff;
    border: 1px solid rgba(16, 185, 129, 0.15);
    border-radius: 12px;
    min-width: 62px;
    padding: 0.5rem;
    text-align: center;
    box-shadow: 0 4px 12px rgba(2, 6, 23, 0.03);
  }

  .countdown-num {
    font-size: 1.5rem;
    font-weight: 900;
    color: #15803d;
    display: block;
    line-height: 1;
    font-variant-numeric: tabular-nums;
  }

  .countdown-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #166534;
    display: block;
    margin-top: 0.25rem;
    letter-spacing: 0.3px;
  }

  .itr-banner-right {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    min-width: 220px;
  }

  @media (min-width: 576px) {
    .itr-banner-right {
      flex-direction: row;
      justify-content: center;
      width: 100%;
    }
  }

  @media (min-width: 992px) {
    .itr-banner-right {
      flex-direction: column;
      align-items: flex-end;
      width: auto;
    }
  }

  .itr-discount-info {
    text-align: center;
  }

  @media (min-width: 992px) {
    .itr-discount-info {
      text-align: right;
    }
  }

  .itr-discount-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #14532d;
    display: block;
    line-height: 1.2;
  }

  .itr-coupon-code {
    font-size: 0.85rem;
    color: #166534;
    font-weight: 500;
    display: block;
    margin-top: 0.15rem;
  }

  .itr-coupon-code strong {
    color: #15803d;
    font-weight: 800;
  }

  .btn-itr-file {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border: 0;
    border-radius: 12px;
    padding: 0.85rem 1.75rem;
    color: #fff !important;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none !important;
    background: #15803d;
    box-shadow: 0 10px 20px rgba(21, 128, 61, 0.15);
    transition: all 0.2s ease;
  }

  .btn-itr-file:hover {
    transform: translateY(-2px);
    background: #166534;
    box-shadow: 0 12px 24px rgba(21, 128, 61, 0.22);
  }

  .ca-assistance-wrap {
    padding: 3.2rem 0;
    background: linear-gradient(180deg, #f7fbff 0%, #fff 100%);
    border-block: 1px solid rgba(23, 34, 52, .07);
  }

  .ca-assistance-head {
    max-width: 760px;
    margin: 0 auto 1.6rem;
    text-align: center;
  }

  .ca-assistance-kicker {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .7rem;
    border-radius: 999px;
    background: #eaf3ff;
    color: #375277;
    font-weight: 800;
    font-size: .9rem;
  }

  .ca-assistance-title {
    margin: .55rem 0 .45rem;
    color: var(--ink);
    font-family: var(--font-display);
    font-size: clamp(1.7rem, 3vw, 2.25rem);
    font-weight: 800;
  }

  .ca-assistance-intro {
    margin: 0;
    color: #4a5b70;
    line-height: 1.65;
  }

  .ca-assistance-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .9rem;
  }

  .ca-service-card {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: flex-end;
    width: 100%;
    min-width: 0;
    aspect-ratio: 1.5 / 1;
    overflow: hidden;
    padding: 1.1rem;
    border: 0;
    border-radius: 14px;
    background: #18324c;
    color: #fff;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 12px 30px rgba(18, 35, 54, .12);
    transition: transform .22s ease, box-shadow .22s ease;
  }

  .ca-service-card::before,
  .ca-service-card::after {
    position: absolute;
    z-index: -1;
    inset: 0;
    content: "";
  }

  .ca-service-card::before {
    background-image: var(--ca-image);
    background-position: center;
    background-size: cover;
    transform: scale(1.01);
    transition: transform .45s ease;
  }

  .ca-service-card::after {
    background: linear-gradient(180deg, rgba(10, 25, 43, .08) 8%, rgba(10, 25, 43, .82) 100%);
  }

  .ca-service-card:hover,
  .ca-service-card:focus-visible {
    transform: translateY(-4px);
    box-shadow: 0 18px 36px rgba(18, 35, 54, .2);
  }

  .ca-service-card:hover::before,
  .ca-service-card:focus-visible::before {
    transform: scale(1.07);
  }

  .ca-service-card:focus-visible {
    outline: 3px solid #68b7ff;
    outline-offset: 3px;
  }

  .ca-service-name {
    display: block;
    font-family: var(--font-display);
    font-size: 1.12rem;
    font-weight: 800;
    line-height: 1.25;
    text-shadow: 0 2px 10px rgba(0, 0, 0, .35);
  }

  .ca-assistance-success {
    margin: 0 auto 1rem;
    max-width: 760px;
    padding: .8rem 1rem;
    border: 1px solid #b7e4ca;
    border-radius: 10px;
    background: #effaf3;
    color: #14532d;
  }

  .ca-assistance-dialog {
    width: min(560px, calc(100% - 1.5rem));
    max-width: 560px;
    max-height: min(90vh, 760px);
    padding: 0;
    overflow: auto;
    border: 0;
    border-radius: 16px;
    color: #172234;
    box-shadow: 0 26px 80px rgba(13, 30, 48, .3);
  }

  .ca-assistance-dialog::backdrop {
    background: rgba(14, 29, 46, .64);
    backdrop-filter: blur(3px);
  }

  .ca-assistance-dialog-inner {
    padding: 1.35rem;
  }

  .ca-assistance-dialog-head {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    align-items: flex-start;
    margin-bottom: 1rem;
  }

  .ca-assistance-dialog-head h3 {
    margin: 0;
    font-family: var(--font-display);
    font-size: 1.3rem;
    font-weight: 800;
  }

  .ca-assistance-dialog-head p {
    margin: .3rem 0 0;
    color: #53677d;
  }

  .ca-assistance-close {
    display: inline-grid;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    place-items: center;
    border: 1px solid #dce5ef;
    border-radius: 10px;
    background: #fff;
    color: #24364b;
    cursor: pointer;
  }

  .ca-assistance-form {
    display: grid;
    gap: .85rem;
  }

  .ca-assistance-form label {
    display: block;
    margin-bottom: .3rem;
    color: #263b52;
    font-size: .9rem;
    font-weight: 700;
  }

  .ca-assistance-form input,
  .ca-assistance-form select,
  .ca-assistance-form textarea {
    width: 100%;
    min-height: 44px;
    padding: .65rem .75rem;
    border: 1px solid #cfdae6;
    border-radius: 9px;
    background: #fff;
    color: #172234;
    font: inherit;
  }

  .ca-assistance-form textarea {
    min-height: 110px;
    resize: vertical;
  }

  .ca-assistance-errors {
    margin: 0;
    padding: .7rem .85rem .7rem 2rem;
    border-radius: 9px;
    background: #fff1f1;
    color: #9f1239;
    font-size: .88rem;
  }

  .ca-assistance-submit {
    width: 100%;
    min-height: 46px;
    border: 0;
    border-radius: 9px;
    background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
    color: #fff;
    font-weight: 800;
    cursor: pointer;
  }

  @media (max-width: 900px) {
    .ca-assistance-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }

  @media (max-width: 520px) {
    .ca-assistance-wrap { padding: 2.3rem 0; }
    .ca-assistance-grid { grid-template-columns: 1fr; gap: .75rem; }
    .ca-service-card { aspect-ratio: 1.85 / 1; min-height: 150px; }
    .ca-assistance-dialog-inner { padding: 1.05rem; }
  }

</style>

<!-- ===== HERO ===== -->
<section class="hero-split">
  <div class="container">
    <div class="hs-grid">
      <!-- LEFT -->
      <div class="reveal d1">
        <div class="pre-badge"><i class="bi bi-stars"></i> Complete Mastery of GST, &amp; ITR – For Seamless Financial
          Operations</div>
        <h1 class="display-5 h-title mt-3">1 Comfort Way of Tax Filing in India.</h1>
        <p class="h-desc mt-2 mb-3">We take care of your GST and ITR compliance, giving you full visibility into tax
          reports and filings anytime, anywhere.</p>
        <a href="<?= site_url('contact') ?>" class="btn btn-cta">Get Started</a>

        <div class="features">
          <div class="feature">
            <div class="fx-icon fx-purple"><i class="bi bi-shield-check"></i></div><span>CA-Reviewed</span>
          </div>
          <div class="feature">
            <div class="fx-icon fx-blue"><i class="bi bi-rocket-takeoff"></i></div><span>Fast Turnaround</span>
          </div>
          <div class="feature">
            <div class="fx-icon fx-green"><i class="bi bi-graph-up-arrow"></i></div><span>100% Compliant</span>
          </div>
        </div>
      </div>

      <!-- RIGHT (Animated SVG, no text) -->
      <div class="reveal d2">
        <div class="illustration ill-tilt">
          <div class="ill-layer">
            <div class="ill-card" aria-hidden="true">
              <div class="ill-ring"></div>
              <svg viewBox="0 0 660 360" width="100%" style="height:auto;" role="img" aria-label="">
                <rect x="14" y="14" width="632" height="332" rx="18" fill="#ffffff" stroke="rgba(15,23,42,.12)"
                  stroke-width="2" />
                <rect x="14" y="14" width="632" height="44" rx="18" fill="url(#gradTop)" />
                <circle cx="42" cy="36" r="6" fill="#ef4444" />
                <circle cx="62" cy="36" r="6" fill="#f59e0b" />
                <circle cx="82" cy="36" r="6" fill="#10b981" />
                <g transform="translate(44,84)">
                  <rect x="0" y="0" width="280" height="168" rx="12" fill="#f7fbff" stroke="rgba(15,23,42,.06)" />
                  <g stroke="rgba(15,23,42,.06)">
                    <line x1="14" y1="42" x2="266" y2="42" />
                    <line x1="14" y1="84" x2="266" y2="84" />
                    <line x1="14" y1="126" x2="266" y2="126" />
                  </g>
                  <g transform="translate(22,20)">
                    <rect x="0" y="30" width="26" height="96" fill="url(#barBlue)"
                      style="transform-origin:13px 126px;transform:scaleY(0.1);animation:growBar .9s .1s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                    <rect x="42" y="14" width="26" height="112" fill="url(#barViolet)"
                      style="transform-origin:55px 126px;transform:scaleY(0.1);animation:growBar .9s .25s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                    <rect x="84" y="58" width="26" height="68" fill="url(#barGreen)"
                      style="transform-origin:97px 126px;transform:scaleY(0.1);animation:growBar .9s .4s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                    <rect x="126" y="22" width="26" height="104" fill="url(#barBlue)"
                      style="transform-origin:139px 126px;transform:scaleY(0.1);animation:growBar .9s .55s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                    <rect x="168" y="46" width="26" height="80" fill="url(#barViolet)"
                      style="transform-origin:181px 126px;transform:scaleY(0.1);animation:growBar .9s .7s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                    <rect x="210" y="34" width="26" height="92" fill="url(#barGreen)"
                      style="transform-origin:223px 126px;transform:scaleY(0.1);animation:growBar .9s .85s cubic-bezier(.2,.8,.2,1) forwards"
                      rx="6" />
                  </g>
                </g>
                <g transform="translate(352,84)">
                  <rect x="0" y="0" width="264" height="168" rx="12" fill="#f7fbff" stroke="rgba(15,23,42,.06)" />
                  <g transform="translate(88,84)">
                    <circle r="60" cx="0" cy="0" fill="#fff" stroke="rgba(15,23,42,.06)" />
                    <circle r="54" cx="0" cy="0" fill="none" stroke="url(#barViolet)" stroke-width="16"
                      stroke-dasharray="380" stroke-dashoffset="380"
                      style="animation:spinPie 1.2s .3s ease-out forwards" />
                    <circle r="38" cx="0" cy="0" fill="none" stroke="url(#barGreen)" stroke-width="12"
                      stroke-dasharray="180 160" />
                  </g>
                </g>
                <g transform="translate(64,270)" style="animation:slideIn .6s .2s ease-out both;">
                  <rect x="0" y="0" width="160" height="56" rx="12" fill="#fff" stroke="rgba(15,23,42,.08)" />
                  <rect x="16" y="14" width="32" height="28" rx="8" fill="url(#barBlue)" />
                </g>
                <g transform="translate(244,270)" style="animation:slideIn .6s .35s ease-out both;">
                  <rect x="0" y="0" width="160" height="56" rx="12" fill="#fff" stroke="rgba(15,23,42,.08)" />
                  <rect x="16" y="14" width="32" height="28" rx="8" fill="url(#barViolet)" />
                </g>
                <g transform="translate(424,270)" style="animation:slideIn .6s .5s ease-out both;">
                  <rect x="0" y="0" width="160" height="56" rx="12" fill="#fff" stroke="rgba(15,23,42,.08)" />
                  <rect x="16" y="14" width="32" height="28" rx="8" fill="url(#barGreen)" />
                </g>
                <g transform="translate(574,44)">
                  <circle cx="0" cy="0" r="18" fill="url(#barGreen)"
                    style="transform-origin:center;animation:pulse 2.4s ease-in-out infinite" />
                </g>
                <defs>
                  <linearGradient id="gradTop" x1="0" x2="1">
                    <stop offset="0%" stop-color="#eef2ff" />
                    <stop offset="100%" stop-color="#f7fbff" />
                  </linearGradient>
                  <linearGradient id="barBlue" x1="0" x2="1">
                    <stop offset="0%" stop-color="#2193b0" />
                    <stop offset="100%" stop-color="#6dd5ed" />
                  </linearGradient>
                  <linearGradient id="barViolet" x1="0" x2="1">
                    <stop offset="0%" stop-color="#8e2de2" />
                    <stop offset="100%" stop-color="#4a00e0" />
                  </linearGradient>
                  <linearGradient id="barGreen" x1="0" x2="1">
                    <stop offset="0%" stop-color="#56ab2f" />
                    <stop offset="100%" stop-color="#a8e063" />
                  </linearGradient>
                </defs>
              </svg>
            </div>
          </div>
        </div>
      </div>
      <!-- /RIGHT -->
    </div>
  </div>
</section>

<!-- ===== ITR LIVE COUNTDOWN BANNER ===== -->
<section class="itr-timer-banner-section">
  <div class="container">
    <div class="itr-banner-card">
      <div class="itr-banner-left">
        <div class="itr-banner-badge-row">
          <h2 class="itr-banner-title">ITR Filing for FY 2025–26 is Now</h2>
          <span class="itr-live-badge">LIVE</span>
        </div>
        <p class="itr-banner-subtitle font-sans">File early for faster refunds and a stress-free tax season</p>
        
        <!-- Live Countdown Timer -->
        <div class="itr-countdown-wrap" id="itr-countdown-timer">
          <div class="countdown-box">
            <span class="countdown-num" id="countdown-days">00</span>
            <span class="countdown-label">Days</span>
          </div>
          <div class="countdown-box">
            <span class="countdown-num" id="countdown-hours">00</span>
            <span class="countdown-label">Hours</span>
          </div>
          <div class="countdown-box">
            <span class="countdown-num" id="countdown-minutes">00</span>
            <span class="countdown-label">Min</span>
          </div>
          <div class="countdown-box">
            <span class="countdown-num" id="countdown-seconds">00</span>
            <span class="countdown-label">Sec</span>
          </div>
        </div>
      </div>
      
      <div class="itr-banner-right">
        <div class="itr-discount-info">
          <span class="itr-discount-title">GET 40% OFF</span>
          <!-- <span class="itr-coupon-code">Use Code: <strong>ITR40</strong></span> -->
        </div>
        <a href="<?= site_url('itr-wizard') ?>" class="btn-itr-file">File ITR Today</a>
      </div>
    </div>
  </div>
</section>

<!-- ===== GST REGISTRATION PROMO SECTION ===== -->
<section class="gst-promo-section py-5" style="background: radial-gradient(1100px 520px at 100% -8%, rgba(37, 117, 252, 0.12), transparent 60%), linear-gradient(180deg, #f7fbff 0%, #ffffff 100%); border-bottom: 1px solid rgba(0,0,0,0.05);">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-12 col-lg-6 mb-4 mb-lg-0">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-3 font-sans" style="font-size: 0.9rem;">
          <i class="bi bi-clock-history me-1"></i> 24-HOUR PROCESSING
        </span>
        <h2 class="fw-extrabold text-slate font-display mb-3" style="font-size: 2.5rem; line-height: 1.2; letter-spacing: -0.5px;">
          Get Your GST Registration <br class="d-none d-md-block"><span class="text-primary">in Just 24 Hours*</span>
        </h2>
        <p class="text-muted fs-5 mb-4" style="line-height: 1.6;">
          Start your business legally with quick and hassle-free GST Registration through 1TaxCares.
        </p>
        
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">Expert Assistance</span>
            </div>
          </div>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">Error Free Doc</span>
            </div>
          </div>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">Fast Processing</span>
            </div>
          </div>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">Transparent Pricing</span>
            </div>
          </div>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">PAN India Service</span>
            </div>
          </div>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2">
              <span class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></span>
              <span class="fw-semibold text-slate" style="font-size: 0.95rem;">Dedicated Expert</span>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-3">
          <a href="<?= site_url('tax/gst-registrationv') ?>" class="btn btn-primary btn-lg px-4 py-3 fw-bold shadow-sm" style="border-radius: 12px; font-size: 1.05rem;">
            GET GST NOW <i class="bi bi-arrow-right-short ms-1"></i>
          </a>
          <a href="<?= site_url('tax/gst-registrationv') ?>" class="btn btn-outline-secondary btn-lg px-4 py-3 fw-bold" style="border-radius: 12px; font-size: 1.05rem;">
            Know More
          </a>
        </div>
      </div>
      
      <div class="col-12 col-lg-6 d-flex justify-content-center align-items-center position-relative">
        <div class="gst-promo-card p-4 p-md-5 rounded-4 shadow-lg border border-light-subtle bg-white text-center position-relative overflow-hidden" style="max-width: 480px; z-index: 2;">
          <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 10% 20%, rgba(59, 130, 246, 0.05) 0%, transparent 90%); pointer-events: none;"></div>
          <div class="gst-icon-box bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; font-size: 2.5rem;">
            <i class="bi bi-file-earmark-person-fill"></i>
          </div>
          <h3 class="fw-bold text-slate mb-3">100% Online GST Setup</h3>
          <p class="text-muted mb-4 small">No physical office visits required. Submit your details online and get your GSTIN directly in your email.</p>
          <div class="d-flex justify-content-center gap-3 border-top pt-4">
            <div class="text-center">
              <div class="fw-extrabold text-primary h4 mb-0">24h</div>
              <div class="text-muted small">Quick Turnaround</div>
            </div>
            <div class="vr"></div>
            <div class="text-center">
              <div class="fw-extrabold text-primary h4 mb-0">100%</div>
              <div class="text-muted small">Assisted filing</div>
            </div>
            <div class="vr"></div>
            <div class="text-center">
              <div class="fw-extrabold text-primary h4 mb-0">Free</div>
              <div class="text-muted small">CA Consultation</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== QUICK ACTIONS ===== -->
<section class="qa-wrap">
  <div class="container">
    <div class="qa-head">
      <span class="qa-pre"><i class="bi bi-lightning-charge-fill"></i> Quick Actions</span>
      <h2 class="qa-title">Finish key tasks in minutes</h2>
      <p class="qa-sub mb-0">Premium, CA-reviewed flows. Pick your path and go.</p>
    </div>
    <div class="row g-3 g-md-4">
      <div class="col-12 col-md-6 col-lg-4 stagger s1">
        <div class="qcard h-100">
          <div class="qcard-inner">
            <div class="qicon qi-blue"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="qbody">
              <div class="qtitle">File Your GST Return</div>
              <div class="qdesc">One step away from compliant GST filing.</div>
                <a href="<?= site_url('tax/gst-filing') ?>" class="qbtn">File GST Now <i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-4 stagger s2">
        <div class="qcard h-100">
          <div class="qcard-inner">
            <div class="qicon qi-violet"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div class="qbody">
              <div class="qtitle">File Your IT Return</div>
              <div class="qdesc">Five minutes away to finish your ITR.</div>
                <a href="<?= site_url('tax/itr-parties') ?>" class="qbtn">File ITR Now <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-4 stagger s3">
        <div class="qcard h-100">
          <div class="qcard-inner">
            <div class="qicon qi-green"><i class="bi bi-person-badge-fill"></i></div>
            <div class="qbody">
              <div class="qtitle">Get eCA</div>
              <div class="qdesc">Expert CA assistance for GST &amp; ITR filing.</div>
              <a href="<?= site_url('contact') ?>" class="qbtn">Get Professional CA <i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="hiw-clean">
  <div class="container">
    <!-- ITR -->
    <div class="hiw-block">
      <div class="hiw-head">
        <span class="hiw-pre"><i class="bi bi-diagram-3"></i> ITR Flow</span>
        <h3 class="hiw-title">5 simple steps to e-file your Income Tax Return</h3>
        <p class="hiw-sub">Streamlined ITR journey with pre-filled data.</p>
      </div>
      <div class="hiw-card">
        <div class="hiw-inner">
          <div class="steps itrs">
            <div class="step fade fd1">
              <div class="s-ico g-green"><i class="bi bi-box-arrow-in-right"></i></div>
              <h6>Easy Sign in/Sign up</h6>
              <p>Create or access your account securely.</p>
            </div>
            <div class="step fade fd2">
              <div class="s-ico g-cyan"><i class="bi bi-hand-index-thumb"></i></div>
              <h6>Quick pick</h6>
              <p>Select your ITR type.</p>
            </div>
            <div class="step fade fd3">
              <div class="s-ico g-purple"><i class="bi bi-clipboard-data"></i></div>
              <h6>Pre-filled data</h6>
              <p>Auto-fetch salary, interest &amp; more.</p>
            </div>
            <div class="step fade fd4">
              <div class="s-ico g-amber"><i class="bi bi-columns-gap"></i></div>
              <h6>Compare Computations</h6>
              <p>Old vs New regime.</p>
            </div>
            <div class="step fade fd5">
              <div class="s-ico g-blue"><i class="bi bi-send-check-fill"></i></div>
              <h6>File Your IT Return</h6>
              <p>Submit &amp; get acknowledgement.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- GSTR-1 -->
    <div class="hiw-block">
      <div class="hiw-head">
        <span class="hiw-pre"><i class="bi bi-diagram-3"></i> GST Flow</span>
        <h3 class="hiw-title">4 simple steps to e-file your GST Return — GSTR-1</h3>
        <p class="hiw-sub">Prepare outward supplies with confidence.</p>
      </div>
      <div class="hiw-card">
        <div class="hiw-inner">
          <div class="steps gst4">
            <div class="step fade fd1">
              <div class="s-ico g-cyan"><i class="bi bi-person-lines-fill"></i></div>
              <h6>Basic details</h6>
              <p>Confirm GSTIN &amp; period.</p>
            </div>
            <div class="step fade fd2">
              <div class="s-ico g-green"><i class="bi bi-upload"></i></div>
              <h6>Sales data entry/import data</h6>
              <p>Enter/import B2B/B2C invoices.</p>
            </div>
            <div class="step fade fd3">
              <div class="s-ico g-purple"><i class="bi bi-shield-lock"></i></div>
              <h6>Data Validation</h6>
              <p>HSN &amp; rate checks.</p>
            </div>
            <div class="step fade fd4">
              <div class="s-ico g-blue"><i class="bi bi-check2-circle"></i></div>
              <h6>File your GST Return</h6>
              <p>Submit with OTP/EVC.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- GSTR-3B -->
    <div class="hiw-block" style="margin-bottom:0;">
      <div class="hiw-head">
        <span class="hiw-pre"><i class="bi bi-diagram-3"></i> GST Flow</span>
        <h3 class="hiw-title">4 simple steps to e-file your GST Return — GSTR-3B</h3>
        <p class="hiw-sub">Monthly self-declared summary return.</p>
      </div>
      <div class="hiw-card">
        <div class="hiw-inner">
          <div class="steps gst4">
            <div class="step fade fd1">
              <div class="s-ico g-cyan"><i class="bi bi-person-lines-fill"></i></div>
              <h6>Basic details</h6>
              <p>Verify GSTIN &amp; month.</p>
            </div>
            <div class="step fade fd2">
              <div class="s-ico g-green"><i class="bi bi-cloud-arrow-up"></i></div>
              <h6>Data entry/import data</h6>
              <p>Sales, purchases, ITC.</p>
            </div>
            <div class="step fade fd3">
              <div class="s-ico g-purple"><i class="bi bi-search-check"></i></div>
              <h6>Data Validation</h6>
              <p>Mismatches &amp; liability.</p>
            </div>
            <div class="step fade fd4">
              <div class="s-ico g-blue"><i class="bi bi-check2-circle"></i></div>
              <h6>File your GST Return</h6>
              <p>Pay dues &amp; submit.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES WE OFFER — SLIDER ===== -->
<section class="svc-wrap">
  <div class="container">
    <div class="svc-head">
      <span class="svc-pre"><i class="bi bi-grid-fill"></i> Services</span>
      <h2 class="svc-title">Services We Offer</h2>
      <p class="svc-sub">All the essentials for businesses &amp; individuals, under one roof.</p>
    </div>

    <div class="svc-slider" id="svcSlider" aria-roledescription="carousel">
      <div class="svc-viewport">
        <div class="svc-track" id="svcTrack">
          <div class="svc-slide active">
            <div class="svc-grid">
              <div class="svc-card">
                <div class="svc-ico gs1"><i class="bi bi-people-fill"></i></div>
                <p class="svc-title-sm">Partnership Deed</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs2"><i class="bi bi-basket2-fill"></i></div>
                <p class="svc-title-sm">Food License</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs3"><i class="bi bi-file-earmark-text-fill"></i></div>
                <p class="svc-title-sm">Legal Drafting</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs4"><i class="bi bi-journal-check"></i></div>
                <p class="svc-title-sm">Affidavit</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs5"><i class="bi bi-feather"></i></div>
                <p class="svc-title-sm">Will</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs6"><i class="bi bi-calculator-fill"></i></div>
                <p class="svc-title-sm">Online Accounting</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs1"><i class="bi bi-receipt-cutoff"></i></div>
                <p class="svc-title-sm">GST Return Filing</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs2"><i class="bi bi-file-earmark-plus-fill"></i></div>
                <p class="svc-title-sm">GST Registration</p>
              </div>
            </div>
          </div>

          <div class="svc-slide">
            <div class="svc-grid">
              <div class="svc-card">
                <div class="svc-ico gs3"><i class="bi bi-cash-coin"></i></div>
                <p class="svc-title-sm">Income Tax Return Filing</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs4"><i class="bi bi-badge-tm-fill"></i></div>
                <p class="svc-title-sm">Trademark Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs5"><i class="bi bi-truck"></i></div>
                <p class="svc-title-sm">Import Export License</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs6"><i class="bi bi-x-octagon-fill"></i></div>
                <p class="svc-title-sm">Dissolution of Deeds</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs1"><i class="bi bi-shop-window"></i></div>
                <p class="svc-title-sm">Trade License</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs2"><i class="bi bi-house-door-fill"></i></div>
                <p class="svc-title-sm">Rent Agreement</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs3"><i class="bi bi-key-fill"></i></div>
                <p class="svc-title-sm">Power of Attorney</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs4"><i class="bi bi-ui-checks-grid"></i></div>
                <p class="svc-title-sm">Application form</p>
              </div>
            </div>
          </div>

          <div class="svc-slide">
            <div class="svc-grid">
              <div class="svc-card">
                <div class="svc-ico gs5"><i class="bi bi-award-fill"></i></div>
                <p class="svc-title-sm">MSME Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs6"><i class="bi bi-person-badge-fill"></i></div>
                <p class="svc-title-sm">Professional Tax Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs1"><i class="bi bi-globe2"></i></div>
                <p class="svc-title-sm">ICEGATE Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs2"><i class="bi bi-people"></i></div>
                <p class="svc-title-sm">Society Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs3"><i class="bi bi-clipboard-check-fill"></i></div>
                <p class="svc-title-sm">PF Registration</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs4"><i class="bi bi-card-checklist"></i></div>
                <p class="svc-title-sm">NOC</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs5"><i class="bi bi-briefcase-fill"></i></div>
                <p class="svc-title-sm">Partnership Firm</p>
              </div>
              <div class="svc-card">
                <div class="svc-ico gs6"><i class="bi bi-building-check"></i></div>
                <p class="svc-title-sm">Trade License Renewal</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="svc-controls">
        <button class="svc-btn" id="svcPrev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
        <div class="svc-dots" id="svcDots" aria-hidden="true"></div>
        <button class="svc-btn" id="svcNext" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
      </div>
    </div>
  </div>
</section>

<!-- ===== CA ASSISTANCE ===== -->
<?php
$caAssistanceServices = [
  ['key' => 'income-tax', 'label' => 'Income Tax', 'image' => 'photo-1554224154-22dec7ec8818'],
  ['key' => 'capital-gains-tax', 'label' => 'Capital Gains Tax', 'image' => 'photo-1611974789855-9c2a0a7236a3'],
  ['key' => 'gst', 'label' => 'GST', 'image' => 'photo-1554224155-6726b3ff858f'],
  ['key' => 'service-tax', 'label' => 'Service Tax', 'image' => 'photo-1521737711867-e3b97375f902'],
  ['key' => 'vat', 'label' => 'VAT', 'image' => 'photo-1441986300917-64674bd600d8'],
  ['key' => 'corporate-tax', 'label' => 'Corporate Tax', 'image' => 'photo-1486406146926-c627a92ad1ab'],
  ['key' => 'property-tax', 'label' => 'Property Tax', 'image' => 'photo-1560518883-ce09059eeffa'],
  ['key' => 'audit', 'label' => 'Audit', 'image' => 'photo-1454165804606-c3d57bc86b40'],
  ['key' => 'professional-tax', 'label' => 'Professional Tax', 'image' => 'photo-1497366754035-f200968a6e72'],
];
$caAssistanceOld = is_array($caAssistanceOld ?? null) ? $caAssistanceOld : [];
$caAssistanceErrors = is_array($caAssistanceErrors ?? null) ? $caAssistanceErrors : [];
$caAssistanceOldService = (string) ($caAssistanceOld['service_key'] ?? '');
?>
<section class="ca-assistance-wrap" id="ca-assistance" aria-labelledby="caAssistanceTitle">
  <div class="container">
    <header class="ca-assistance-head">
      <span class="ca-assistance-kicker"><i class="bi bi-person-workspace" aria-hidden="true"></i> CA Assistance</span>
      <h2 class="ca-assistance-title" id="caAssistanceTitle">Find CAs by Practice Area</h2>
      <p class="ca-assistance-intro">Connect with an experienced tax professional for clear, practical guidance tailored to your needs. Choose a practice area to request a consultation.</p>
    </header>

    <?php if (! empty($caAssistanceSuccess)): ?>
      <div class="ca-assistance-success" role="status" aria-live="polite"><?= esc($caAssistanceSuccess) ?></div>
    <?php endif; ?>

    <div class="ca-assistance-grid" aria-label="CA practice areas">
      <?php foreach ($caAssistanceServices as $service): ?>
        <button
          class="ca-service-card"
          type="button"
          style="--ca-image:url('<?= esc('https://images.unsplash.com/' . $service['image'] . '?auto=format&fit=crop&w=960&q=82', 'attr') ?>')"
          data-service-key="<?= esc($service['key'], 'attr') ?>"
          data-service-label="<?= esc($service['label'], 'attr') ?>"
          aria-haspopup="dialog"
          aria-controls="caAssistanceDialog"
          aria-label="Request CA assistance for <?= esc($service['label'], 'attr') ?>"
        >
          <span class="ca-service-name"><?= esc($service['label']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<dialog class="ca-assistance-dialog" id="caAssistanceDialog" aria-labelledby="caAssistanceDialogTitle">
  <div class="ca-assistance-dialog-inner">
    <div class="ca-assistance-dialog-head">
      <div>
        <h3 id="caAssistanceDialogTitle">Request CA assistance</h3>
        <p>Practice area: <strong id="caAssistanceSelectedService">Select a service</strong></p>
      </div>
      <button class="ca-assistance-close" id="caAssistanceClose" type="button" aria-label="Close request form"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    </div>

    <?php if ($caAssistanceErrors !== []): ?>
      <ul class="ca-assistance-errors" role="alert">
        <?php foreach ($caAssistanceErrors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form class="ca-assistance-form" method="post" action="<?= site_url('ca-assistance/submit') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="service_key" id="caAssistanceServiceKey" value="<?= esc($caAssistanceOldService, 'attr') ?>">

      <div>
        <label for="caCustomerName">Customer name</label>
        <input id="caCustomerName" name="customer_name" type="text" autocomplete="name" minlength="2" maxlength="150" required value="<?= esc((string) ($caAssistanceOld['customer_name'] ?? ''), 'attr') ?>">
      </div>
      <div>
        <label for="caCustomerMobile">Mobile number</label>
        <input id="caCustomerMobile" name="mobile" type="tel" autocomplete="tel" inputmode="tel" maxlength="20" placeholder="+91 98765 43210" required value="<?= esc((string) ($caAssistanceOld['mobile'] ?? ''), 'attr') ?>">
      </div>
      <div>
        <label for="caServiceDescription">Brief description of the service required</label>
        <textarea id="caServiceDescription" name="description" minlength="10" maxlength="1500" required><?= esc((string) ($caAssistanceOld['description'] ?? '')) ?></textarea>
      </div>
      <div>
        <label for="caPreferredTime">Preferred meeting time</label>
        <select id="caPreferredTime" name="preferred_time" required>
          <option value="">Choose a time</option>
          <?php foreach (\App\Models\CaAssistanceRequestModel::PREFERRED_TIMES as $timeKey => $timeLabel): ?>
            <option value="<?= esc($timeKey, 'attr') ?>" <?= (string) ($caAssistanceOld['preferred_time'] ?? '') === $timeKey ? 'selected' : '' ?>><?= esc($timeLabel) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="caCustomerAvailability">Availability</label>
        <input id="caCustomerAvailability" name="availability" type="text" maxlength="255" placeholder="Days and time window that work for you" required value="<?= esc((string) ($caAssistanceOld['availability'] ?? ''), 'attr') ?>">
      </div>
      <button class="ca-assistance-submit" type="submit"><i class="bi bi-send me-1" aria-hidden="true"></i> Submit request</button>
    </form>
  </div>
</dialog>

<script>
  (() => {
    const dialog = document.getElementById('caAssistanceDialog');
    const serviceKey = document.getElementById('caAssistanceServiceKey');
    const serviceLabel = document.getElementById('caAssistanceSelectedService');
    if (!dialog || !serviceKey || !serviceLabel) return;

    document.querySelectorAll('.ca-service-card').forEach((card) => {
      card.addEventListener('click', () => {
        serviceKey.value = card.dataset.serviceKey || '';
        serviceLabel.textContent = card.dataset.serviceLabel || 'Selected service';
        dialog.showModal();
        document.getElementById('caCustomerName')?.focus();
      });
    });

    document.getElementById('caAssistanceClose')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close();
    });

    const reopen = <?= json_encode($caAssistanceReopen && $caAssistanceOldService !== '') ?>;
    if (reopen) {
      const card = document.querySelector('.ca-service-card[data-service-key="' + CSS.escape(<?= json_encode($caAssistanceOldService) ?>) + '"]');
      if (card) {
        serviceKey.value = card.dataset.serviceKey || '';
        serviceLabel.textContent = card.dataset.serviceLabel || 'Selected service';
        dialog.showModal();
      }
    }
  })();
</script>

<!-- ===== WHY CHOOSE 1taxCAres ===== -->
<section class="why-wrap">
  <div class="container">
    <div class="why-head">
      <span class="why-pre"><i class="bi bi-patch-check-fill"></i> Why Choose 1taxCAres</span>
      <h2 class="why-title">Why Choose 1taxCAres</h2>
      <p class="why-sub">Reliable, secure and proactive—built around your success.</p>
    </div>

    <div class="why-grid">
      <div class="wcard w-fade wd1">
        <div class="wcard-inner">
          <div class="w-ico w-blue"><i class="bi bi-clock-history"></i></div>
          <div>
            <div class="w-title">Timely Services</div>
            <p class="w-desc">We plan ahead and hit every statutory deadline—no last-minute rush.</p>
          </div>
        </div>
      </div>
      <div class="wcard w-fade wd2">
        <div class="wcard-inner">
          <div class="w-ico w-violet"><i class="bi bi-shield-lock-fill"></i></div>
          <div>
            <div class="w-title">Data Security &amp; Trust Worthiness</div>
            <p class="w-desc">Bank-grade encryption and strict access controls to keep your data safe.</p>
          </div>
        </div>
      </div>
      <div class="wcard w-fade wd3">
        <div class="wcard-inner">
          <div class="w-ico w-green"><i class="bi bi-lightning-charge-fill"></i></div>
          <div>
            <div class="w-title">Quick &amp; Dynamic Response Team</div>
            <p class="w-desc">Real humans, fast resolutions—across phone, chat, and email.</p>
          </div>
        </div>
      </div>
      <div class="wcard w-fade wd4">
        <div class="wcard-inner">
          <div class="w-ico w-amber"><i class="bi bi-mortarboard-fill"></i></div>
          <div>
            <div class="w-title">Professional Experts &amp; Trusted Advisors</div>
            <p class="w-desc">Seasoned CAs and tax pros guiding every step of the way.</p>
          </div>
        </div>
      </div>
      <div class="wcard w-fade wd5">
        <div class="wcard-inner">
          <div class="w-ico w-rose"><i class="bi bi-headset"></i></div>
          <div>
            <div class="w-title">Round Clock Support</div>
            <p class="w-desc">We’re available across time zones so you can move without delay.</p>
          </div>
        </div>
      </div>
      <div class="wcard w-fade wd6">
        <div class="wcard-inner">
          <div class="w-ico w-cyan"><i class="bi bi-sliders"></i></div>
          <div>
            <div class="w-title">Best Operational Control</div>
            <p class="w-desc">Standardized SOPs, QA checks, and audit trails for full visibility.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?= view('pricing/_experience', ['pricingContext' => 'home', 'pricingRootId' => 'home-pricing']) ?>

<!-- ===== FAQ (replaces Testimonials) ===== -->
<section class="faq-wrap">
  <div class="container">
    <div class="faq-head">
      <span class="faq-pre"><i class="bi bi-question-circle-fill"></i> FAQ</span>
      <h2 class="faq-title">Frequently Asked Questions</h2>
      <p class="faq-sub">Clear answers to common questions on ITR, GST, pricing and support.</p>
    </div>

    <div class="faq-grid" id="faq">
      <!-- 1 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq1" id="faq1-btn">
            <span class="ico"><i class="bi bi-lightning"></i></span>
            How fast can you file my ITR?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq1" role="region" aria-labelledby="faq1-btn">
            <div class="content">
              For straightforward salary cases (ITR-1/2) we typically prepare and submit the same day after you share
              required details and e-verify. More complex returns (business/professional income or capital gains) are
              reviewed by a CA before filing.
            </div>
          </div>
        </div>
      </div>
      <!-- 2 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq2" id="faq2-btn">
            <span class="ico"><i class="bi bi-shield-lock"></i></span>
            Is my data secure?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq2" role="region" aria-labelledby="faq2-btn">
            <div class="content">
              Yes. We use encrypted transfer & storage, strict access controls, and internal SOPs with audit trails.
              Only authorized personnel can access your data for processing and compliance.
            </div>
          </div>
        </div>
      </div>
      <!-- 3 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq3" id="faq3-btn">
            <span class="ico"><i class="bi bi-cash-coin"></i></span>
            What’s included in the ITR Premium plan?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq3" role="region" aria-labelledby="faq3-btn">
            <div class="content">
              Everything in Basic, plus a CA review, consultation on tax-saving options, guidance on notices/queries,
              and priority responses during the filing window.
            </div>
          </div>
        </div>
      </div>
      <!-- 4 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq4" id="faq4-btn">
            <span class="ico"><i class="bi bi-receipt"></i></span>
            Do you handle GSTR-1 and GSTR-3B both?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq4" role="region" aria-labelledby="faq4-btn">
            <div class="content">
              Absolutely. We prepare and file GSTR-1 (outward supplies) and GSTR-3B (monthly summary), with validations
              for HSN, rates, ITC, and liability. We also help reconcile with 2A/2B where applicable.
            </div>
          </div>
        </div>
      </div>
      <!-- 5 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq5" id="faq5-btn">
            <span class="ico"><i class="bi bi-credit-card"></i></span>
            Are there any hidden charges?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq5" role="region" aria-labelledby="faq5-btn">
            <div class="content">
              No. Pricing shown is per return. If your case needs extra schedules (e.g., multiple capital gain
              computations or complex books cleanup), we’ll quote upfront—no surprises.
            </div>
          </div>
        </div>
      </div>
      <!-- 6 -->
      <div class="faq-item">
        <div class="faq-inner">
          <button class="faq-q" aria-expanded="false" aria-controls="faq6" id="faq6-btn">
            <span class="ico"><i class="bi bi-headset"></i></span>
            How can I get support?
            <i class="bi bi-chevron-down caret" aria-hidden="true"></i>
          </button>
          <div class="faq-a" id="faq6" role="region" aria-labelledby="faq6-btn">
            <div class="content">
              Reach us via phone, WhatsApp, or email (see below). We provide quick responses during business hours and
              proactive updates for filings and acknowledgements.
            </div>
          </div>
        </div>
      </div>
    </div><!-- /faq-grid -->
  </div>
</section>

<!-- ===== CONTACT & ENQUIRY ===== -->
<section class="contact-wrap">
  <div class="container">
    <div class="contact-head">
      <span class="contact-pre"><i class="bi bi-envelope-paper-fill"></i> Contact &amp; Enquiry</span>
      <h2 class="contact-title">We’d love to help you file with confidence</h2>
      <p class="contact-sub">Reach out via phone/WhatsApp or drop an enquiry—our CA team responds quickly.</p>
    </div>

    <div class="cgrid">
      <!-- Info cards -->
      <div class="cinfo">
        <div class="cinfo-card">
          <div class="ci-ico ci-blue"><i class="bi bi-telephone-forward-fill"></i></div>
          <div>
            <h6>Call Us</h6>
            <p><a href="tel:+919104131818" style="color: inherit; text-decoration: none;">+91 91041 31818</a></p>
            <p class="mb-0">Mon–Sat, 9:00 AM – 8:00 PM</p>
          </div>
        </div>
        <div class="cinfo-card">
          <div class="ci-ico ci-green"><i class="bi bi-whatsapp"></i></div>
          <div>
            <h6>WhatsApp</h6>
            <p><a href="https://wa.me/919104131818" target="_blank" style="color: inherit; text-decoration: none;">+91 91041 31818</a></p>
            <p class="mb-0">Instant updates &amp; quick replies</p>
          </div>
        </div>
        <div class="cinfo-card">
          <div class="ci-ico ci-violet"><i class="bi bi-envelope-open-heart-fill"></i></div>
          <div>
            <h6>Email</h6>
            <p><a href="mailto:icaretaxadvisory@gmail.com" style="color: inherit; text-decoration: none;">icaretaxadvisory@gmail.com</a></p>
            <p class="mb-0">We usually reply within a few hours</p>
          </div>
        </div>
      </div>

      <!-- Enquiry form -->
      <div>
        <div class="cform-shell">
          <div class="cform">
            <form method="post" action="<?= site_url('contact/send-enquiry') ?>">
              <input type="hidden" name="source_page" value="home">
              <input type="hidden" name="source_form" value="home-enquiry">
              <input type="hidden" name="source_route" value="<?= current_url() ?>">
              <div class="cgroup">
                <label for="name">Full Name</label>
                <div class="c-input"><i class="bi bi-person"></i>
                  <input type="text" id="name" name="name" placeholder="Your name" required>
                </div>
              </div>
              <div class="cgroup">
                <label for="email">Email</label>
                <div class="c-input"><i class="bi bi-envelope"></i>
                  <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
              </div>
              <div class="cgroup">
                <label for="phone">Phone</label>
                <div class="c-input"><i class="bi bi-telephone"></i>
                  <input type="tel" id="phone" name="phone" placeholder="+91…" pattern="[0-9+\-\s]{8,15}" required>
                </div>
              </div>
              <div class="cgroup">
                <label for="service">Service Interested In</label>
                <div class="c-input"><i class="bi bi-ui-checks-grid"></i>
                  <select id="service" name="service">
                    <option value="ITR Filing">ITR Filing</option>
                    <option value="GST Return Filing">GST Return Filing</option>
                    <option value="GST Registration">GST Registration</option>
                    <option value="Accounting">Online Accounting</option>
                    <option value="Other">Other / Not sure</option>
                  </select>
                </div>
              </div>
              <div class="cgroup">
                <label for="message">Your Message</label>
                <div class="c-input"><i class="bi bi-chat-dots"></i>
                  <textarea id="message" name="message" placeholder="Tell us a bit about your requirement…"></textarea>
                </div>
              </div>
              <button type="submit" class="cbtn">Send Enquiry <i class="bi bi-send"></i></button>
              <div class="csmall">By submitting, you agree to be contacted by our team for assistance.</div>
            </form>
          </div>
        </div>
      </div>
    </div><!-- /cgrid -->
  </div>
</section>

<script>
  // ===== Services Slider (forward/back + autoplay) =====
  (function () {
    const track = document.getElementById('svcTrack');
    const slides = Array.from(track.children);
    const prev = document.getElementById('svcPrev');
    const next = document.getElementById('svcNext');
    const dotsWrap = document.getElementById('svcDots');
    let index = 0, autoplay = null, total = slides.length;

    slides.forEach((_, i) => {
      const d = document.createElement('div');
      d.className = 'svc-dot' + (i === 0 ? ' active' : '');
      d.dataset.index = i;
      dotsWrap.appendChild(d);
    });
    const dots = Array.from(dotsWrap.children);

    function update() {
      track.style.transform = `translateX(${-index * 100}%)`;
      slides.forEach((s, i) => s.classList.toggle('active', i === index));
      dots.forEach((d, i) => d.classList.toggle('active', i === index));
    }
    function go(n) { index = (n + total) % total; update(); }
    const nextSlide = () => go(index + 1);
    const prevSlide = () => go(index - 1);

    next.addEventListener('click', nextSlide);
    prev.addEventListener('click', prevSlide);
    dots.forEach(d => d.addEventListener('click', e => go(+e.currentTarget.dataset.index)));

    function start() { autoplay = setInterval(nextSlide, 4500); }
    function stop() { if (autoplay) clearInterval(autoplay); }
    start();

    const slider = document.getElementById('svcSlider');
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    // swipe
    let sx = 0, dx = 0, down = false;
    slider.addEventListener('touchstart', e => { down = true; sx = e.touches[0].clientX; stop(); }, { passive: true });
    slider.addEventListener('touchmove', e => { if (!down) return; dx = e.touches[0].clientX - sx; }, { passive: true });
    slider.addEventListener('touchend', () => { if (!down) return; if (dx < -40) nextSlide(); else if (dx > 40) prevSlide(); down = false; dx = 0; start(); });

    update();
  })();

  // ===== FAQ accordion (accessible) =====
  (function () {
    const container = document.getElementById('faq');
    if (!container) return;
    const qs = container.querySelectorAll('.faq-q');

    function collapseAll(exceptBtn) {
      qs.forEach(btn => {
        if (btn !== exceptBtn) {
          btn.setAttribute('aria-expanded', 'false');
          const panel = document.getElementById(btn.getAttribute('aria-controls'));
          if (panel) panel.style.maxHeight = 0;
        }
      });
    }

    qs.forEach(btn => {
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        collapseAll(expanded ? null : btn);
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        if (panel) {
          if (expanded) {
            panel.style.maxHeight = 0;
          } else {
            panel.style.maxHeight = panel.scrollHeight + 'px';
          }
        }
      });
      // Initialize closed
      if (panel) panel.style.maxHeight = 0;
    });
  })();

  // ===== Live Countdown Timer (August 31, 2026) =====
  (function () {
    const targetDate = new Date("August 31, 2026 23:59:59").getTime();

    function updateTimer() {
      const now = new Date().getTime();
      const difference = targetDate - now;

      if (difference <= 0) {
        document.getElementById("countdown-days").textContent = "00";
        document.getElementById("countdown-hours").textContent = "00";
        document.getElementById("countdown-minutes").textContent = "00";
        document.getElementById("countdown-seconds").textContent = "00";
        clearInterval(timerInterval);
        return;
      }

      const days = Math.floor(difference / (1000 * 60 * 60 * 24));
      const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((difference % (1000 * 60)) / 1000);

      document.getElementById("countdown-days").textContent = String(days).padStart(2, "0");
      document.getElementById("countdown-hours").textContent = String(hours).padStart(2, "0");
      document.getElementById("countdown-minutes").textContent = String(minutes).padStart(2, "0");
      document.getElementById("countdown-seconds").textContent = String(seconds).padStart(2, "0");
    }

    const timerInterval = setInterval(updateTimer, 1000);
    updateTimer(); // Initial call
  })();
</script>