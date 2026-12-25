<?php include "data.php";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $id=$_POST["id"];
}
$Query="DELETE FROM  Devices d WHERE d.id=$id";
try{
$result=mysqli_query($con,$Query);
header("Location:index.php");
}catch(Exception $e){
     $errorMessage = "Erreur de supression : " . $e->getMessage();
}


?>