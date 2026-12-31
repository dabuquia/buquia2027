<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy New Year 2027!</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="/buquia2027/favicon.ico" sizes="any">
    <link rel="shortcut icon" href="/buquia2027/favicon.ico" type="image/x-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            overflow-x: hidden;
            font-family: 'Montserrat', sans-serif;
            background-color: #030a21;
            color: #ffffff;
        }

        /* Full-screen background */
        .background-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/buquia2027/new.jpeg') no-repeat center center;
            background-size: cover;
            z-index: -2;
        }

        /* Dark radial gradient scrim for content contrast while keeping artwork visible */
        .scrim {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(3, 10, 33, 0.35) 0%, rgba(3, 10, 33, 0.72) 100%);
            z-index: -1;
        }

        /* Layout Container */
        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 2rem;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        header {
            margin-top: 1.5rem;
            animation: fadeInDown 1.2s ease-out;
        }

        .welcome-badge {
            display: inline-block;
            background: rgba(255, 215, 0, 0.15);
            border: 1px solid #ffd700;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 2px;
            color: #ffd700;
            text-transform: uppercase;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
            margin-bottom: 1rem;
        }

        /* Display Card */
        .celebration-box {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 20px;
            padding: 2rem 2.5rem;
            max-width: 900px;
            width: 90%;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6),
                        0 0 30px rgba(0, 132, 255, 0.3),
                        inset 0 0 15px rgba(255, 215, 0, 0.1);
            animation: fadeInUp 1.2s ease-out;
            margin: auto 0;
        }

        .greeting-banner {
            width: 100%;
            max-height: 800px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255, 215, 0, 0.55);
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.25);
        }

        .greeting-banner img {
            width: 100%;
            height: 100%;
            max-height: 800px;
            object-fit: cover;
            display: block;
        }

        /* Music control */
        .music-control {
            position: relative;
            z-index: 30;
            background: rgba(3, 10, 33, 0.7);
            border: 1px solid rgba(255, 215, 0, 0.5);
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            color: #ffd700;
        }

        .music-control-wrap {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 30;
        }

        .music-control:hover {
            background: #ffd700;
            color: #030a21;
        }

        /* Footer */
        footer {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            margin-bottom: 1rem;
            animation: fadeInUp 1.5s ease-out;
        }

        footer span {
            color: #ffd700;
            font-weight: 600;
        }

        /* Fullscreen canvas for fireworks in front of celebration-box */
        #fireworks-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 20;
            pointer-events: none;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .celebration-box {
                padding: 1.5rem 1.2rem;
            }
            .greeting-banner,
            .greeting-banner img {
                max-height: 220px;
            }
        }
    </style>
</head>
<body>

    <!-- Background Image & Overlay -->
    <div class="background-overlay"></div>
    <div class="scrim"></div>

    <!-- Fireworks Canvas (in front of celebration-box) -->
    <canvas id="fireworks-canvas"></canvas>

    <!-- Music Toggle -->
    <div class="music-control-wrap">
        <button class="music-control" onclick="toggleMusic()" title="Toggle Ambient Music" aria-label="Toggle music">
            ♪
        </button>
    </div>
    <audio id="bg-music" loop src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"></audio>

    <div class="container">
        <header>
            <div class="welcome-badge">Welcome to 2027 • Happy New Year</div>
        </header>

        <main class="celebration-box">
            <div class="greeting-banner">
                <img src="/buquia2027/new.jpeg" alt="Happy New Year 2027">
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> • Happy New Year <span>2027</span> • Celebrating New Horizons</p>
        </footer>
    </div>

    <script>
        // Music toggle logic
        let musicPlaying = false;
        const music = document.getElementById("bg-music");
        function toggleMusic() {
            if (musicPlaying) {
                music.pause();
                document.querySelector('.music-control').innerText = "♪";
            } else {
                music.play().catch(() => console.log("Audio play deferred until user interaction"));
                document.querySelector('.music-control').innerText = "❚❚";
            }
            musicPlaying = !musicPlaying;
        }

        // Advanced Fireworks System
        const canvas = document.getElementById('fireworks-canvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        let particles = [];
        let rockets = [];
        const colors = [
            '#ffd700', '#00bfff', '#ff1493', '#adff2f',
            '#ff4500', '#ffffff', '#00ffff', '#ffa500',
            '#da70d6', '#ff69b4', '#32cd32', '#ffff00'
        ];

        class Particle {
            constructor(x, y, color, speed, angle, gravity = 0.04, decay = 0.015, shimmer = false) {
                this.x = x;
                this.y = y;
                this.color = color;
                this.radius = Math.random() * 2.2 + 0.8;
                this.vx = Math.cos(angle) * speed;
                this.vy = Math.sin(angle) * speed;
                this.alpha = 1;
                this.decay = decay + Math.random() * 0.01;
                this.gravity = gravity;
                this.shimmer = shimmer;
                this.shimmerPhase = Math.random() * 10;
            }

            draw() {
                ctx.save();
                let currentAlpha = this.alpha;
                if (this.shimmer) {
                    currentAlpha *= (Math.sin(Date.now() * 0.03 + this.shimmerPhase) + 1) / 2;
                }
                ctx.globalAlpha = currentAlpha;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.shadowBlur = this.shimmer ? 12 : 6;
                ctx.shadowColor = this.color;
                ctx.fill();
                ctx.restore();
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;
                this.vy += this.gravity;
                this.vx *= 0.985;
                this.vy *= 0.985;
                this.alpha -= this.decay;
            }
        }

        class Rocket {
            constructor(startX, startY, targetX, targetY, color) {
                this.x = startX;
                this.y = startY;
                this.targetX = targetX;
                this.targetY = targetY;
                this.color = color;
                this.speed = Math.random() * 2.5 + 4;
                const angle = Math.atan2(targetY - startY, targetX - startX);
                this.vx = Math.cos(angle) * this.speed;
                this.vy = Math.sin(angle) * this.speed;
                this.history = [];
                this.type = Math.random() > 0.4 ? 'ring' : (Math.random() > 0.5 ? 'crackling' : 'willow');
            }

            draw() {
                ctx.save();
                ctx.strokeStyle = this.color;
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(this.x, this.y);
                if (this.history.length > 0) {
                    const last = this.history[0];
                    ctx.lineTo(last.x, last.y);
                }
                ctx.stroke();
                ctx.restore();

                ctx.beginPath();
                ctx.arc(this.x, this.y, 2.5, 0, Math.PI * 2);
                ctx.fillStyle = '#ffffff';
                ctx.shadowBlur = 10;
                ctx.shadowColor = this.color;
                ctx.fill();
            }

            update() {
                this.history.push({ x: this.x, y: this.y });
                if (this.history.length > 10) this.history.shift();

                this.x += this.vx;
                this.y += this.vy;

                if (Math.random() > 0.3) {
                    particles.push(new Particle(
                        this.x, this.y,
                        '#ffea88',
                        Math.random() * 1.2,
                        Math.PI + Math.random() * 0.4 - 0.2,
                        0.02, 0.04
                    ));
                }

                const dist = Math.hypot(this.targetX - this.x, this.targetY - this.y);
                if (dist < 10 || this.vy >= 0.5) {
                    createAdvancedExplosion(this.targetX, this.targetY, this.color, this.type);
                    return false;
                }
                return true;
            }
        }

        function createAdvancedExplosion(x, y, color, type) {
            if (type === 'ring') {
                const rings = 2;
                const baseCount = 60;
                for (let r = 0; r < rings; r++) {
                    const ringSpeed = 4.5 + r * 1.8;
                    const ringColor = r === 0 ? color : '#ffffff';
                    for (let i = 0; i < baseCount; i++) {
                        const angle = (i / baseCount) * Math.PI * 2;
                        particles.push(new Particle(x, y, ringColor, ringSpeed, angle, 0.05, 0.012, true));
                    }
                }
            } else if (type === 'willow') {
                const count = 90;
                for (let i = 0; i < count; i++) {
                    const angle = Math.random() * Math.PI * 2;
                    const speed = Math.random() * 4.5 + 1.5;
                    particles.push(new Particle(x, y, color, speed, angle, 0.12, 0.009, false));
                }
            } else {
                const count = 80;
                for (let i = 0; i < count; i++) {
                    const angle = Math.random() * Math.PI * 2;
                    const speed = Math.random() * 5.5 + 1.5;
                    const isSparkle = Math.random() > 0.4;
                    particles.push(new Particle(x, y, isSparkle ? color : '#ffd700', speed, angle, 0.06, 0.014, isSparkle));
                }
                setTimeout(() => {
                    for (let j = 0; j < 25; j++) {
                        const angle = Math.random() * Math.PI * 2;
                        const dist = Math.random() * 45 + 20;
                        const cx = x + Math.cos(angle) * dist;
                        const cy = y + Math.sin(angle) * dist;
                        particles.push(new Particle(cx, cy, '#ffffff', Math.random() * 1.5, angle, 0.02, 0.035, true));
                    }
                }, 400);
            }
        }

        function launchRocket() {
            const startX = Math.random() * (canvas.width * 0.8) + (canvas.width * 0.1);
            const startY = canvas.height;
            const targetX = startX + (Math.random() * 160 - 80);
            const targetY = Math.random() * (canvas.height * 0.45) + (canvas.height * 0.1);
            const color = colors[Math.floor(Math.random() * colors.length)];
            rockets.push(new Rocket(startX, startY, targetX, targetY, color));
        }

        function scheduleFireworks() {
            const launches = Math.floor(Math.random() * 2) + 1;
            for (let i = 0; i < launches; i++) {
                setTimeout(launchRocket, Math.random() * 400);
            }
            const nextDelay = Math.random() * 1200 + 800;
            setTimeout(scheduleFireworks, nextDelay);
        }

        scheduleFireworks();

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            rockets = rockets.filter(r => r.update());
            rockets.forEach(r => r.draw());

            particles = particles.filter(p => p.alpha > 0);
            particles.forEach(p => {
                p.update();
                p.draw();
            });

            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>
</html>