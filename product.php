<?php session_start(); include 'config.php'; 
$id = $_GET['id'] ?? 0;
$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc() or die("Livre non trouvé");

if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = $id;
    $added = true;
}
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$book['title']?> - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2,h3{font-family:'Playfair Display',serif;}</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="bg-gray-950 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-start">
                <div class="bg-gray-900/50 rounded-2xl p-12 shadow-2xl border border-gray-800">
                    <img src="images/<?=$book['image']?>" alt="<?=$book['title']?>" class="max-w-full max-h-screen object-contain mx-auto">
                </div>
                <div class="space-y-8">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight"><?=$book['title']?></h1>
                    <p class="text-2xl text-gray-300 italic"><?=$book['author']?></p>
                    <p class="text-6xl font-bold" style="color:#D4AF37;"><?=$book['price']?> €</p>
                    <p class="text-lg text-gray-300 leading-relaxed"><?=$book['description']?></p>

                    <?php if(isset($added)): ?>
                        <p class="text-green-400 text-xl font-bold">Ajouté au panier !</p>
                    <?php endif; ?>

                    <form method="POST" class="mt-10">
                        <button name="add_to_cart" class="bg-amber-600 text-black px-12 py-6 rounded-full text-2xl font-bold hover:bg-amber-500 transition shadow-xl">
                            Ajouter au panier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>