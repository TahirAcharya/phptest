<?php
 $host="localhost";        //Dynamicall typed
 $user="root";
 $password="";
 $database="testing";

    $con = mysqli_connect($host,$user,$password,$database);

    if(!$con)
        {
            echo " Not connected";
        }
        


?>