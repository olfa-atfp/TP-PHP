<?php
require 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $ville = $_POST['ville'];

    $sql = "INSERT INTO etudiants (nom, prenom, age, ville)
            VALUES (:nom, :prenom, :age, :ville)";
    $stmt = $pdo->prepare($sql);//prépare la requete pour l'exécuter en toute sécurité
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':age' => $age,
        ':ville' => $ville
    ]);

    header("Location: index.php");//redirection vers la pge principale
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-12">

<div class="max-w-2xl mx-auto px-4">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Nouvel Étudiant</h1>
        <p class="text-gray-600">Remplissez le formulaire ci-dessous</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <form method="POST" class="space-y-6">
            
            <!-- Nom -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nom <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nom"
                    placeholder="Entrez le nom"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    required>
            </div>

            <!-- Prénom -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Prénom <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="prenom"
                    placeholder="Entrez le prénom"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    required>
            </div>

            <!-- Âge -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Âge <span class="text-red-500">*</span>
                </label>
                <input 
                    type="number" 
                    name="age"
                    placeholder="Entrez l'âge"
                    min="1"
                    max="120"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    required>
            </div>

            <!-- Ville -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Ville <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="ville"
                    placeholder="Entrez la ville"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    required>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4">
                <button 
                    type="submit"
                    class="flex-1 bg-gradient-to-r from-indigo-600 to-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-blue-700 transition duration-200 shadow-md hover:shadow-lg">
                    ✓ Ajouter l'étudiant
                </button>
                <a 
                    href="index.php"
                    class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition duration-200 text-center">
                    ← Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- Info -->
    <p class="text-center text-gray-600 text-sm mt-6">
        <span class="text-red-500">*</span> Champs obligatoires
    </p>
</div>

</body>
</html>