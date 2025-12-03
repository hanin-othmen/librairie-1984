<?php 
session_start(); 
include 'config.php'; 

// Si pas de panier → on le crée vide
if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$books = [];
$total = 0;

// On compte les quantités (même livre plusieurs fois)
$cart_counts = array_count_values($_SESSION['cart']); // ex: [3=>2, 7=>1]

if(!empty($cart_counts)){
    $ids = implode(',', array_keys($cart_counts));
    $res = $conn->query("SELECT * FROM books WHERE id IN ($ids)");
    while($b = $res->fetch_assoc()){
        $b['qty'] = $cart_counts[$b['id']];
        $b['subtotal'] = $b['price'] * $b['qty'];
        $books[] = $b;
        $total += $b['subtotal'];
    }
}

// Supprimer un livre du panier
if(isset($_GET['remove'])){
    $id_to_remove = (int)$_GET['remove'];
    if(($key = array_search($id_to_remove, $_SESSION['cart'])) !== false){
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // réindexe
    }
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2,h3{font-family:'Playfair Display',serif;}</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="bg-gray-950 py-24 min-h-screen">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-5xl md:text-6xl font-bold text-center mb-16">Votre panier</h2>

            <?php if($books): ?>
                <div class="space-y-8">
                    <?php foreach($books as $b): ?>
                    <div class="bg-gray-900/50 backdrop-blur-sm rounded-2xl p-8 flex items-center gap-10 border border-gray-800 shadow-2xl">
                        <img src="images/<?=$b['image']?>" class="w-32 h-48 object-contain rounded-lg">
                        <div class="flex-1">
                            <h4 class="text-2xl font-bold"><?=$b['title']?></h4>
                            <p class="text-gray-300 italic"><?=$b['author']?></p>
                            <p class="text-lg mt-2">Quantité : <strong><?=$b['qty']?></strong></p>
                        </div>
                        <div class="text-right">
                            <p class="text-4xl font-bold mb-4" style="color:#D4AF37;"><?=$b['subtotal']?> €</p>
                            <a href="cart.php?remove=<?=$b['id']?>" 
                               class="text-red-400 hover:text-red-300 text-sm underline">Supprimer</a>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="text-right mt-16 pt-12 border-t border-gray-700">
                        <p class="text-6xl font-bold mb-10" style="color:#D4AF37;">Total : <?=$total?> €</p>
                        <a href="checkout.php" class="inline-block bg-amber-600 text-black px-16 py-7 rounded-full text-2xl font-bold hover:bg-amber-500 transition shadow-2xl">
                            Finaliser la commande
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-center text-3xl text-gray-500">Votre panier est vide</p>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>