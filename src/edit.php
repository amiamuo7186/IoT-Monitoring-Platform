<?php include "data.php";
// include "modifier.php";
$Query = "SELECT  id, nom  FROM Locations";
$result = mysqli_query($con, $Query);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id= $_POST['id'];
    echo($id);
    $Query = "SELECT * FROM Devices d WHERE d.id=$id;";
    $result = mysqli_query($con, $Query);
    $row = mysqli_fetch_assoc($result);
// $Query = " UPDATE DEVICES
// SET nom = $nomM,
// SET numSerie=$numSerieM,
// SET etat=$etatM,
// SET  id_Location=$id_LocationM 
// WHERE id = $id;";
// $result = mysqli_query($con, $Query);
//     try {
//         $result;
//         header("Location: index.php");
//         ;
//     } catch (Exception $e) {
//         $errorMessage = "Erreur de modification : " . $e->getMessage();
//     }

} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8">
        <div class="mb-8">
            <a href="index.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                ← Retour au dashboard
            </a>

            <h1 class="text-2xl font-bold text-slate-800 mt-4">
                Modifier un équipement
            </h1>

            <p class="text-slate-500 text-sm mt-2">
                modifier les information d'un équipement.
            </p>
        </div>
        <form action="modifier.php" method="POST" class="space-y-5">

            <div>
                <label for="numSerie" class="block text-sm font-semibold text-slate-700 mb-2">
                    Numéro de série
                </label>

                <input type="text" id="numSerie" name="numSerie" placeholder="Ex : DEV-001" required
                    value=" <? echo $row["numSerie"]; ?>"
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
                    value=" <? echo $row["nom"]; ?>"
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

                <select id="etat" name="etat" value=" <? echo $row["etat"]; ?> " required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white">

                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                    <option value="en maintenance">En maintenance</option>
                </select>

            </div>

            <div>

                <label for="id_Location" class="block text-sm font-semibold text-slate-700 mb-2">
                    L'emplacement
                </label>

                <select id="id_Location" name="id_Location" required value="<? echo $row["id_Location"]; ?>"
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
                    Modifier
                </button>

            </div>

        </form>
</body>

</html>