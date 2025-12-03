<?php session_start(); include 'config.php'; 
$search = $_GET['search'] ?? '';
$sql = $search ? "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%'" : "SELECT * FROM books";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2,h3{font-family:'Playfair Display',serif;}</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="bg-gray-950 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-5xl md:text-6xl font-bold text-center mb-16">Toute la collection</h2>

            <!-- Recherche -->
            <form class="max-w-2xl mx-auto mb-16">
                <input type="text" name="search" value="<?=htmlspecialchars($search)?>" placeholder="Rechercher un livre ou un auteur..."
                       class="w-full px-8 py-5 rounded-full bg-gray-900 border border-gray-700 text-white placeholder-gray-500 focus:border-amber-600 focus:outline-none text-lg">
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
                <?php while($book = $result->fetch_assoc()): ?>
                <a href="product.php?id=<?=$book['id']?>" class="group block">
                    <div class="bg-gray-900/50 backdrop-blur-sm rounded-2xl overflow-hidden shadow-2xl border border-gray-800 flex flex-col h-full transition-all duration-500 hover:border-amber-600/50 hover:shadow-amber-600/20">
                        <div class="h-96 bg-gray-800/50 flex items-center justify-center p-8">
                            <img src="images/<?=$book['image']?>" alt="<?=$book['title']?>" class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 text-center flex-1 flex flex-col justify-center space-y-4 bg-gray-900/90">
                            <h4 class="text-2xl font-bold text-white"><?=$book['title']?></h4>
                            <p class="text-gray-300 italic"><?=$book['author']?></p>
                            <p class="text-4xl font-bold" style="color:#D4AF37;"><?=$book['price']?> €</p>
                        </div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</body>
</html>