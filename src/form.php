<?php
session_start();
include 'conn.php';
$Query = "SELECT * from location";
$result = mysqli_query($con, $Query);
$row_lentgh = mysqli_num_rows($result);
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Ajouter un appareil
    </h2>

    <p class="text-gray-500 text-sm mb-6">
        Remplissez les informations de l'appareil.
    </p>

    <form action="save.php" method="POST" class="space-y-5">

        <!-- Nom -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Nom de l'appareil
            </label>
            <?php 
            if(isset($_SESSION["error"])){
               echo '<p class="text-red-500 text-sm mt-2">' . $_SESSION["error"] . '</p>';
            }
            unset($_SESSION["error"])
            ?>

            <input
                type="text"
                name="name"
                placeholder="Ex: Device-A1"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600"
            >
        </div>
      

        <!-- Serie -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Numéro de série
            </label>
              <?php 
            if(isset($_SESSION["error_serie"])){
                echo '<p class="text-red-500 text-sm mt-2">' . $_SESSION["error_serie"] . '</p>';
            }
            unset($_SESSION["error_serie"])
            ?>
            <input
                type="text"
                name="serie"
                placeholder="Ex: SN-1001"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600"
            >
        </div>

        <!-- Etat -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                État
            </label>
            <select
                name="etat"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-green-600"
            >
               <option value="en ligne">En ligne</option>
               <option value="hors ligne">Hors ligne</option>
               <option value="en maintenance">En maintenance</option>
            </select>
        </div>

        <!-- Lieu -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Lieu
            </label>
            <select
                name="id_loct"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-green-600"
            >
                  <?php 
                     for($i = 0;$i<$row_lentgh; $i++ ){
                        $row = mysqli_fetch_assoc($result)
                  ?>
                  <option value="<?echo $row["id_location"];?>"><?echo $row["name"];?></option>
                  <?  };?>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 pt-3">
            <button
                type="reset"
                class="w-1/2 px-4 py-3 rounded-lg border border-gray-300 text-gray-600 font-medium hover:bg-gray-100 transition"
            >
                Annuler
            </button>

            <button
                type="submit"
                name="submit"
                class="w-1/2 px-4 py-3 rounded-lg bg-green-700 text-white font-medium hover:bg-green-800 transition"
            >
                Ajouter
            </button>
        </div>

    </form>
</div>

</body>
</html>
 