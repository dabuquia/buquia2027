<?php
declare(strict_types=1);

$tz = new DateTimeZone('Asia/Manila'); // UTC+08:00, no DST
$now = new DateTimeImmutable('now', $tz);

$nextYear = (int) $now->format('Y') + 1;
$target = new DateTimeImmutable(sprintf('%d-01-01 00:00:00', $nextYear), $tz);

$targetMs = $target->getTimestamp() * 1000;
$serverNowMs = $now->getTimestamp() * 1000;
$initialRemainingMs = max(0, $targetMs - $serverNowMs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buquia Family New Year Countdown (<?= htmlspecialchars((string) $nextYear, ENT_QUOTES) ?>)</title>
  <link rel="icon" href="/buquia2027/favicon.ico" sizes="any">
  <link rel="shortcut icon" href="/buquia2027/favicon.ico" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold-1: #fff3b0;
      --gold-2: #f5b942;
      --gold-3: #b87414;
      --glass-bg: rgba(8, 13, 28, 0.56);
      --glass-border: rgba(255, 223, 138, 0.35);
      --tile-bg: rgba(12, 19, 39, 0.72);
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      display: grid;
      place-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 1.5rem;
      overflow: hidden;
      background: #060913;
      color: #f8fafc;
      position: relative;
    }

    .bg-scene {
      position: fixed;
      inset: -4%;
      background:
        radial-gradient(circle at 50% 45%, rgba(245, 185, 66, 0.14), rgba(6, 9, 19, 0.78) 72%),
        url('/buquia2027/bck.jpeg') center / cover no-repeat;
      animation: kenBurns 26s ease-in-out infinite alternate;
      z-index: 0;
      filter: saturate(1.12) contrast(1.05);
    }

    @keyframes kenBurns {
      0% { transform: scale(1) translate3d(0, 0, 0); }
      100% { transform: scale(1.08) translate3d(-1.2%, -1%, 0); }
    }

    #fireworks,
    #confetti {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }

    .card {
      position: relative;
      z-index: 2;
      width: min(760px, 100%);
      text-align: center;
      padding: clamp(1.75rem, 4vw, 3rem) clamp(1.25rem, 4vw, 3rem);
      border-radius: 24px;
      background: var(--glass-bg);
      backdrop-filter: blur(14px) saturate(135%);
      -webkit-backdrop-filter: blur(14px) saturate(135%);
      border: 1px solid var(--glass-border);
      box-shadow:
        0 28px 70px rgba(0, 0, 0, 0.6),
        inset 0 1px 0 rgba(255, 243, 176, 0.35);
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      font-size: 3.7rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold-1);
      background: rgba(245, 185, 66, 0.14);
      border: 1px solid rgba(255, 223, 138, 0.3);
      margin-bottom: 0.9rem;
    }

    h1 {
      font-family: 'Cinzel', Georgia, serif;
      font-size: clamp(1.85rem, 4.5vw, 3.1rem);
      font-weight: 800;
      margin: 0;
      letter-spacing: 0.04em;
      background: linear-gradient(180deg, #ffffff 0%, var(--gold-1) 42%, var(--gold-2) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      filter: drop-shadow(0 4px 18px rgba(245, 185, 66, 0.32));
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: clamp(0.65rem, 2vw, 1.25rem);
      margin-top: 1.75rem;
    }

    .unit {
      position: relative;
      padding: clamp(1rem, 2.5vw, 1.45rem) 0.75rem;
      border-radius: 18px;
      background: var(--tile-bg);
      border: 1px solid rgba(255, 223, 138, 0.24);
      box-shadow:
        inset 0 1px 0 rgba(255, 255, 255, 0.12),
        0 12px 24px rgba(0, 0, 0, 0.35);
      overflow: hidden;
    }

    .unit::before {
      content: "";
      position: absolute;
      inset: 0 0 auto 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold-2), transparent);
      opacity: 0.8;
    }

    .num {
      font-family: 'Cinzel', Georgia, serif;
      font-size: clamp(2rem, 6vw, 3.5rem);
      font-weight: 800;
      line-height: 1.05;
      font-variant-numeric: tabular-nums;
      color: var(--gold-1);
      text-shadow: 0 0 22px rgba(245, 185, 66, 0.45);
    }

    .label {
      margin-top: 0.45rem;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      color: #cbd5e1;
    }

    .meta {
      margin-top: 1.25rem;
      font-size: 0.9rem;
      color: #e2e8f0;
    }

    .meta strong {
      color: var(--gold-1);
    }

    .status {
      margin-top: 0.75rem;
      font-size: 0.9rem;
      letter-spacing: 0.04em;
      color: #fcd34d;
    }

    .celebrate h1 {
      animation: pulseGold 1.1s ease-in-out infinite alternate;
    }

    @keyframes pulseGold {
      from { filter: drop-shadow(0 0 12px rgba(245, 185, 66, 0.45)); }
      to { filter: drop-shadow(0 0 30px rgba(255, 243, 176, 0.95)); }
    }

    @media (max-width: 540px) {
      body { overflow: auto; }
      .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (prefers-reduced-motion: reduce) {
      .bg-scene, .celebrate h1 { animation: none; }
    }
  </style>
</head>
<body>
  <div class="bg-scene" aria-hidden="true"></div>
  <canvas id="fireworks" aria-hidden="true"></canvas>
  <canvas id="confetti" aria-hidden="true"></canvas>

  <main class="card" id="card">
    <div class="eyebrow">Buquia Family <?= htmlspecialchars((string) $nextYear, ENT_QUOTES) ?></div>
    <h1>New Year  Countdown</h1>
    <p class="meta">Target: <strong><?= htmlspecialchars($target->format('F j, Y H:i:s T'), ENT_QUOTES) ?></strong></p>

    <div class="grid" id="countdown" aria-live="polite">
      <div class="unit"><div class="num" id="days">--</div><div class="label">Days</div></div>
      <div class="unit"><div class="num" id="hours">--</div><div class="label">Hours</div></div>
      <div class="unit"><div class="num" id="minutes">--</div><div class="label">Minutes</div></div>
      <div class="unit"><div class="num" id="seconds">--</div><div class="label">Seconds</div></div>
    </div>
    <div class="status" id="status" aria-live="polite"></div>
  </main>

  <script>
    const initialRemainingMs = <?= json_encode($initialRemainingMs, JSON_THROW_ON_ERROR) ?>;
    const targetYear = <?= json_encode($nextYear, JSON_THROW_ON_ERROR) ?>;
    const nextPageUrl = '/buquia2027/newyear.php';
    const redirectDelayMs = 2000;
    const startPerf = performance.now();

    const el = {
      card: document.getElementById('card'),
      days: document.getElementById('days'),
      hours: document.getElementById('hours'),
      minutes: document.getElementById('minutes'),
      seconds: document.getElementById('seconds'),
      status: document.getElementById('status'),
    };

    const pad2 = (n) => String(n).padStart(2, '0');
    let celebrated = false;
    let redirected = false;

    function startFireworksAndPoppersLoop() {
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

      const canvas = document.getElementById('fireworks');
      const ctx = canvas.getContext('2d');
      const palette = ['#fff3b0', '#f5b942', '#38bdf8', '#f472b6', '#a78bfa', '#34d399', '#ffffff'];

      const rockets = [];
      const sparks = [];
      const poppers = [];

      const resize = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
      };
      resize();
      window.addEventListener('resize', resize);

      function spawnRocket() {
        const w = canvas.width;
        const h = canvas.height;
        rockets.push({
          x: w * (0.12 + Math.random() * 0.76),
          y: h + 12,
          vx: (Math.random() - 0.5) * 2.2,
          vy: -(8.5 + Math.random() * 4.5),
          targetY: h * (0.14 + Math.random() * 0.34),
          color: palette[Math.floor(Math.random() * palette.length)],
        });
      }

      function explode(x, y, color) {
        const count = 42 + Math.floor(Math.random() * 28);
        for (let i = 0; i < count; i++) {
          const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.25;
          const speed = 1.8 + Math.random() * 5.2;
          sparks.push({
            x,
            y,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            alpha: 1,
            decay: 0.012 + Math.random() * 0.014,
            size: 1.6 + Math.random() * 2.2,
            color: Math.random() < 0.25 ? '#fff3b0' : color,
          });
        }
      }

      function spawnPopperBurst(fromLeft) {
        const w = canvas.width;
        const h = canvas.height;
        const originX = fromLeft ? 24 : w - 24;
        const originY = h - 24;
        const baseAngle = fromLeft ? -Math.PI * 0.28 : -Math.PI * 0.72;

        for (let i = 0; i < 36; i++) {
          const spread = (Math.random() - 0.5) * 0.65;
          const speed = 5.5 + Math.random() * 8.5;
          const angle = baseAngle + spread;
          poppers.push({
            x: originX,
            y: originY,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            w: 6 + Math.random() * 6,
            h: 4 + Math.random() * 5,
            rot: Math.random() * Math.PI * 2,
            vr: (Math.random() - 0.5) * 0.25,
            alpha: 1,
            color: palette[Math.floor(Math.random() * palette.length)],
          });
        }
      }

      spawnRocket();
      spawnPopperBurst(true);
      setTimeout(() => spawnPopperBurst(false), 650);

      setInterval(() => {
        spawnRocket();
        if (Math.random() < 0.45) spawnRocket();
      }, 1150);

      let popperSide = true;
      setInterval(() => {
        spawnPopperBurst(popperSide);
        popperSide = !popperSide;
      }, 3200);

      (function tick() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        for (let i = rockets.length - 1; i >= 0; i--) {
          const r = rockets[i];
          r.x += r.vx;
          r.y += r.vy;
          r.vy += 0.12;

          ctx.beginPath();
          ctx.arc(r.x, r.y, 2.8, 0, Math.PI * 2);
          ctx.fillStyle = r.color;
          ctx.fill();

          if (r.vy >= 0 || r.y <= r.targetY) {
            explode(r.x, r.y, r.color);
            rockets.splice(i, 1);
          }
        }

        for (let i = sparks.length - 1; i >= 0; i--) {
          const s = sparks[i];
          s.x += s.vx;
          s.y += s.vy;
          s.vx *= 0.985;
          s.vy = s.vy * 0.985 + 0.09;
          s.alpha -= s.decay;

          if (s.alpha <= 0) {
            sparks.splice(i, 1);
            continue;
          }

          ctx.save();
          ctx.globalAlpha = Math.max(0, s.alpha);
          ctx.fillStyle = s.color;
          ctx.beginPath();
          ctx.arc(s.x, s.y, s.size, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();
        }

        for (let i = poppers.length - 1; i >= 0; i--) {
          const p = poppers[i];
          p.x += p.vx;
          p.y += p.vy;
          p.vx *= 0.975;
          p.vy = p.vy * 0.975 + 0.22;
          p.rot += p.vr;
          p.alpha -= 0.008;

          if (p.alpha <= 0 || p.y > canvas.height + 30) {
            poppers.splice(i, 1);
            continue;
          }

          ctx.save();
          ctx.globalAlpha = Math.max(0, p.alpha);
          ctx.translate(p.x, p.y);
          ctx.rotate(p.rot);
          ctx.fillStyle = p.color;
          ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
          ctx.restore();
        }

        requestAnimationFrame(tick);
      })();
    }

    startFireworksAndPoppersLoop();

    function launchConfetti() {
      const canvas = document.getElementById('confetti');
      const ctx = canvas.getContext('2d');
      const resize = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
      };
      resize();
      window.addEventListener('resize', resize);

      const colors = ['#fff3b0', '#f5b942', '#38bdf8', '#f472b6', '#ffffff'];
      const pieces = Array.from({ length: 140 }, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * -canvas.height,
        w: 6 + Math.random() * 6,
        h: 10 + Math.random() * 10,
        vy: 2 + Math.random() * 4,
        vx: (Math.random() - 0.5) * 2.2,
        rot: Math.random() * Math.PI * 2,
        vr: (Math.random() - 0.5) * 0.14,
        color: colors[Math.floor(Math.random() * colors.length)],
      }));

      (function frame() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (const p of pieces) {
          p.x += p.vx;
          p.y += p.vy;
          p.rot += p.vr;
          if (p.y > canvas.height + 20) {
            p.y = -20;
            p.x = Math.random() * canvas.width;
          }
          ctx.save();
          ctx.translate(p.x, p.y);
          ctx.rotate(p.rot);
          ctx.fillStyle = p.color;
          ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
          ctx.restore();
        }
        requestAnimationFrame(frame);
      })();
    }

    function render() {
      const elapsed = performance.now() - startPerf;
      const remaining = Math.max(0, initialRemainingMs - elapsed);

      if (remaining <= 0) {
        el.days.textContent = '00';
        el.hours.textContent = '00';
        el.minutes.textContent = '00';
        el.seconds.textContent = '00';
        if (el.status) {
          el.status.textContent = `Happy New Year ${targetYear} in the Philippines! Opening celebration...`;
        }
        el.card.classList.add('celebrate');
        if (!celebrated) {
          celebrated = true;
          launchConfetti();
        }
        if (!redirected) {
          redirected = true;
          setTimeout(() => {
            window.location.replace(nextPageUrl);
          }, redirectDelayMs);
        }
        return false;
      }

      const totalSeconds = Math.floor(remaining / 1000);
      const days = Math.floor(totalSeconds / 86400);
      const hours = Math.floor((totalSeconds % 86400) / 3600);
      const minutes = Math.floor((totalSeconds % 3600) / 60);
      const seconds = totalSeconds % 60;

      el.days.textContent = String(days);
      el.hours.textContent = pad2(hours);
      el.minutes.textContent = pad2(minutes);
      el.seconds.textContent = pad2(seconds);
      return true;
    }

    render();
    const timer = setInterval(() => {
      if (!render()) clearInterval(timer);
    }, 250);
  </script>
</body>
</html>