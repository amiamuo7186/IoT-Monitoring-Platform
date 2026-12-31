<?
require_once('data.php');

if(isset($_GET["next_question"])){
    $idNext=$_GET["next_question"];
    $Query = "SELECT * FROM  questions WHERE id= '$idNext' ";
}
else{
$Query = "SELECT * FROM  questions LIMIT 1";}
$result = mysqli_query($conx, $Query);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questions and Answers</title>
</head>

<body>
    <main>
        <section>
            <h3>Dashbord</h3>
             <? $querystat="SELECT q.text , a.COUNT(*) AS total FROM questions q 
             INNER JOIN answers a ON (a.question_id = q.id) GROUP BY q.id";
             echo $querystat;
             $resultstat= mysqli_query($conx, $querystat);
             var_dump($resultstat);
             $datastat = mysqli_fetch_all( $resultstat, MYSQLI_ASSOC);
             var_dump($datastat);

             ?>
        </section>
        <ul>
            <? foreach ($data as $row) {
                $id = $row["id"];
                ?>
                <li><?= $row["text"] ?></li>
                <? $Query1 = "SELECT text FROM answers WHERE answers.question_id =$id ";
                $resultAns = mysqli_query($conx, $Query1);
                $dataAns = mysqli_fetch_all($resultAns, MYSQLI_ASSOC); ?>
                <ul>
                    <? foreach ($dataAns as $rowAns) { ?>

                        <li><?= $rowAns["text"] ?></li>
                    <? }

                    ?>
                    </ul>
               
            </ul>
            <form action="index.php" method="GET">
                <input type="hidden" name="next_question" value=<?=$row['next_question']?>/>
                <button type="submit">Next</button>
                 
            </form>
             <? } ?>
    </main>
</body>

</html>