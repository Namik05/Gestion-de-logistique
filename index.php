<?php include 'src/includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero-v2">
        <div class="hero-container">
            <div class="hero-info animate-fade-in">
                <div class="badge-new">Logistique 4.0</div>
                <p style="margin-bottom: 15px; font-weight: 500; font-size: 1.1rem; color: var(--accent-gold);">Propulsez votre gestion vers l'ère Smart Logistics. Suivi prédictif, automatisation des documents et contrôle global de votre chaîne de valeur nationale et internationale.</p>
                <h1>Intelligence Flux & <br><span>Optimisation Avancée</span></h1>
                <div class="hero-actions" style="margin-top: 30px;">
                    <a href="login.php" class="btn btn-primary">Espace Professionnel</a>
                    <a href="#services" class="btn btn-outline">Voir nos Solutions</a>
                </div>
            </div>
            <div class="hero-visual animate-fade-in" style="animation-delay: 0.2s;">
                <div class="image-wrapper glass">
                    <img src="public/img/logistics_concept_hd.png" alt="Smart Logistics Concept HD">
                </div>
            </div>
        </div>
    </section>

    <style>
        .hero-v2 {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 50px 50px;
            background: radial-gradient(circle at 10% 20%, rgba(157, 113, 83, 0.05) 0%, transparent 50%);
        }
        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.2fr 1.5fr;
            gap: 60px;
            align-items: center;
        }
        .badge-new {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(157, 113, 83, 0.1);
            color: var(--accent-gold);
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            border: 1px solid rgba(157, 113, 83, 0.2);
        }
        .hero-info h1 {
            font-size: 4.2rem;
            line-height: 1.1;
            margin-bottom: 25px;
            font-weight: 800;
        }
        .hero-info h1 span {
            background: linear-gradient(45deg, var(--accent-blue), var(--accent-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-info p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            margin-bottom: 40px;
            max-width: 580px;
            line-height: 1.7;
        }
        .hero-actions { display: flex; gap: 20px; }
        
        .hero-visual .image-wrapper {
            padding: 12px;
            border-radius: 28px;
            transform: perspective(1200px) rotateY(-8deg) rotateX(2deg);
            transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 40px 100px rgba(0,0,0,0.25);
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(157, 113, 83, 0.2);
        }
        .hero-visual .image-wrapper:hover {
            transform: perspective(1200px) rotateY(0deg) rotateX(0deg) scale(1.02);
            box-shadow: 0 50px 120px rgba(157, 113, 83, 0.15);
        }
        .hero-visual img {
            width: 100%;
            height: auto;
            border-radius: 20px;
            display: block;
            filter: contrast(1.05) brightness(1.05) saturate(1.1);
            image-rendering: high-quality;
        }

        @media (max-width: 1024px) {
            .hero-v2 { padding-top: 100px; }
            .hero-container { grid-template-columns: 1fr; text-align: center; }
            .hero-info p { margin: 0 auto 40px; }
            .hero-actions { justify-content: center; }
            .hero-visual .image-wrapper { transform: none; }
        }
    </style>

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
