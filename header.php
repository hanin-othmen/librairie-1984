<header class="bg-gray-950 border-b border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold tracking-wider" style="font-family: 'Playfair Display', serif;">
            <a href="index.php" class="text-white hover:text-amber-500 transition">LIBRAIRIE 1984</a>
        </h1>
        <nav class="flex items-center gap-10 text-lg">
            <a href="index.php" class="text-gray-300 hover:text-white transition">Accueil</a>
            <a href="shop.php" class="text-gray-300 hover:text-white transition">Boutique</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="cart.php" class="text-gray-300 hover:text-white transition relative">
                    Panier 
                    <?php if(!empty($_SESSION['cart'])): ?>
                        <span class="absolute -top-2 -right-4 bg-amber-600 text-black text-xs px-2 py-1 rounded-full">
                            <?=count($_SESSION['cart'])?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="logout.php" class="text-gray-300 hover:text-white transition">Déconnexion</a>
                <?php if($_SESSION['is_admin']??0): ?>
                    <a href="admin.php" class="bg-amber-600 text-black px-6 py-3 rounded-full font-bold hover:bg-amber-500 transition">Admin</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php" class="text-gray-300 hover:text-white transition">Connexion</a>
                <a href="register.php" class="text-gray-300 hover:text-white transition">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>