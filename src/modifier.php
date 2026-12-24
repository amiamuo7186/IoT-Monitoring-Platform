<?include "data.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty(trim($_POST['nom']))) {
        $_SESSION["erreurNom"] = "Nom est invalide";
        header("Location: creation.php");
    }
    if (empty(trim($_POST['numSerie']))) {

        $_SESSION["erreurNum"] = "Numero de serie est invalide";
        header("Location: creation.php");
        exit();
    }
    $nomM = trim($_POST['nom']);
    $numSerieM = trim($_POST['numSerie']);
   $id_LocationM = trim($_POST['id_Location']);
    $etatM = trim($_POST['etat']);
    $id = $_SESSION['id'];
    $Query4 = "UPDATE Devices d
           SET d.nom = '$nomM',
               d.numSerie = '$numSerieM',
               d.etat = '$etatM',
               d.id_Location = $id_LocationM
           WHERE id = $id ";
    try {
        $result = mysqli_query($con, $Query4);
        header("Location: index.php");
    } catch (Exception $e) {
        $errorMessage = "Erreur de modification : " . $e->getMessage();
    }

    session_unset();
} ?>