<?php include "data.php";
$Query = "SELECT  id, nom  FROM Locations";
$result = mysqli_query($con, $Query);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un équipement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8">
        <div class="mb-8">
            <a href="index.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                ← Retour au dashboard
            </a>

            <h1 class="text-2xl font-bold text-slate-800 mt-4">
                Ajouter un équipement
            </h1>

            <p class="text-slate-500 text-sm mt-2">
                Remplissez les informations pour ajouter un nouvel équipement.
            </p>
        </div>

        <form action="save.php" method="POST" class="space-y-5">

            <div>
                <label for="numSerie" class="block text-sm font-semibold text-slate-700 mb-2">
                    Numéro de série
                </label>

                <input type="text" id="numSerie" name="numSerie" placeholder="Ex : DEV-001" required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <? if (isset($_SESSION["erreurNum"])) { ?>
                    <span class="block text-red-500 text-sm mt-1">
                        <? echo (htmlspecialchars($_SESSION["erreurNum"]));
                        unset($_SESSION['erreurNum']); ?>
                    </span>
                <? } ?>
            </div>

            <div>
                <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nom de l'équipement
                </label>

                <input type="text" id="nom" name="nom" placeholder="Ex : Station météo" required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <? if (isset($_SESSION["erreurNom"])) { ?>
                    <span class="block text-red-500 text-sm mt-1">
                        <? echo (htmlspecialchars($_SESSION["erreurNom"]));
                        unset($_SESSION['erreurNom']); ?>
                    </span>
                <? } ?>
            </div>

            <div>

                <label for="etat" class="block text-sm font-semibold text-slate-700 mb-2">
                    État
                </label>

                <select id="etat" name="etat" required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">
                    <option value="">Sélectionner un état</option>
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                    <option value="en maintenance">En maintenance</option>
                </select>

            </div>

            <div>

                <label for="id_Location" class="block text-sm font-semibold text-slate-700 mb-2">
                    L'emplacement
                </label>

                <select id="id_Location" name="id_Location" required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">
                    <option value="">Sélectionner un état</option>
                    <? foreach ($data as $row) { ?>
                        <option value="<? echo $row["id"]; ?>"> <? echo $row["nom"] ?> </option>
                    <? } ?>
                </select>

            </div>

            <div class="flex items-center gap-3 pt-4">

                <a href="index.php"
                    class="flex-1 text-center px-5 py-3 rounded-lg border border-slate-300 text-slate-600 font-semibold hover:bg-slate-100 transition">
                    Annuler
                </a>

                <button type="submit"
                    class="flex-1 px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition shadow-md">
                    + Ajouter
                </button>

            </div>

        </form>
    </div>

</body>

</html>