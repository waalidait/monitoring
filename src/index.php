<? 
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}

$Query = "SELECT count(*) from Device";
$result = mysqli_query($con, $Query);
$row = mysqli_fetch_assoc($result);
$total = $row["count(*)"];

$Query = "SELECT COUNT(*) FROM Device WHERE etat = 'en ligne'";
$result = mysqli_query($con, $Query);
$row = mysqli_fetch_assoc($result);
$online = $row["COUNT(*)"];
echo $online;


$Query = "SELECT COUNT(*) FROM Device WHERE etat = 'hors ligne'";
$result = mysqli_query($con, $Query);
$row = mysqli_fetch_assoc($result);
$hors_ligne = $row["COUNT(*)"];

 $Query ="SELECT 
 Device.name AS dev_name,
 Device.id_device,
 Device.etat,
 Device.serie,
 location.name AS loc_name
     FROM Device inner join location ON location.id_location = Device.id_loct";
 $result = mysqli_query($con,$Query); 
 ?>

//var_dump($result);

 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Platform - Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-blue-700">
                IoT Platform
            </h1>

            <nav class="flex items-center gap-8">
                <a href="#" class="text-blue-700 font-semibold border-b-2 border-blue-700 pb-1">
                    Tableau de bord
                </a>

                <a href="#" class="text-slate-500 hover:text-blue-700 transition">
                    Équipements
                </a>
                 <a href="form.php" class="text-slate-500 hover:text-blue-700 transition">
                    ajouter
                </a>
            </nav>

        </div>
    </header>

    <!-- Main -->
    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800">
                Tableau de bord
            </h2>

            <p class="text-slate-500 mt-2">
                Bienvenue sur votre plateforme de gestion IoT.
            </p>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Total -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500 font-medium">
                    Total équipements
                </p>

                <h3 class="text-3xl font-bold text-slate-800 mt-3">
                    <?php echo $total ?>
                </h3>

                <p class="text-blue-600 text-sm mt-2">
                    Tous les équipements
                </p>
            </div>

            <!-- Online -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500 font-medium">
                    Équipements en ligne
                </p>

                <h3 class="text-3xl font-bold text-green-600 mt-3">
                   <?php echo $online?>
                </h3>

                <p class="text-green-600 text-sm mt-2">
                    Équipements actifs
                </p>
            </div>

            <!-- Offline -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500 font-medium">
                    Équipements hors ligne
                </p>

                <h3 class="text-3xl font-bold text-red-500 mt-3">
                   <?php echo $hors_ligne?>
                </h3>

                <p class="text-red-500 text-sm mt-2">
                    Équipements inactifs
                </p>
            </div>

        </div>

        <!-- Devices Table -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 mt-10 overflow-hidden">

            <div class="p-6 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">
                    Équipements récents
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Liste des derniers équipements enregistrés.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                  
                    <thead class="bg-slate-50 text-slate-500 text-sm">
                        <tr>
                            <th class="px-6 py-4">Nom</th>
                            <th class="px-6 py-4">Numéro de série</th>
                            <th class="px-6 py-4">État</th>
                            <th class="px-6 py-4">lieu</th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                     <?php while($row = mysqli_fetch_assoc($result)){?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-800"><?php echo $row['dev_name']?></td>
                            <td class="px-6 py-4 text-slate-500"><?php echo $row['serie']?></td>
                            <td class="px-6 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                     <?php echo $row['etat']?>
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800"><?php echo $row['loc_name']?> 
                            <td> 

                           <form action="delete.php"  method="POST">
                             <input type="hidden" name="id_dev" value="<?php echo $row['id_device']?>">
                             <button  type="submit" >suprimer</button>
                           </form>
                           </td>

                           <td>
                            <form action="modif.php" method="POST">
                             <input type="hidden" name="id_dev" value="<?php echo $row['id_device']?>">
                             <button  type="submit" >modification</button>
                            </form>
                           </td>
                        </tr>  
 
                        <?php  }?>
                    </tbody>

                </table>
            </div>
        </div>

    </main>

</body>
</html>
