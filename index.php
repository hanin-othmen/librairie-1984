<?php session_start(); include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librairie 1984 - Éditions rares</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.55)),
                        url('images/1984.jpg') center/cover no-repeat fixed;
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-black text-white">

    <?php include 'header.php'; ?>

    <!-- HERO – Image bien visible, texte plus discret et élégant -->
    <section class="hero-bg flex items-center justify-center">
        <div class="text-center px-8 max-w-4xl">
            <h2 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                Nouvelles<br>éditions disponibles
            </h2>
            <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto leading-relaxed opacity-90">
                Découvrez notre sélection estivale : classiques intemporels, 
                éditions limitées et pépites rares, encore en stock.
            </p>
            <a href="shop.php" class="inline-block bg-white text-black px-10 py-5 rounded-full text-lg font-semibold hover:bg-gray-100 transition shadow-xl">
                Parcourir la collection
            </a>
        </div>
    </section>

       <!-- SÉLECTION DU MOMENT – TOUTES LES CARTES IDENTIQUES À 100% -->
    <section class="bg-gray-950 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-5xl md:text-6xl font-bold text-center mb-20 text-gray-100 tracking-tight" style="font-family: 'Playfair Display', serif;">
                Sélection du moment
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
                <?php
                $result = $conn->query("SELECT * FROM books ORDER BY id DESC LIMIT 12");
                while($book = $result->fetch_assoc()):
                ?>
                <a href="product.php?id=<?=$book['id']?>" class="group block">
                    <!-- CARTE FORCÉE À LA MÊME TAILLE (hauteur fixe totale) -->
                    <div class="bg-gray-900/50 backdrop-blur-sm rounded-2xl overflow-hidden shadow-2xl border border-gray-800 
                                flex flex-col h-full 
                                transition-all duration-500 hover:border-amber-600/50 hover:shadow-amber-600/20">

                        <!-- ZONE IMAGE : hauteur FIXE pour tout le monde -->
                        <div class="h-96 bg-gray-800/50 flex items-center justify-center p-8">
                            <img src="images/<?=$book['image']?>" 
                                 alt="<?=$book['title']?>" 
                                 class="max-w-full max-h-full object-contain transition-transform duration-700 group-hover:scale-105">
                        </div>

                        <!-- ZONE TEXTE : prend le reste de l’espace, toujours même taille -->
                        <div class="p-8 text-center flex-1 flex flex-col justify-center space-y-4 bg-gray-900/90">
                            <h4 class="text-2xl font-bold text-white leading-tight" style="font-family: 'Playfair Display', serif;">
                                <?=$book['title']?>
                            </h4>
                            <p class="text-gray-300 text-lg italic">
                                <?=$book['author']?>
                            </p>
                            <p class="text-4xl font-bold tracking-wider" style="color: #D4AF37;">
                                <?=$book['price']?> €
                            </p>
                        </div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>

            <div class="text-center mt-20">
                <a href="shop.php" class="inline-block border-2 border-amber-600/50 px-12 py-5 rounded-full text-xl font-medium text-amber-500 hover:bg-amber-600/10 transition duration-300">
                    Voir toute la collection →
                </a>
            </div>
        </div>
    </section>
    <footer class="bg-black text-gray-500 text-center py-12 border-t border-gray-900">
        <p class="text-lg">© 2025 Librairie 1984 — Une passion pour les belles lectures.</p>
    </footer>
</body>
</html>