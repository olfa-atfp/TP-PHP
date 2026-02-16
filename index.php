<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-8">
    
<?php
require 'config.php';
$etudiants = $pdo->query("SELECT * FROM etudiants");
?>

<div class="container mx-auto px-4 max-w-6xl">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Gestion des Étudiants</h1>
                <p class="text-gray-600 mt-1">Liste complète des étudiants inscrits</p>
            </div>
            <a href="ajouter.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-md hover:shadow-lg">
                + Ajouter un étudiant
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold">ID</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Nom</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Prénom</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Âge</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Ville</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach($etudiants as $etudiant): ?>
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?= $etudiant['id'] ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($etudiant['nom']) ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($etudiant['prenom']) ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?= $etudiant['age'] ?> ans</td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($etudiant['ville']) ?></td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="modifier.php?id=<?= $etudiant['id'] ?>" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                                Modifier
                            </a>
                            <a href="supprimer.php?id=<?= $etudiant['id'] ?>" 
                               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                Supprimer
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer Stats -->
    <div class="mt-6 bg-white rounded-lg shadow-lg p-4 text-center">
        <p class="text-gray-600">Total : <span class="font-bold text-indigo-600"><?= $etudiants->rowCount() ?></span> étudiant(s)</p>
    </div>
</div>

</body>
</html>