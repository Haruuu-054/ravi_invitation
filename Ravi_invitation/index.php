<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravi's Birthday & Christening</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎈</text></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600;700&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 10px;
            display: none;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        .alert.show {
            display: block;
        }
    </style>
</head>

<body>
    <!-- Cover Image -->
    <div class="cover-image">
        <div class="cover-content">
            <h1 class="cover-title">🎈 You're Invited! 🎈</h1>
            <p class="cover-subtitle">A Special Celebration Awaits...</p>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="star" style="top: 10%; left: 15%;">⭐</div>
        <div class="star" style="top: 15%; right: 20%;">✨</div>
        <div class="star" style="top: 30%; left: 10%;">⭐</div>
        <div class="star" style="bottom: 30%; right: 15%;">✨</div>
        <div class="star" style="bottom: 25%; left: 12%;">⭐</div>

        <div class="cloud" style="top: 20%; animation-delay: 0s;"></div>
        <div class="cloud" style="top: 40%; animation-delay: 5s;"></div>
        <div class="cloud" style="top: 60%; animation-delay: 10s;"></div>

        <svg class="airplane" viewBox="0 0 240 160" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="bodyGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#A8D8EA;stop-opacity:1" />
                    <stop offset="50%" style="stop-color:#FFFFFF;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#6B9CB5;stop-opacity:1" />
                </linearGradient>
            </defs>
            <ellipse cx="120" cy="150" rx="70" ry="8" fill="#000000" opacity="0.1" />
            <ellipse cx="120" cy="80" rx="80" ry="35" fill="url(#bodyGradient)" stroke="#5A7A8C" stroke-width="2" />
            <ellipse cx="95" cy="65" rx="25" ry="12" fill="#FFFFFF" opacity="0.4" />
            <rect x="95" y="110" width="50" height="22" rx="5" fill="#FFD88F" stroke="#5A7A8C" stroke-width="1.5" />
            <circle cx="105" cy="121" r="5" fill="#E8F4F8" stroke="#5A7A8C" stroke-width="1" />
            <circle cx="120" cy="121" r="5" fill="#E8F4F8" stroke="#5A7A8C" stroke-width="1" />
            <circle cx="135" cy="121" r="5" fill="#E8F4F8" stroke="#5A7A8C" stroke-width="1" />
            <path d="M 40 80 L 25 60 L 30 80 L 25 100 Z" fill="#A8D8EA" stroke="#5A7A8C" stroke-width="1.5" />
            <circle cx="200" cy="80" r="3" fill="#5A7A8C" />
            <ellipse cx="200" cy="80" rx="4" ry="20" fill="#5A7A8C" opacity="0.6">
                <animateTransform attributeName="transform" type="rotate" from="0 200 80" to="360 200 80" dur="0.15s" repeatCount="indefinite" />
            </ellipse>
        </svg>

        <svg class="balloon-float" viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="mainBalloonGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" style="stop-color:#A8D8EA;stop-opacity:1" />
                    <stop offset="50%" style="stop-color:#7BC8DD;stop-opacity:1" />
                    <stop offset="100%" style="stop-color:#6B9CB5;stop-opacity:1" />
                </linearGradient>
            </defs>
            <ellipse cx="100" cy="80" rx="65" ry="80" fill="url(#mainBalloonGrad)" stroke="#5A7A8C" stroke-width="2" />
            <line x1="55" y1="160" x2="70" y2="190" stroke="#8B7355" stroke-width="2" />
            <line x1="80" y1="160" x2="80" y2="190" stroke="#8B7355" stroke-width="2" />
            <line x1="100" y1="160" x2="100" y2="190" stroke="#8B7355" stroke-width="2" />
            <line x1="120" y1="160" x2="120" y2="190" stroke="#8B7355" stroke-width="2" />
            <line x1="145" y1="160" x2="130" y2="190" stroke="#8B7355" stroke-width="2" />
            <rect x="70" y="190" width="60" height="35" rx="4" fill="#D4A373" stroke="#8B7355" stroke-width="2" />
        </svg>

        <div class="invitation-card" data-aos="zoom-in" data-aos-duration="1000">
            <p class="watercolor-text">My, oh my...</p>
            <h1 class="big-one">ONE</h1>
            <p class="main-message">year has flown by!</p>

            <p style="font-size: 1.2rem; margin: 20px 0; font-style: italic; color: var(--text-blue);">
                Time flies when you're having fun...
            </p>
            <img src="assets/images/ravi_dila.jpeg" style="height: 500px; width: auto; border-radius: 50%; object-fit: cover;">
            <h2 class="celebrant-name">Ravi Ezekiel</h2>
            <p class="subtitle">is turning one!</p>

            <p style="font-size: 1.3rem; font-family: 'Caveat', cursive; margin: 15px 0; color: var(--text-blue);">
                ✨ Fly on over to celebrate! ✨
            </p>

            <div class="event-details">
                <p class="date-time">DECEMBER | 29 | MONDAY</p>
                <p>EXACT TIME TO FOLLOW...</p>
                <p style="margin-top: 15px; font-weight: 600;">📍BAPTISM CEREMONY: SAN PEDRO BAUTISTA PARISH CHURCH</p>
                <p>📍 RECEPTION: ONGVILLE COMPLEX AND HOTEL</p>
            </div>

            <a href="#rsvp" class="btn">RSVP Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="container" data-aos="fade-up">
        <h2 class="section-title">About the Celebration 🎉</h2>
        <p class="about-text">
            We're thrilled to celebrate Ravi's baptism and first birthday with cake, balloons, and laughter!
        </p>
    </section>

    <!-- Photos Section -->
    <section class="photos container" data-aos="fade-up">
        <h2 class="section-title">Precious Moments 📸</h2>
        <div class="photo-grid">
            <div class="photo-frame" data-aos="zoom-in">
                <img src="assets/images/ravi_tulog.jpg" alt="Ravi">
            </div>
            <div class="photo-frame" data-aos="zoom-in">
                <img src="assets/images/ravi_nakahiga.jpg" alt="Ravi">
            </div>
            <div class="photo-frame" data-aos="zoom-in">
                <img src="assets/images/ravi_pikit.jpg" alt="Ravi">
            </div>
            <div class="photo-frame" data-aos="zoom-in">
                <img src="assets/images/ravi_taba.jpeg" alt="Ravi">
            </div>
        </div>
    </section>

    <!-- Venue Section -->
    <section class="venue container" data-aos="fade-up">
        <h2 class="section-title">BAPTISM VENUE 🗺️</h2>
        <p style="font-size: 1.2rem; color: var(--text-blue); margin: 20px 0;">
            <strong>SAN PEDRO BAUTISTA PARISH CHURCH</strong><br>
            <a href="https://maps.app.goo.gl/q5zFR2zGx3YLvp35A" target="_blank" style="color: var(--soft-blue);">📍 Open in Google Maps</a>
        </p>
        <img src="assets/images/SIMBAHAN.jpg" alt="Ongville" class="venue-image">
    </section>
    <section class="venue container" data-aos="fade-up">
        <h2 class="section-title">RECEPTION VENUE 🗺️</h2>
        <p style="font-size: 1.2rem; color: var(--text-blue); margin: 20px 0;">
            <strong>ONGVILLE COMPLEX AND HOTEL</strong><br>
            <a href="https://maps.app.goo.gl/FDhCrrVvcVpDbffA9" target="_blank" style="color: var(--soft-blue);">📍 Open in Google Maps</a>
        </p>
        <img src="assets/images/ongville.png" alt="Ongville" class="venue-image">
    </section>

    <!-- RSVP Section -->
    <section id="rsvp" class="rsvp container" data-aos="fade-up">
        <h2 class="section-title">Will You Join Us? 💌</h2>

        <div id="alertBox" class="alert"></div>

        <form id="rsvpForm">
            <input type="text" name="name" placeholder="Your Name *" required>
            <select name="will_attend" required>
                <option value="">Will You Attend? *</option>
                <option value="Yes">Yes, I'll be there! 🎉</option>
                <option value="No">Sorry, I can't make it 😢</option>
            </select>
            <button type="submit" id="submitBtn">Send RSVP</button>
        </form>
    </section>

    <!-- Footer -->
    <footer>
        <p>Made with love and balloons 🎈</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        document.getElementById('rsvpForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const alertBox = document.getElementById('alertBox');
            const formData = new FormData(this);

            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            try {
                const response = await fetch('submit_rsvp.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    alertBox.className = 'alert success show';
                    alertBox.textContent = result.message;
                    this.reset();
                } else {
                    alertBox.className = 'alert error show';
                    alertBox.textContent = result.message;
                }

                setTimeout(() => alertBox.classList.remove('show'), 5000);

            } catch (error) {
                alertBox.className = 'alert error show';
                alertBox.textContent = 'Error sending RSVP. Please try again.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send RSVP';
            }
        });
    </script>
</body>

</html>