<?php
session_start(); include 'config.php';
if(!($_SESSION['is_admin']??0)) { header("Location: login.php"); exit(); }

if(isset($_POST['add'])) {
    $title = $_POST['title']; $author = $_POST['author']; $price = $_POST['price'];
    $desc = $_POST['description']; $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "images/$img");
    $conn->query("INSERT INTO books (title,author,price,description,image) VALUES ('$title','$author',$price,'$desc','$img')");
    $success = true;
}
$books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr" class="bg-black text-white">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Librairie 1984</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;} h1,h2,h3{font-family:'Playfair Display',serif;}</style>
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="bg-gray-950 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-5xl md:text-6xl font-bold text-center mb-16">Administration</h2>

            <?php if(isset($success)): ?>
                <p class="text-center text-green-400 text-2xl mb-10">Livre ajouté avec succès !</p>
            <?php endif; ?>

            <div class="bg-gray-900/50 rounded-2xl p-12 shadow-2xl border border-gray-800 mb-20">
                <h3 class="text-3xl font-bold text-center mb-10">Ajouter un livre</h3>
                <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-8">
                    <input type="text" name="title" placeholder="Titre" required class="px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600">
                    <input type="text" name="author" placeholder="Auteur" required class="px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600">
                    <input type="number" step="0.01" name="price" placeholder="Prix (€)" required class="px-8 py-5 rounded-full bg-gray-800 border border-gray-700 focus:border-amber-600">
                    <input type="file" name="image" accept="image/*" required class="px-8 py-5 rounded-full bg-gray-800 border border-gray-700">
                    <textarea name="description" placeholder="Description" class="md:col-span-2 px-8 py-5 rounded-2xl bg-gray-800 border border-gray-700 focus:border-amber-600 h-32"></textarea>
                    <button name="add" class="md:col-span-2 bg-amber-600 text-black py-6 rounded-full text-2xl font-bold hover:bg-amber-500 transition shadow-xl">
                        Ajouter le livre
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
                <?php while($b = $books->fetch_assoc()): ?>
                <div class="bg-gray-900/50 rounded-2xl overflow-hidden shadow-2xl border border-gray-800">
                    <div class="h-80 bg-gray-800/50 flex items-center justify-center p-6">
                        <img src="images/<?=$b['image']?>" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="p-6 text-center space-y-3">
                        <h4 class="text-xl font-bold"><?=$b['title']?></h4>
                        <p class="text-gray-400 italic"><?=$b['author']?></p>
                        <p class="text-3xl font-bold" style="color:#D4AF37;"><?=$b['price']?> €</p>
                        <a href="delete_book.php?id=<?=$b['id']?>" onclick="return confirm('Supprimer ?')" class="block mt-4 bg-red-900/70 text-white py-3 rounded-full hover:bg-red-800 transition">
                            Supprimer
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</body>
</html>