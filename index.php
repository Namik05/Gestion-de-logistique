<?php include 'src/includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content animate-fade-in">
            <h1>Optimisez Votre <br><span style="color: var(--accent-blue);">Chaîne Logistique</span></h1>
            <p>Une solution intégrée pour la gestion nationale et internationale de vos flux, ressources et documents logistiques.</p>
            <div class="hero-btns">
                <a href="login.php" class="btn btn-primary">Démarrer Maintenant</a>
                <a href="#services" class="btn btn-outline">Voir nos services</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services">
        <div class="section-header">
            <h2>Nos Services Logistiques</h2>
            <p>Des outils performants pour une gestion fluide et transparente de vos opérations.</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card glass">
                <i data-lucide="package"></i>
                <h3>Gestion des Commandes</h3>
                <p>Suivi complet des réceptions et livraisons avec validation en temps réel.</p>
            </div>
            <div class="service-card glass">
                <i data-lucide="map"></i>
                <h3>Carte Interactive</h3>
                <p>Visualisez vos entrepôts, hubs et livraisons en cours sur une carte dynamique.</p>
            </div>
            <div class="service-card glass">
                <i data-lucide="truck"></i>
                <h3>Ressources Logistiques</h3>
                <p>Gestion optimisée de votre flotte de camions et véhicules de service.</p>
            </div>
            <div class="service-card glass">
                <i data-lucide="file-text"></i>
                <h3>Documents & Factures</h3>
                <p>Génération et suivi automatique des bons de commande, livraison et factures.</p>
            </div>
            <div class="service-card glass">
                <i data-lucide="globe"></i>
                <h3>Logistique Internationale</h3>
                <p>Gestion avancée des Incoterms, titres d'importation et documents douaniers.</p>
            </div>
            <div class="service-card glass">
                <i data-lucide="bar-chart-3"></i>
                <h3>Tableau de Bord KPI</h3>
                <p>Statistiques dynamiques et indicateurs clés pour une prise de décision rapide.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="section-header">
            <h2>Contactez-nous</h2>
            <p>Vous avez une question ou besoin d'une assistance personnalisée ?</p>
        </div>

        <div class="contact-container">
            <div class="contact-info">
                <div class="info-item">
                    <i data-lucide="mail"></i>
                    <div>
                        <h4>Email</h4>
                        <p>admin@logitrack.pro</p>
                    </div>
                </div>
                <div class="info-item">
                    <i data-lucide="phone"></i>
                    <div>
                        <h4>Téléphone</h4>
                        <p>+212 522 00 00 00</p>
                    </div>
                </div>
                <div class="info-item">
                    <i data-lucide="map-pin"></i>
                    <div>
                        <h4>Siège Social</h4>
                        <p>Rabat, Maroc</p>
                    </div>
                </div>
            </div>

            <form class="contact-form glass">
                <div class="form-group">
                    <label>Nom Complet</label>
                    <input type="text" class="form-control" placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea class="form-control" placeholder="Comment pouvons-hui vous aider ?"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Envoyer le Message</button>
            </form>
        </div>
    </section>
</main>

<?php include 'src/includes/footer.php'; ?>
