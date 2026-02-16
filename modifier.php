<?php
require 'config.php';

// Vérifier si l'id existe
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Récupérer les données de l'étudiant
$sql = "SELECT * FROM etudiants WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

// Si l'étudiant n'existe pas
if (!$etudiant) {
    header("Location: index.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $ville = $_POST['ville'];

    $updateSql = "UPDATE etudiants 
                  SET nom = :nom, prenom = :prenom, age = :age, ville = :ville 
                  WHERE id = :id";

    $updateStmt = $pdo->prepare($updateSql);
    $updateStmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':age' => $age,
        ':ville' => $ville,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-lg">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Modifier l'étudiant
    </h2>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Nom</label>
            <input type="text" name="nom" required
                   value="<?= htmlspecialchars($etudiant['nom']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Prénom</label>
            <input type="text" name="prenom" required
                   value="<?= htmlspecialchars($etudiant['prenom']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Âge</label>
            <input type="number" name="age" required min="1"
                   value="<?= $etudiant['age'] ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Ville</label>
            <input type="text" name="ville" required
                   value="<?= htmlspecialchars($etudiant['ville']) ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <div class="flex justify-between mt-6">
            <a href="index.php"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Annuler
            </a>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                Mettre à jour
            </button>
        </div>
    </form>
</div>

</body>
</html>
