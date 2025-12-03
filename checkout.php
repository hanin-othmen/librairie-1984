<?php session_start(); include 'config.php'; 
if (isset($_POST['commander'])) { unset($_SESSION['cart']); $success = true; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - Ma Librairie</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-gray-50">
    <?php include 'header.php'; ?>
    <main class="max-w-2xl mx-auto px-6 py-12">
        <?php if(isset($success)): ?>
            <div class="bg-green-100 border-4 border-green-500 rounded-2xl p-12 text-center">
                <h2 class="text-5xl font-bold text-green-700 mb-6">Commande validée !</h2>
                <p class="text-2xl">Merci pour votre achat</p>
                <a href="index.php" class="inline-block mt-8 bg-indigo-600 text-white px-8 py-4 rounded-full text-xl font-bold hover:bg-indigo-700">Retour à l'accueil</a>
            </div>
        <?php else: ?>
            <form method="POST" class="bg-white rounded-2xl shadow-2xl p-10">
                <h2 class="text-4xl font-bold text-center mb-10">Finaliser la commande</h2>
                <input type="text" name="nom" placeholder="Nom complet" required class="w-full px-6 py-4 mb-6 rounded-full border-2 border-gray-300 focus:border-indigo-500 focus:outline-none text-lg">
                <input type="email" name="email" placeholder="Email" required class="w-full px-6 py-4 mb-6 rounded-full border-2 border-gray-300 focus:border-indigo-500 focus:outline-none text-lg">
                <textarea name="adresse" placeholder="Adresse de livraison" required class="w-full px-6 py-4 mb-8 rounded-2xl border-2 border-gray-300 focus:border-indigo-500 focus:outline-none text-lg h-32"></textarea>
                <button name="commander" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-6 rounded-full text-2xl font-bold hover:from-green-700 hover:to-emerald-700 transition shadow-xl">
                    Confirmer la commande
                </button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>