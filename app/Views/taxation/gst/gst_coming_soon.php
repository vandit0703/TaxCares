<style>
    :root {
        --ink: #0f172a;
        --muted: #475569;
        --bg-soft: #f7fbff;
        --brd: rgba(15, 23, 42, .10);
        --card: #fff;
        --shadow-2: 0 16px 34px rgba(2, 6, 23, .10);
        --c1: #5b7cfa;
        --c2: #2aa0ff;
        --p1: #8e2de2;
        --p2: #4a00e0;
        --g1: #56ab2f;
        --g2: #a8e063;
    }

    .coming-soon-hero {
        position: relative;
        isolation: isolate;
        padding: 5rem 0;
        min-height: calc(100vh - 400px);
        display: flex;
        align-items: center;
        background:
            radial-gradient(900px 420px at 100% -8%, rgba(106, 17, 203, .08), transparent 60%),
            radial-gradient(800px 420px at -8% 110%, rgba(37, 117, 252, .08), transparent 60%),
            linear-gradient(180deg, #fff 0%, var(--bg-soft) 100%);
    }

    .cs-card {
        background: var(--card);
        border: 1px solid var(--brd);
        border-radius: 24px;
        box-shadow: var(--shadow-2);
        padding: 2.5rem;
        max-width: 680px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cs-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, var(--c1), var(--p1), var(--g1));
    }

    .cs-logo {
        max-width: 180px;
        height: auto;
        margin: 0 auto 1.5rem;
        display: block;
    }

    .cs-badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .44rem .88rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #eef4ff, #f7fbff);
        color: #355071;
        font-weight: 800;
        font-size: .88rem;
        margin-bottom: 1.25rem;
        border: 1px solid rgba(13, 110, 253, .10);
    }

    .cs-title {
        color: var(--ink);
        font-family: var(--font-display, inherit);
        font-weight: 800;
        font-size: clamp(1.8rem, 2.5vw + 1rem, 2.5rem);
        line-height: 1.15;
        margin-bottom: 1rem;
    }

    .cs-desc {
        color: var(--muted);
        font-size: 1.1rem;
        font-weight: 500;
        line-height: 1.5;
        margin-bottom: 2rem;
        max-width: 52ch;
        margin-left: auto;
        margin-right: auto;
    }

    .cs-loader-container {
        margin: 1.5rem auto 2.5rem;
        max-width: 280px;
    }

    .cs-progress-bar {
        height: 8px;
        width: 100%;
        background: #e2e8f0;
        border-radius: 999px;
        position: relative;
        overflow: hidden;
    }

    .cs-progress-fill {
        height: 100%;
        width: 75%;
        background: linear-gradient(90deg, var(--c1), var(--c2));
        border-radius: 999px;
        position: relative;
        animation: progressGlow 2.5s infinite ease-in-out;
    }

    @keyframes progressGlow {
        0%, 100% { opacity: 0.85; }
        50% { opacity: 1; filter: brightness(1.1); }
    }

    .cs-progress-label {
        font-size: .85rem;
        font-weight: 700;
        color: #64748b;
        margin-top: .5rem;
        display: block;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .cs-divider {
        height: 1px;
        background: var(--brd);
        margin: 2rem 0;
    }

    .cs-footer-title {
        font-weight: 800;
        font-size: .95rem;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: #64748b;
        margin-bottom: 1.25rem;
    }

    .cs-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    @media (min-width: 576px) {
        .cs-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .cs-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: 1.25rem .75rem;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid var(--brd);
        color: var(--ink);
        text-decoration: none !important;
        font-weight: 700;
        font-size: .92rem;
        transition: all .2s ease;
    }

    .cs-btn:hover {
        transform: translateY(-3px);
        background: #fff;
        box-shadow: 0 10px 20px rgba(15, 23, 42, .05);
        border-color: rgba(15, 23, 42, .18);
    }

    .cs-btn i {
        font-size: 1.5rem;
    }

    .cs-btn-wa {
        color: #10b981;
    }
    .cs-btn-wa:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }
    
    .cs-btn-mail {
        color: #6366f1;
    }
    .cs-btn-mail:hover {
        border-color: #6366f1;
        background: #eef2ff;
    }

    .cs-btn-phone {
        color: #0ea5e9;
    }
    .cs-btn-phone:hover {
        border-color: #0ea5e9;
        background: #f0f9ff;
    }

    #fireworks-canvas {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 99999;
        pointer-events: none;
        transition: opacity 1s ease-out;
    }
</style>

<section class="coming-soon-hero">
    <div class="container">
        <div class="cs-card">
            <!-- Brand Logo -->
            <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1TaxCAres" class="cs-logo">

            <!-- Eyebrow status -->
            <span class="cs-badge"><i class="bi bi-clock-history"></i> Feature Under Development</span>

            <!-- Main Title & Desc -->
            <h1 class="cs-title">GST Return Filing is Coming Soon</h1>
            <p class="cs-desc">We are actively building our automated, CA-reviewed GST Return filing module to make your business compliance seamless and stress-free.</p>

            <!-- Loading indicator -->
            <div class="cs-loader-container">
                <div class="cs-progress-bar">
                    <div class="cs-progress-fill"></div>
                </div>
                <span class="cs-progress-label">Filing Engine Development (75%)</span>
            </div>

            <div class="cs-divider"></div>

            <!-- Contact options -->
            <h6 class="cs-footer-title">Need manual assistance right away?</h6>
            <div class="cs-grid">
                <a href="https://wa.me/919104131818" target="_blank" class="cs-btn cs-btn-wa">
                    <i class="bi bi-whatsapp"></i>
                    <span>WhatsApp Us</span>
                </a>
                <a href="mailto:icaretaxadvisory@gmail.com" class="cs-btn cs-btn-mail">
                    <i class="bi bi-envelope-paper"></i>
                    <span>Email Support</span>
                </a>
                <a href="tel:+919104131818" class="cs-btn cs-btn-phone">
                    <i class="bi bi-telephone-outbound"></i>
                    <span>Call Helpline</span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
  // ===== Fireworks / Firecracker Celebration Effect =====
  (function () {
    const canvas = document.createElement("canvas");
    canvas.id = "fireworks-canvas";
    document.body.appendChild(canvas);

    const ctx = canvas.getContext("2d");
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    window.addEventListener("resize", () => {
      width = canvas.width = window.innerWidth;
      height = canvas.height = window.innerHeight;
    });

    const particles = [];
    const rockets = [];
    const gravity = 0.16; // Standard gravity constant for launch physics

    // Premium curated color palette
    const premiumColors = [
      '#ff4d6d', // Electric Pink/Red
      '#ffbe0b', // Radiant Gold
      '#00f5d4', // Bright Teal
      '#00b4d8', // Electric Cyan
      '#9b5de5', // Deep Purple
      '#ff9f1c', // Neon Orange
      '#70e000', // Emerald Green
      '#e0aaff'  // Lavender
    ];

    class Rocket {
      constructor(targetX, targetY) {
        // Launch from bottom, aim for target coordinates
        this.x = targetX !== undefined ? targetX : Math.random() * (width * 0.7) + (width * 0.15);
        this.y = height;
        
        this.targetX = targetX !== undefined ? targetX : this.x + (Math.random() - 0.5) * 150;
        this.targetY = targetY !== undefined ? targetY : Math.random() * (height * 0.45) + (height * 0.1);
        
        // Calculate physics launch velocity to peak exactly at targetY
        const dy = this.targetY - this.y;
        this.vy = -Math.sqrt(2 * gravity * Math.abs(dy));
        
        // Time to reach peak (when vy = 0): t = -vy / g
        const timeToPeak = -this.vy / gravity;
        this.vx = (this.targetX - this.x) / timeToPeak;
        
        this.color = premiumColors[Math.floor(Math.random() * premiumColors.length)];
      }

      update() {
        this.vy += gravity;
        this.x += this.vx;
        this.y += this.vy;

        // Emit spark trails as rocket ascends
        if (Math.random() < 0.45) {
          const angle = Math.atan2(this.vy, this.vx) + Math.PI + (Math.random() - 0.5) * 0.4;
          const speed = Math.random() * 2 + 0.5;
          particles.push(new Particle(this.x, this.y, this.color, angle, speed, 'trail'));
        }

        // Explode at peak (when velocity points down or target is reached)
        if (this.vy >= 0 || this.y <= this.targetY) {
          explode(this.x, this.y, this.color);
          return false;
        }
        return true;
      }

      draw() {
        ctx.save();
        ctx.beginPath();
        ctx.arc(this.x, this.y, 2.5, 0, Math.PI * 2);
        ctx.fillStyle = '#ffffff'; // white core
        ctx.shadowBlur = 10;
        ctx.shadowColor = this.color;
        ctx.fill();
        ctx.restore();
      }
    }

    class Particle {
      constructor(x, y, color, angle, speed, type = 'normal') {
        this.x = x;
        this.y = y;
        this.color = color;
        this.type = type;
        
        this.vx = Math.cos(angle) * speed;
        this.vy = Math.sin(angle) * speed;
        this.alpha = 1;
        
        // Physics customization per type
        if (type === 'brocade') {
          this.decay = Math.random() * 0.007 + 0.006; // longer lifetime
          this.gravity = 0.07;
          this.friction = 0.96;
        } else if (type === 'sparkle') {
          this.decay = Math.random() * 0.015 + 0.012;
          this.gravity = 0.04;
          this.friction = 0.95;
        } else if (type === 'trail') {
          this.decay = Math.random() * 0.06 + 0.05; // extremely short-lived
          this.gravity = 0.02;
          this.friction = 0.97;
        } else { // normal
          this.decay = Math.random() * 0.016 + 0.012;
          this.gravity = 0.05;
          this.friction = 0.96;
        }
      }

      update() {
        this.x += this.vx;
        this.y += this.vy;
        this.vy += this.gravity;
        this.vx *= this.friction;
        this.vy *= this.friction;
        this.alpha -= this.decay;
        return this.alpha > 0;
      }

      draw() {
        ctx.save();
        
        let drawAlpha = this.alpha;
        if (this.type === 'sparkle') {
          // shimmer/flicker effect
          if (Math.random() < 0.2) {
            drawAlpha = 0.15;
          }
        }
        
        ctx.globalAlpha = drawAlpha;
        ctx.beginPath();
        
        let radius = 2;
        if (this.type === 'brocade') {
          radius = Math.random() * 2 + 1;
        } else if (this.type === 'trail') {
          radius = Math.random() * 1.2 + 0.4;
        } else {
          radius = Math.random() * 2.2 + 0.8;
        }
        
        ctx.arc(this.x, this.y, radius, 0, Math.PI * 2);
        
        if (this.type === 'brocade') {
          ctx.fillStyle = '#ffdf80'; // soft gold
          ctx.shadowBlur = 5;
          ctx.shadowColor = '#ffbe0b';
        } else if (this.type === 'trail') {
          ctx.fillStyle = this.color;
          ctx.shadowBlur = 2;
          ctx.shadowColor = this.color;
        } else {
          ctx.fillStyle = this.color;
          ctx.shadowBlur = 4;
          ctx.shadowColor = this.color;
        }
        
        ctx.fill();
        ctx.restore();
      }
    }

    function explode(x, y, color) {
      const types = ['chrysanthemum', 'brocade', 'strobe', 'ring'];
      const type = types[Math.floor(Math.random() * types.length)];
      
      let count = width < 768 ? 40 : 80;
      
      if (type === 'ring') {
        // Precise expanding ring
        for (let i = 0; i < count; i++) {
          const angle = (i / count) * Math.PI * 2;
          const speed = Math.random() * 1.5 + 4.5;
          particles.push(new Particle(x, y, color, angle, speed, 'normal'));
        }
      } else if (type === 'brocade') {
        // Willow cascading golden brocade
        for (let i = 0; i < count; i++) {
          const angle = Math.random() * Math.PI * 2;
          const speed = Math.random() * 4.5 + 1;
          particles.push(new Particle(x, y, color, angle, speed, 'brocade'));
        }
      } else if (type === 'strobe') {
        // Strobing shimmer sparks
        for (let i = 0; i < count; i++) {
          const angle = Math.random() * Math.PI * 2;
          const speed = Math.random() * 6.5 + 1.5;
          particles.push(new Particle(x, y, color, angle, speed, 'sparkle'));
        }
      } else {
        // Chrysanthemum (standard varied speed)
        for (let i = 0; i < count; i++) {
          const angle = Math.random() * Math.PI * 2;
          const speed = Math.random() * 5.5 + 0.8;
          particles.push(new Particle(x, y, color, angle, speed, 'normal'));
        }
      }
    }

    // Canvas update loop
    function loop() {
      // Create smooth fading trails by decaying pixels rather than clearing them
      ctx.globalCompositeOperation = 'destination-out';
      ctx.fillStyle = 'rgba(0, 0, 0, 0.18)';
      ctx.fillRect(0, 0, width, height);
      ctx.globalCompositeOperation = 'source-over';

      // Update and draw rockets
      for (let i = rockets.length - 1; i >= 0; i--) {
        if (!rockets[i].update()) {
          rockets.splice(i, 1);
        } else {
          rockets[i].draw();
        }
      }

      // Update and draw particles
      for (let i = particles.length - 1; i >= 0; i--) {
        if (!particles[i].update()) {
          particles.splice(i, 1);
        } else {
          particles[i].draw();
        }
      }

      // Performance cap (ensure no lag on low-end screens)
      if (particles.length > 600) {
        particles.splice(0, particles.length - 600);
      }

      requestAnimationFrame(loop);
    }

    // Launch scheduling logic
    let ambientTimer = null;
    let initialBurstTimer = null;
    let initialCount = 0;

    function launchRocket() {
      if (rockets.length < 4) {
        rockets.push(new Rocket());
      }
    }

    // Phase 1: High frequency initial celebratory bursts on page load
    function runInitialBurst() {
      if (initialCount < 8) {
        launchRocket();
        initialCount++;
        // Schedule next initial burst rocket between 400ms and 900ms
        initialBurstTimer = setTimeout(runInitialBurst, Math.random() * 500 + 400);
      } else {
        // Transition to Phase 2: Gentle ambient mode
        runAmbientMode();
      }
    }

    // Phase 2: Gentle ambient background animation (low frequency)
    function runAmbientMode() {
      launchRocket();
      // Launch 1 rocket every 4 to 7 seconds randomly
      ambientTimer = setTimeout(runAmbientMode, Math.random() * 3000 + 4000);
    }

    // Interactivity: Listen to document clicks to launch custom rockets targeting the click position
    window.addEventListener("click", (e) => {
      // Don't spawn firework if user clicked something that looks like an input, dialog or select
      const tagName = e.target.tagName ? e.target.tagName.toLowerCase() : '';
      if (tagName === 'input' || tagName === 'textarea' || tagName === 'select' || tagName === 'option') {
        return;
      }
      
      // Launch a rocket targeting the click coordinates
      rockets.push(new Rocket(e.clientX, e.clientY));
    });

    // Start everything
    runInitialBurst();
    loop();
  })();
</script>
