<? 
try{
    $conx=mysqli_connect('database','iot_user','iot_password','iot_platform');

}catch(Exception $e){
    echo "probleme de conexion";
}
?>