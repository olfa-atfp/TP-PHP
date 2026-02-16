<?php
require 'config.php';

// Récupérer les infos de l'étudiant avant suppression
$id = $_GET['id'] ?? null;//?? null : si id nexiste pas $id vaut null
//si aucun id n'est fourni on redirige vers index.php
if (!$id) {
    header("Location: index.php");
    exit;
}

// Récupérer les données de l'étudiant
$sql = "SELECT * FROM etudiants WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();//retourne une seule ligne

if (!$etudiant) {
    header("Location: index.php");
    exit;
}

// Suppression confirmée
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM etudiants WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-red-50 to-orange-100 min-h-screen py-12 flex items-center justify-center">

<div class="max-w-md w-full mx-auto px-4">
    <!-- Card de confirmation -->
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        
        <!-- Icône d'alerte -->
        <div class="flex justify-center mb-6">
            <div class="bg-red-100 rounded-full p-4">
                <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        <!-- Titre -->
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">
            Confirmer la suppression
        </h2>
        <p class="text-gray-600 text-center mb-6">
            Cette action est irréversible
        </p>

        <!-- Informations de l'étudiant -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Étudiant à supprimer :</h3>
            <div class="space-y-2">
                <p class="text-gray-800">
                    <span class="font-medium">Nom :</span> 
                    <?= htmlspecialchars($etudiant['nom']) ?>
                </p>
                <p class="text-gray-800">
                    <span class="font-medium">Prénom :</span> 
                    <?= htmlspecialchars($etudiant['prenom']) ?>
                </p>
                <p class="text-gray-800">
                    <span class="font-medium">Âge :</span> 
                    <?= $etudiant['age'] ?> ans
                </p>
                <p class="text-gray-800">
                    <span class="font-medium">Ville :</span> 
                    <?= htmlspecialchars($etudiant['ville']) ?>
                </p>
            </div>
        </div>

        <!-- Formulaire de confirmation -->
        <form method="POST" class="space-y-4">
            <button 
                type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-md hover:shadow-lg">
                🗑️ Oui, supprimer définitivement
            </button>
            
            <a 
                href="index.php"
                class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition duration-200 text-center">
                ← Non, annuler
            </a>
        </form>

    </div>

    <!-- Message d'info -->
    <p class="text-center text-gray-600 text-sm mt-6">
        💡 Vous pouvez annuler en cliquant sur le bouton "Annuler"
    </p>
</div>

</body>
</html>