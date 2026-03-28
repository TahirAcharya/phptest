<?php
 $host="localhost";        //Dynamicall typed
 $user="root";
 $password="";
 $database="";

    $con = mysqli_connect($host,$user,$password,$database);

    if(!$con)
        {
            echo " Not connected";
        }


?>