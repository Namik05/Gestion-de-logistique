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
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(12, 12, 14, 0.85), rgba(12, 12, 14, 0.85)), url('public/img/logitrack_bg.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            animation: fadeIn 0.6s ease;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header .logo {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .login-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.05);
            padding: 5px;
            border-radius: 12px;
        }
        .login-tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            border-radius: 8px;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        .login-tab.active {
            background: var(--accent-blue);
            color: white;
        }
        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: var(--accent-red);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
    </style>
</head>
<body class="login-page">
    <div class="login-card glass">
        <div class="login-header">
            <div class="logo">LOGITRACK</div>
            <p style="color: var(--text-secondary);">Accédez à votre espace logistique</p>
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
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: var(--text-secondary); cursor: pointer;">
                    <input type="checkbox" style="accent-color: var(--accent-blue);"> Se souvenir de moi
                </label>
                <a href="#" style="font-size: 0.85rem; color: var(--accent-blue); text-decoration: none;">Oublié ?</a>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Se Connecter</button>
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
                <select class="form-control" style="background: #1a1a1c;">
                    <option value="EMPLOYE">Employé Logistique</option>
                    <option value="ADMIN">Administrateur / Manager</option>
                </select>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" class="form-control" placeholder="Créer un mot de passe">
            </div>
            <button type="button" class="btn btn-primary" style="width: 100%;" onclick="alert('Inscription bientôt disponible')">S'inscrire</button>
        </form>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: var(--text-secondary); text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i data-lucide="arrow-left" style="width: 16px;"></i> Retour à l'accueil
            </a>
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
