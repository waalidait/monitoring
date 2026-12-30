<?php
include 'conn.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name =$_POST['name'];
    $serie =$_POST['serie'];
    $etat=$_POST['etat'];

    $query ="UPDATE Device set name=?,serie=?,etat=?";
    $result= mysqli_prepare($con,$query);
    
}