    <footer class="glass" style="margin-top: 50px; padding: 40px; text-align: center;">
        <div class="footer-content">
            <h3 class="logo" style="margin-bottom: 20px;">LOGITRACK</h3>
            <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto 20px;">
                La plateforme intelligente pour optimiser vos flux logistiques nationaux et internationaux.
            </p>
            <div class="footer-links" style="display: flex; justify-content: center; gap: 20px; list-style: none;">
                <li><a href="#" style="color: var(--text-secondary); text-decoration: none;">A propos</a></li>
                <li><a href="#" style="color: var(--text-secondary); text-decoration: none;">Confidentialité</a></li>
                <li><a href="#" style="color: var(--text-secondary); text-decoration: none;">Conditions</a></li>
            </div>
            <p style="margin-top: 30px; font-size: 0.8rem; color: var(--text-secondary);">
                &copy; <?php echo date('Y'); ?> LogiTrack. Tous droits réservés.
            </p>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
