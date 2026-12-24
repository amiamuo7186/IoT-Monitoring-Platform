<?php include "data.php";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $id=$_POST["id"];
    echo $id;
}
$Query="DELETE FROM  Devices d WHERE d.id=$id";
$result=mysqli_query($con,$Query);
var_dump($result);

?>