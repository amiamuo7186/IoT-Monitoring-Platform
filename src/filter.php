<? include "data.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (empty(trim($_GET['search'])) && empty(trim($_GET['etat']))) {
        header("Location: index.php");
        exit();
    }
    $chercher = trim($_GET['search']);
    $etatfiltre = trim($_GET['etat']);
    $Query = "SELECT * FROM Devices d
WHERE d.nom LIKE '%$chercher%' AND d.etat='$etatfiltre' ";
    if (empty(trim($_GET['etat']))) {
        $etatfiltre = " ";
        $Query = "SELECT * FROM Devices d
WHERE d.nom LIKE '%$chercher%'";
    }
    $result = mysqli_query($con, $Query);

} ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Monitoring Platform filtrage </title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">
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


                        $row = mysqli_fetch_assoc($result);
                        ?>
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
                                <? echo $row["id_Location"]; ?>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <form action="edit.php" method="GET" class="inline">
                                    <input type="hidden" name="id" value="<?= $row["id"] ?>">

                                    <input type="submit" value="Modifier"
                                        class="text-blue-600 hover:underline mr-3 cursor-pointer bg-transparent border-0">
                                </form>

                                <form action="delete.php" method="POST" class="inline">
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

    </main>
    </div>


</body>

</html>