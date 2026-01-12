<?php
session_start();
require_once 'src/config/db.php';

// Database authentication logic
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($pdo) {
        $stmt = $pdo->prepare("
            SELECT u.*, r.nom_role 
            FROM utilisateurs u 
            JOIN roles r ON u.id_role = r.id_role 
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'role' => $user['nom_role']
            ];
            
            if ($user['nom_role'] === 'ADMIN') {
                header('Location: dashboard.php');
            } else {
                header('Location: employee_space.php');
            }
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    } else {
        $error = 'Erreur de connexion à la base de données.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - LogiTrack</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .login-page {
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--bg-color);
        }
        .login-visual {
            position: relative;
            background: linear-gradient(rgba(157, 113, 83, 0.35), rgba(13, 11, 10, 0.85)), url('public/img/logistics_concept_hd.png');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            color: white;
            text-align: center;
            image-rendering: -webkit-optimize-contrast;
        }
        .visual-content {
            z-index: 10;
            max-width: 500px;
            animation: fadeIn 0.8s ease;
        }
        .visual-content h2 { font-size: 3rem; font-weight: 800; margin-bottom: 20px; line-height: 1.1; }
        .visual-content p { font-size: 1.1rem; opacity: 0.9; line-height: 1.6; }

        .login-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            overflow-y: auto;
        }
        .login-card {
            width: 100%;
            max-width: 480px;
            padding: 0;
            background: transparent;
            border: none;
            box-shadow: none;
            animation: fadeIn 0.6s ease;
        }
        .login-header {
            text-align: left;
            margin-bottom: 35px;
        }
        .login-header .logo {
            font-size: 2.2rem;
            margin-bottom: 15px;
            background: linear-gradient(45deg, var(--accent-blue), var(--accent-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        .login-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 35px;
            border-bottom: 1px solid var(--glass-border);
            padding-bottom: 10px;
        }
        .login-tab {
            padding: 10px 0;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-secondary);
            position: relative;
        }
        .login-tab.active { color: var(--accent-blue); }
        .login-tab.active::after {
            content: '';
            position: absolute;
            bottom: -11px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-blue);
        }
        .error-msg {
            background: rgba(163, 91, 79, 0.1);
            color: var(--accent-red);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            border-left: 4px solid var(--accent-red);
        }

        @media (max-width: 900px) {
            .login-page { grid-template-columns: 1fr; }
            .login-visual { display: none; }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-visual">
        <div class="visual-content">
            <div class="badge-new" style="background: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.2); margin-bottom: 15px;">Smart Analytics</div>
            <h2>L'Excellence <br>Logistique</h2>
            <p>Optimisez chaque étape de votre supply chain avec nos outils de pilotage intelligents et notre interface de gestion unifiée.</p>
        </div>
    </div>

    <div class="login-form-side">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">LOGITRACK</div>
                <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 5px;">Bienvenue</h3>
                <p style="color: var(--text-secondary);">Identifiez-vous pour accéder au tableau de bord.</p>
            </div>

            <?php if ($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="login-tabs">
                <div class="login-tab active" onclick="switchTab('login')">Connexion</div>
                <div class="login-tab" onclick="switchTab('signup')">Inscription</div>
            </div>

            <form id="login-form" action="login.php" method="POST">
                <div class="form-group">
                    <label>Email Professionnel</label>
                    <input type="email" name="email" class="form-control" placeholder="nom@entreprise.com" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; color: var(--text-secondary); cursor: pointer;">
                        <input type="checkbox" style="accent-color: var(--accent-blue);"> Se souvenir de moi
                    </label>
                    <a href="#" style="font-size: 0.9rem; color: var(--accent-blue); text-decoration: none; font-weight: 600;">Oublié ?</a>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; height: 55px; font-size: 1rem;">Accéder au Système</button>
            </form>

            <form id="signup-form" style="display: none;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" class="form-control" placeholder="Nom">
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" class="form-control" placeholder="Prénom">
                    </div>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label>Rôle</label>
                    <select class="form-control">
                        <option value="EMPLOYE">Employé Logistique</option>
                        <option value="ADMIN">Administrateur / Manager</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" class="form-control" placeholder="Minimum 8 caractères">
                </div>
                <button type="button" class="btn btn-primary" style="width: 100%; height: 55px;" onclick="alert('Inscription bientôt disponible')">Créer un compte</button>
            </form>

            <div style="text-align: center; margin-top: 40px; border-top: 1px solid var(--glass-border); padding-top: 25px;">
                <a href="index.php" style="color: var(--text-secondary); text-decoration: none; font-size: 0.95rem; display: flex; align-items: center; justify-content: center; gap: 10px; font-weight: 500;">
                    <i data-lucide="home" style="width: 18px;"></i> Retour au site public
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function switchTab(type) {
            const loginForm = document.getElementById('login-form');
            const signupForm = document.getElementById('signup-form');
            const tabs = document.querySelectorAll('.login-tab');

            if (type === 'login') {
                loginForm.style.display = 'block';
                signupForm.style.display = 'none';
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';
                tabs[0].classList.remove('active');
                tabs[1].classList.add('active');
            }
        }
    </script>
</body>
</html>
