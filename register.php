<?php
include 'config.php';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifie si le nom existe déjà
    $check = $conn->query("SELECT id FROM users WHERE username='$username'");
    if($check->num_rows > 0){
        $error = "Ce nom d'utilisateur est déjà pris";
    } else {
        // Crée le compte
        $conn->query("INSERT INTO users (username, password, is_admin) VALUES ('$username', '$password', 0)");
        $success = "Compte créé avec succès ! Vous pouvez vous connecter.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2{font-family:'Playfair Display',serif;}</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-950">
    <div class="bg-gray-900/70 backdrop-blur-lg rounded-3xl shadow-2xl p-12 w-full max-w-md border border-gray-800">
        <h2 class="text-5xl font-bold text-center mb-10">Créer un compte</h2>

        <?php if(isset($error)): ?>
            <p class="bg-red-900/70 text-red-300 p-4 rounded-xl text-center mb-6"><?=$error?></p>
        <?php endif; ?>

        <?php if(isset($success)): ?>
            <p class="bg-green-900/70 text-green-300 p-4 rounded-xl text-center mb-6"><?=$success?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-8">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required minlength="3" 
                   class="w-full px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600 focus:outline-none text-white text-lg">
            <input type="password" name="password" placeholder="Mot de passe" required minlength="5"
                   class="w-full px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600 focus:outline-none text-white text-lg">
            <button name="register" class="w-full bg-amber-600 text-black py-6 rounded-full text-2xl font-bold hover:bg-amber-500 transition shadow-xl">
                S'inscrire
            </button>
        </form>

        <p class="text-center mt-8 text-gray-400">
            Déjà un compte ? <a href="login.php" class="text-amber-500 hover:underline font-medium">Se connecter</a>
        </p>
    </div>
</body>
</html>