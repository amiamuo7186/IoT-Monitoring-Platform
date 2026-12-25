<?php include "data.php";
session_start();
$id=$_SESSION["id"];
unset($_SESSION["id"]);
$Query="DELETE FROM  Devices d WHERE d.id=$id";
try{
    
$result=mysqli_query($con,$Query);
header("Location:index.php");
}catch(Exception $e){
     $errorMessage = "Erreur de supression : " . $e->getMessage();
}
?>