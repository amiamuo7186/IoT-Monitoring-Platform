<? include "data.php";
session_start();

if(isset($_GET['search']) &&  isset(($_GET['etat']))){
$_SESSION["search"]=$_GET['search'];
$_SESSION["etat"]=($_GET['etat']);
$chercher = trim($_GET['search']);
$etatfiltre = trim($_GET['etat']);
$Query = "SELECT d.nom, d.id,d.numSerie,d.etat,l.nom  AS lieu FROM Devices d
INNER JOIN Locations l
ON (l.id=d.id_Location)
WHERE d.nom LIKE '%$chercher%' AND d.etat='$etatfiltre' ";
    if (empty(trim($_GET['etat']))) {
        $etatfiltre = " ";
        $Query = "SELECT d.nom, d.id,d.numSerie,d.etat,l.nom  AS lieu FROM Devices d
INNER JOIN Locations l
ON (l.id=d.id_Location)
WHERE d.nom LIKE '%$chercher%'";
    }
} else {
    $Query = "SELECT d.nom, d.id,d.numSerie,d.etat,l.nom  AS lieu FROM Devices d
INNER JOIN Locations l
ON (l.id=d.id_Location)
";
   
}

$result = mysqli_query($con, $Query);
$Query1 = "SELECT COUNT(*) FROM Devices WHERE etat='actif'";
$result1 = mysqli_query($con, $Query1);
$row1 = mysqli_fetch_assoc($result1);


$Query2 = "SELECT COUNT(*) FROM Devices WHERE etat='inactif'";
$result2 = mysqli_query($con, $Query2);
$row2 = mysqli_fetch_assoc($result2);

$Query3 = "SELECT COUNT(*) FROM Devices WHERE etat='en maintenance'";
$result3 = mysqli_query($con, $Query3);
$row3 = mysqli_fetch_assoc($result3);
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Monitoring Platform</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <!-- <aside class="w-64 bg-slate-900 text-white p-6 hidden md:block">
        <h1 class="text-2xl font-bold mb-10 text-center">
            IoT Monitor
        </h1>

        <nav class="space-y-3">
            <a href="index.php" class="block bg-blue-600 p-3 rounded-lg">
                Dashboard
            </a>

            <a href="devices/index.php" class="block p-3 rounded-lg hover:bg-slate-700">
                Équipements
            </a>

            <a href="#" class="block p-3 rounded-lg hover:bg-slate-700">
                Lieux
            </a>

            <a href="#" class="block p-3 rounded-lg hover:bg-slate-700">
                Capteurs
            </a>

            <a href="#" class="block p-3 rounded-lg hover:bg-slate-700">
                Mesures
            </a>
        </nav>
    </aside> -->

        <main class="flex-1 p-6 md:p-10">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">
                        Dashboard
                    </h2>
                    <p class="text-slate-500 mt-1">
                        Bienvenue dans votre plateforme IoT
                    </p>
                </div>


            </header>

            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Total équipements</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2"><? echo $result->num_rows ?></h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">En ligne</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2"><? echo $row1["COUNT(*)"] ?></h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Hors ligne</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-2"><? echo $row2["COUNT(*)"] ?></h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Maintenance</p>
                    <h3 class="text-3xl font-bold text-amber-500 mt-2"><? echo $row3["COUNT(*)"] ?></h3>
                </div>

            </section>

            <!-- Devices Table -->
            <section class="bg-white rounded-xl shadow-sm p-6">

                <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">
                    <h3 class="text-xl font-bold text-slate-800">
                        Liste des équipements
                    </h3>

                    <a href="creation.php"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-center">
                        + Ajouter un équipement
                    </a>
                </div>

                <!-- Search and Filter -->
                <form method="GET" action="index.php" class="flex flex-col sm:flex-row gap-3 mb-6">

                    <input type="text" name="search" placeholder="Rechercher un équipement..."  value= "<? echo($_SESSION["search"] ?? '') ;
                    unset($_SESSION["search"]);?>"
                        class="border border-slate-300 rounded-lg px-4 py-2 w-full sm:w-72 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <select name="etat" class="border border-slate-300 rounded-lg px-4 py-2">
                       <option value="">Tous les etats </option>
                    <? if ($_SESSION["etat"] == "actif") { ?>
                        <option value="actif" selected>Actif</option>
                    <? }
                    else { ?>
                        <option value="actif" >Actif</option>
                    <? } ?>
                    <? if ($_SESSION["etat"] == "en maintenance") { ?>
                        <option value="en maintenance" selected>En maintenance</option>
                    <? } 
                    else { ?>
                        <option value="en maintenance" >en maintenance</option>
                    <? } ?>
                    <? if ($_SESSION["etat"] == "inactif") { ?>
                        <option value="inactif" selected>Inactif</option>
                    <? } 
                    else { ?>
                        <option value="inactif" >inactif</option>
                    <? } ?>
                    </select>
<? unset($_SESSION["etat"])?>
                    <button type="submit" class="bg-slate-800 text-white px-5 py-2 rounded-lg hover:bg-slate-700">
                        Filtrer
                    </button>
                </form>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="p-4">Nom</th>
                                <th class="p-4">Numéro de série</th>
                                <th class="p-4">État</th>
                                <th class="p-4">Lieu</th>
                                <th class="p-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                              <? if ($result->num_rows == 0) {
                        ?>

                        <tr>
                            <td colspan="5" class="p-8 text-center">
                                <div
                                    class="flex flex-col items-center justify-center bg-red-50 border border-red-200 rounded-xl p-6">

                                    <span class="text-red-500 text-3xl mb-2">!</span>

                                    <p class="text-red-700 font-semibold text-lg">
                                        Aucun résultat trouvé !
                                    </p>

                                    <p class="text-red-500 text-sm mt-1">
                                        Aucune donnée disponible pour le moment.
                                    </p>

                                </div>
                            </td>
                        </tr>

                        <?
                    }
                             for ($i = 0; $i < $result->num_rows; $i++) {


                                $row = mysqli_fetch_assoc($result); ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="p-4 font-medium text-slate-800">
                                        <? echo $row["nom"]; ?>

                                    </td>

                                    <td class="p-4 text-slate-600">
                                        <? echo $row["numSerie"]; ?>
                                    </td>

                                    <td class="p-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-medium <?= $statusClass ?>">
                                            <? echo $row["etat"]; ?>
                                        </span>
                                    </td>

                                    <td class="p-4 text-slate-600">
                                        <? echo $row["lieu"]; ?>
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        <form action="edit.php" method="GET" class="inline">
                                            <input type="hidden" name="id" value="<?= $row["id"] ?>">

                                            <input type="submit" value="Modifier"
                                                class="text-blue-600 hover:underline mr-3 cursor-pointer bg-transparent border-0">
                                        </form>

                                        <form action="validation.php" method="POST" class="inline">
                                            <input type="hidden" name="id" value=" <?= $row["id"] ?>">

                                            <input type="submit" value="Supprimer"
                                                class="text-red-600 hover:underline mr-3 cursor-pointer bg-transparent border-0">
                                        </form>


                                    </td>
                                </tr>

                            <? } ?>

                        </tbody>
                    </table>
                </div>

            </section>

        </main>
    </div>


</body>

</html>