<?php
 session_start();
 if($_SERVER['REQUEST_METHOD'] ==='POST'){   
     $name = trim($_POST['name']);
     $serie = trim($_POST['serie']);
     $loc=$_POST['id_loct'];
     $etat = $_POST['etat'];

     if(empty($name)){
        $_SESSION["error"]="le nom et obligatoire";
        header('Location:form.php');
        exit();

     }
      if(empty($serie)){
        $_SESSION["error_serie"]="le nom de serie et obligatoire";
        header('Location:form.php');
        exit();
     }
     include 'conn.php';
    
     $Query4="INSERT INTO Device (name,serie,etat,id_loct) VALUES (?,?,?,?)";

    $result4=mysqli_prepare($con,$Query4);
    mysqli_stmt_bind_param($result4,"sssi",$name,$serie,$etat,$loc);
    mysqli_stmt_execute($result4);
 header('Location:index.php');
 }

// $conn = mysqli_connect("database","iot_user","iot_password","iot_platform");
// if(!$conn){
//     echo "error";
// }
 
 

//      $Query ="INSERT INTO Device (name,etat,serie,id_loct ) VALUE('$name','$etat','$serie','$loc')";
//      $result = mysqli_query($conn, $Query);

//     //   if ($result) {
//     //     echo "Appareil ajouté avec succès";
//     // }
// }
 
//  $Query = "SELECT * FROM location";
//  $result = mysqli_query($conn,$Query);
//  $row_lentgh = mysqli_num_rows($result);

 ?>