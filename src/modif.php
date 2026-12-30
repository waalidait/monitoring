<?php
include 'conn.php';

if($_SERVER['REQUEST_METHOD'] ==='POST'){
    $id = $_POST['id_dev'];

    $Query ="SELECT * from Device where id_device = ?";
    $stmt = mysqli_prepare($con,$Query);
    
    mysqli_stmt_bind_param($stmt,'i',$id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
}
?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-10">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-lg border border-slate-200 p-8">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-800">
                Modifier un équipement
            </h2>
            <p class="text-slate-500 mt-2 text-sm">
                Modifiez les informations de votre équipement.
            </p>
        </div>

        <form action="update.php" method="POST" class="space-y-5">

             
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nom de l'équipement
                </label>
                <input type="text" name="name"
                    value="<?php echo htmlspecialchars($row['name']); ?>"
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Numéro de série
                </label>
                <input type="text" name="serie"
                    value="<?php echo htmlspecialchars($row['serie']); ?>"
                    class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    État de l'équipement
                </label>

              
            </div>
            <div>
                <select name="etat" id="">
                    <option value="en ligne" <?php if($row['etat'] =='en ligne') echo 'selected'; ?>>en ligne</option>
                    <option value="hors ligne" <?php if($row['etat'] =='hors ligne') echo 'selected'; ?>>hors ligne</option>
                    <option value="en maintenance" <?php if($row['etat'] =='en maintenance') echo 'selected'; ?>>en maintenance</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-4">

                <button type="submit"
                    class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition duration-200">
                    Modifier
                </button>

                <a href="index.php"
                    class="px-6 py-3 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 font-semibold transition">
                    Annuler
                </a>

            </div>

        </form>
    </div>
</div>
 </body>
 </html>
 
 