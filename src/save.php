<? include "data.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valide = true;
    if (empty(trim($_POST['nom']))) {
        $_SESSION["erreurNom"] = "Nom est invalide";
        $valide = false;
    }
    if (empty(trim($_POST['numSerie']))) {

        $_SESSION["erreurNum"] = "Numero de serie est invalide";
        $valide = false;

    }
     $nom = trim($_POST['nom']);
    $_SESSION["nom"] = $nom;
    $numSerie = trim($_POST['numSerie']);
    $_SESSION["numSerie"] = $numSerie;
    $id_Location = trim($_POST['id_Location']);
    $_SESSION["id_location"] = $id_Location;
    $etat = trim($_POST['etat']);
    $_SESSION["etat"] = $etat;

    if (!$valide) {
        header("Location: creation.php");

        exit();
    }

    $Query4 = "INSERT INTO Devices (numSerie, nom, etat, id_Location) VALUES (?,?,?,?)";

    $result4 = mysqli_prepare($con, $Query4);
    mysqli_stmt_bind_param($result4, "sssi", $numSerie, $nom, $etat, $id_Location);
    try {
        mysqli_stmt_execute($result4);
        session_unset();
        header("Location: index.php");
         
        ;
    } catch (Exception $e) {
        $errorMessage = "Erreur d'ajout:Numero de serie deja existe  ";
        ?>,
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>enregitrer un équipement</title>
            <script src="https://cdn.tailwindcss.com"></script>
        </head>

        <body class="bg-slate-100 min-h-screen flex items-center justify-center p-6"></body>
        <div class="min-h-screen flex items-center justify-center bg-slate-100 p-6">

            <div class="bg-white max-w-md w-full rounded-2xl shadow-lg p-8 text-center">
                <div class="mx-auto flex items-center justify-center
                    w-16 h-16 rounded-full bg-red-100 mb-5">

                    <span class="text-red-600 text-3xl font-bold">!</span>

                </div>
                <h2 class="text-2xl font-bold text-slate-800 mb-3">
                    Échec de l'ajout
                </h2>
                <p class="text-red-600 bg-red-50 border border-red-200
                  rounded-lg p-4 text-sm mb-6">
                    <?= htmlspecialchars($errorMessage) ?>
                </p>
                <a href="creation.php" class="inline-block w-full bg-blue-600 hover:bg-blue-700
                  text-white font-semibold py-3 px-5 rounded-lg
                  transition duration-200">
                    ← Retour au formulaire
                </a>

            </div>

        </div>
        </body>

        </html>
    <? }
} ?>