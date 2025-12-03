<?php
session_start(); 
include 'config.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $res = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        
        // SPÉCIAL ADMIN : mot de passe en clair "admin123"
        if($username == 'admin' && $password == 'admin123'){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = 1;
            header("Location: index.php"); exit();
        }
        // Pour les autres utilisateurs : hash normal
        elseif(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = $user['is_admin'];
            header("Location: index.php"); exit();
        } else {
            $error = "Mot de passe incorrect";
        }
    } else {
        $error = "Utilisateur introuvable";
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2{font-family:'Playfair Display',serif;}</style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-950">
    <div class="bg-gray-900/70 backdrop-blur-lg rounded-3xl shadow-2xl p-12 w-full max-w-md border border-gray-800">
        <h2 class="text-5xl font-bold text-center mb-10">Connexion</h2>
        <?php if(isset($error)): ?>
            <p class="bg-red-900/70 text-red-300 p-4 rounded-xl text-center mb-6"><?=$error?></p>
        <?php endif; ?>
        <form method="POST" class="space-y-8">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required class="w-full px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600 text-lg">
            <input type="password" name="password" placeholder="Mot de passe" required class="w-full px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600 text-lg">
            <button name="login" class="w-full bg-amber-600 text-black py-6 rounded-full text-2xl font-bold hover:bg-amber-500 transition shadow-xl">
                Se connecter
            </button>
        </form>
        <p class="text-center mt-8 text-gray-400 text-xl font-bold">
            Admin → admin / admin123
        </p>
    </div>
</body>
</html>