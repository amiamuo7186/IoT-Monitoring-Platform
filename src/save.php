<?include "data.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
      
    if( empty(trim($_POST['nom'])) ){
      $_SESSION["erreurNom"]="Nom est invalide";
      header("Location: creation.php");
      exit();
    }
     if( empty(trim($_POST['numSerie'])) ){
     
       $_SESSION["erreurNum"]="Numero de serie est invalide";
      header("Location: creation.php");
      exit();
    }
     $nom = trim($_POST['nom']);
    //  echo($nom);
     $numSerie =trim($_POST['numSerie']);
    //  echo($numSerie);
     $id_Location =trim($_POST['id_Location']);
    //  echo($id_Location);
     $etat= trim($_POST['etat']);
    //  echo($etat);
     $Query4="INSERT INTO Devices (numSerie, nom, etat, id_Location) VALUES (?,?,?,?)";

    $result4=mysqli_prepare($con,$Query4);
    mysqli_stmt_bind_param($result4,"sssi",$numSerie,$nom,$etat,$id_Location);
    mysqli_stmt_execute($result4);
   
    header("Location: index.php");

    // var_dump($result4);
}