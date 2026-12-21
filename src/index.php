<? 
include "data.php";
$Query = "SELECT * FROM Devices";
$result = mysqli_query($con, $Query);

var_dump($result);

/*
$row = [
    "dev_id" => "1",
    "nom" => "Device1" 
    "serial_nmero" => "SN001" ,
    "etat" => "En ligne",
    "loc_id"=> "1" 
]

*/
              $row = mysqli_fetch_assoc($result);

              var_dump($row);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</head>
<body>
  
    <div class="container"> 
        <ul> 
</ul>
</div>


</body>
</html>
