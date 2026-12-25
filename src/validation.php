<?session_start(); 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id=$_POST["id"];
    $_SESSION["id"]=$id;
}?>
<!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>valiser la supression </title>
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
                    voulez vous le suprimer ?
                </h2>
                
                <a href="delete.php" class="inline-block  bg-blue-600 hover:bg-blue-700
                  text-white font-semibold py-3 px-5 rounded-lg
                  transition duration-200">
                    Oui 
                </a>
                    <a href="index.php" class="inline-block bg-blue-600 hover:bg-blue-700
                  text-white font-semibold py-3 px-5 rounded-lg
                  transition duration-200">
                   Non
                </a>


            </div>

        </div>
        </body>

        </html>
    