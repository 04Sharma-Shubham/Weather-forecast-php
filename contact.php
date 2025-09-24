<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontaktieren Sie uns - WeatherCast</title>
    <meta name="description" content="Nehmen Sie Kontakt mit WeatherCast auf. Kontaktieren Sie uns für Wetterdaten-Anfragen, API-Zugang oder Fragen zu unseren Wetterdiensten.">
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="WeatherCast Contact">
        </div>
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
            <h1 class="page-hero-title">Kontaktieren Sie uns</h1>
            <p class="page-hero-subtitle">Nehmen Sie Kontakt mit unseren Wetterexperten auf</p>
            <nav class="breadcrumb">
                <a href="index.php">Startseite</a>
                <span>/</span>
                <span>Kontakt</span>
            </nav>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2>Kontakt aufnehmen</h2>
                    <p>Bereit, genaue Wetterdaten zu erhalten? Kontaktieren Sie uns heute, um mehr über unsere Dienstleistungen und API-Zugang zu erfahren.</p>

                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h3>Adresse</h3>
                                <p>123 Wetterweg<br>Klimastadt, KS 67890</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h3>Telefon</h3>
                                <p>(555) 987-6543</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h3>E-Mail</h3>
                                <p>info@weathercast.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h3>Öffnungszeiten</h3>
                                <p>Mo-Fr: 9:00 - 18:00 Uhr<br>Sa-So: 10:00 - 16:00 Uhr</p>
                            </div>
                        </div>
                    </div>

                    <div class="social-links">
                        <h3>Folgen Sie uns</h3>
                        <div class="social-icons">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="contact-form-container">
                    <form class="contact-form" action="#" method="POST">
                        <h3>Senden Sie uns eine Nachricht</h3>
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Ihr Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Ihre E-Mail" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Ihre Telefonnummer">
                        </div>
                        <div class="form-group">
                            <select name="subject" required>
                                <option value="">Betreff auswählen</option>
                                <option value="api-access">API-Zugang</option>
                                <option value="data-inquiry">Wetterdaten-Anfrage</option>
                                <option value="partnership">Partnerschaft</option>
                                <option value="support">Technischer Support</option>
                                <option value="general">Allgemeine Anfrage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Ihre Nachricht" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Nachricht senden</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="section map">
        <div class="container">
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1!2d-73.98!3d40.75!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ1JzAwLjAiTiA3M8KwNTgnNDguMCJX!5e0!3m2!1sen!2sus!4v1635000000000!5m2!1sen!2sus"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
