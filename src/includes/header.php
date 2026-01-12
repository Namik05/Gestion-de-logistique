<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogiTrack - Système de Gestion Logistique</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Main Style -->
    <link rel="stylesheet" href="public/css/style.css">
    <!-- Icons (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <nav id="navbar">
        <div class="logo">LOGITRACK</div>
        <?php if (!isset($_SESSION['user'])): ?>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
                <button id="theme-toggle" class="theme-toggle" title="Changer de mode">
                    <i data-lucide="sun" id="sun-icon"></i>
                    <i data-lucide="moon" id="moon-icon" style="display: none;"></i>
                </button>
                <a href="login.php" class="btn btn-primary">Connexion</a>
            </div>
        <?php else: ?>
            <div class="nav-pro-controls">
                <button id="theme-toggle" class="theme-toggle" title="Changer de mode">
                    <i data-lucide="sun" id="sun-icon"></i>
                    <i data-lucide="moon" id="moon-icon" style="display: none;"></i>
                </button>
                <div class="notif-bell" id="notif-trigger" title="Notifications">
                    <i data-lucide="bell"></i>
                    <span class="pulse-dot"></span>
                    <div class="notif-dropdown" id="notif-dropdown">
                        <div class="notif-header">
                            <span>Notifications</span>
                            <a href="#">Marquer lu</a>
                        </div>
                        <div class="notif-list">
                            <div class="notif-item unread">
                                <div class="notif-icon info"><i data-lucide="info"></i></div>
                                <div class="notif-text">
                                    <p>Bienvenue sur <strong>LogiTrack Pro</strong> !</p>
                                    <span class="notif-time">Il y a 5 min</span>
                                </div>
                            </div>
                            <div class="notif-item">
                                <div class="notif-icon warning"><i data-lucide="alert-triangle"></i></div>
                                <div class="notif-text">
                                    <p>Stock faible : <strong>Palettes Bois</strong> (12 restants)</p>
                                    <span class="notif-time">Il y a 1h</span>
                                </div>
                            </div>
                        </div>
                        <div class="notif-footer">Voir tout</div>
                    </div>
                </div>
                <div class="user-profile">
                    <div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['email'], 0, 1)); ?></div>
                    <span class="user-name"><?php echo explode('@', $_SESSION['user']['email'])[0]; ?></span>
                </div>
            </div>
        <?php endif; ?>
    </nav>

    <style>
        .nav-pro-controls { display: flex; align-items: center; gap: 20px; }
        .theme-toggle { background: none; border: none; color: var(--text-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 10px; border-radius: 50%; transition: 0.3s; }
        .theme-toggle:hover { color: var(--accent-blue); background: rgba(157, 113, 83, 0.1); }
        
        /* Icon Visibility based on theme */
        body.dark-mode #sun-icon { display: block !important; }
        body.dark-mode #moon-icon { display: none !important; }
        body:not(.dark-mode) #sun-icon { display: none !important; }
        body:not(.dark-mode) #moon-icon { display: block !important; }

        .notif-bell { position: relative; cursor: pointer; color: var(--text-secondary); }
        .notif-bell:hover { color: var(--accent-blue); }
        .pulse-dot { position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: var(--accent-red); border-radius: 50%; border: 2px solid var(--bg-color); }
        
        /* Dropdown */
        .notif-dropdown { position: absolute; top: 40px; right: -100px; width: 320px; background: var(--card-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: none; z-index: 1000; overflow: hidden; }
        .notif-dropdown.active { display: block; animation: fadeIn 0.3s ease; }
        .notif-header { padding: 15px; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 700; }
        .notif-header a { color: var(--accent-blue); text-decoration: none; font-weight: 500; }
        .notif-list { max-height: 400px; overflow-y: auto; }
        .notif-item { padding: 15px; border-bottom: 1px solid var(--glass-border); display: flex; gap: 12px; transition: 0.2s; }
        .notif-item:hover { background: rgba(157, 113, 83, 0.05); }
        .notif-item.unread { background: rgba(157, 113, 83, 0.08); }
        .notif-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .notif-icon.info { background: rgba(157, 113, 83, 0.1); color: var(--accent-blue); }
        .notif-icon.warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
        .notif-text p { font-size: 0.85rem; line-height: 1.4; margin-bottom: 4px; color: var(--text-primary); }
        .notif-time { font-size: 0.75rem; color: var(--text-secondary); }
        .notif-footer { padding: 12px; text-align: center; background: rgba(255,255,255,0.02); font-size: 0.8rem; color: var(--text-secondary); cursor: pointer; }

        .user-profile { display: flex; align-items: center; gap: 10px; background: rgba(157, 113, 83, 0.05); padding: 5px 12px; border-radius: 20px; border: 1px solid var(--glass-border); }
        .avatar { width: 30px; height: 30px; background: var(--accent-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; color: #1a1510; }
        .user-name { font-size: 0.9rem; font-weight: 500; color: var(--text-primary); }
    </style>
    
    <script>
        // Apply theme immediately to prevent flashing
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
            }
        })();

        document.addEventListener('DOMContentLoaded', () => {
            const themeToggles = document.querySelectorAll('.theme-toggle');
            
            themeToggles.forEach(toggle => {
                toggle.addEventListener('click', () => {
                    document.body.classList.toggle('dark-mode');
                    const isDark = document.body.classList.contains('dark-mode');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                });
            });

            // Notification dropdown logic
            const trigger = document.getElementById('notif-trigger');
            const dropdown = document.getElementById('notif-dropdown');
            
            if (trigger) {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    dropdown.classList.toggle('active');
                });
                
                document.addEventListener('click', (e) => {
                    if (dropdown && !dropdown.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });
            }
            
            // Re-render icons after Lucide loads
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

