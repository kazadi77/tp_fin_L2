<?php
session_start();
require_once __DIR__ . '/../config/connexion.php';

// Si déjà connecté, on redirige directement vers l'accueil
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: /kalasa-kani/eleves/liste.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_utilisateur = trim($_POST['username']);
    $mot_de_passe = $_POST['password'];

    if ($nom_utilisateur === '' || $mot_de_passe === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $requete = $connexion->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ?");
        $requete->execute([$nom_utilisateur]);
        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            // Connexion réussie : on enregistre les infos utiles en session
            $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
            $_SESSION['nom_complet'] = $utilisateur['nom_complet'];
            $_SESSION['fonction'] = $utilisateur['fonction'];

            header('Location: /kalasa-kani/eleves/liste.php');
            exit;
        } else {
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html class="h-full" lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Connexion - Kalasa Kani</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    body {
        font-family: 'Inter', sans-serif;
    }
    h1, h2, .font-headline {
        font-family: 'Hanken Grotesk', sans-serif;
    }
</style>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "background": "#f8f9ff",
                    "primary": "#24389c",
                    "primary-container": "#3f51b5",
                    "on-primary-fixed-variant": "#293ca0",
                    "surface-bg": "#F8FAFC",
                    "surface": "#f8f9ff",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#0b1c30",
                    "on-surface-variant": "#454652",
                    "outline": "#757684",
                    "outline-variant": "#c5c5d4",
                    "error": "#ba1a1a",
                    "secondary-fixed-dim": "#4edea3",
                    "secondary-container": "#6cf8bb",
                    "on-secondary-fixed": "#002113"
                },
                "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
                },
                "spacing": {
                    "stack-sm": "0.5rem",
                    "gutter": "1.5rem",
                    "stack-lg": "2rem",
                    "margin-mobile": "1rem",
                    "stack-md": "1rem"
                }
            }
        }
    }
</script>
</head>
<body class="bg-surface-bg h-full flex flex-col items-center justify-center overflow-hidden relative">

<div class="absolute inset-0 z-0 opacity-40 pointer-events-none">
    <div class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] rounded-full bg-primary-container blur-[120px]"></div>
    <div class="absolute bottom-[-10%] left-[-5%] w-[300px] h-[300px] rounded-full bg-secondary-fixed-dim blur-[100px]"></div>
</div>

<main class="w-full max-w-[440px] px-margin-mobile z-10">

    <div class="flex flex-col items-center mb-stack-lg">
        <div class="w-20 h-20 bg-primary rounded-xl flex items-center justify-center mb-stack-md shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined text-white text-[48px]" style="font-variation-settings: 'FILL' 1;">school</span>
        </div>
        <h1 class="font-headline text-[32px] font-bold text-primary tracking-tight">Kalasa Kani</h1>
        <p class="text-[16px] text-on-surface-variant mt-2">Portail de Gestion Enseignante</p>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">

        <?php if ($erreur): ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-50 border border-error text-error text-[14px] flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">error</span>
            <?= htmlspecialchars($erreur) ?>
        </div>
        <?php endif; ?>

        <form action="login.php" class="space-y-6" method="POST">

            <div>
                <label class="block text-[12px] font-semibold tracking-wide text-on-surface-variant mb-2" for="username">NOM D'UTILISATEUR</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <input class="block w-full pl-10 pr-3 py-3 border border-outline-variant rounded-lg bg-surface text-on-surface placeholder:text-outline/50 focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-200 outline-none text-[16px]"
                           id="username" name="username" placeholder="ex: jeanpierre" required type="text"
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"/>
                </div>
            </div>

            <div>
                <label class="block text-[12px] font-semibold tracking-wide text-on-surface-variant mb-2" for="password">MOT DE PASSE</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </div>
                    <input class="block w-full pl-10 pr-10 py-3 border border-outline-variant rounded-lg bg-surface text-on-surface placeholder:text-outline/50 focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-200 outline-none text-[16px]"
                           id="password" name="password" placeholder="••••••••" required type="password"/>
                    <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-primary transition-colors" onclick="togglePassword()" type="button">
                        <span class="material-symbols-outlined text-[20px]" id="passIcon">visibility</span>
                    </button>
                </div>
            </div>

            <button class="w-full bg-primary hover:bg-on-primary-fixed-variant text-white font-semibold text-[18px] py-4 rounded-lg shadow-lg shadow-primary/20 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2" type="submit">
                Se connecter
                <span class="material-symbols-outlined">login</span>
            </button>
        </form>
    </div>

    <footer class="mt-stack-lg text-center">
        <p class="text-[14px] text-outline/60">
            © 2026 Kalasa Kani - Système de Gestion Scolaire.
        </p>
    </footer>
</main>

<script>
    function togglePassword() {
        const passInput = document.getElementById('password');
        const passIcon = document.getElementById('passIcon');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            passIcon.innerText = 'visibility_off';
        } else {
            passInput.type = 'password';
            passIcon.innerText = 'visibility';
        }
    }
</script>
</body>
</html>
