<? include "data.php";
include "edit.php";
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
        $Query = " UPDATE DEVICES
SET nom = $nomM,
SET numSerie=$numSerieM,
SET etat=$etatM,
SET  id_Location=$id_LocationM 
WHERE id = $id;";
$result = mysqli_query($con, $Query);
    try {
        $result;
        header("Location: index.php");
        ;
    } catch (Exception $e) {
        $errorMessage = "Erreur de modification : " . $e->getMessage();
    }
    } ?>