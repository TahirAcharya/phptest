
<?php
include "connection.php";

if($con)
    {

        echo "<h1>Database CRUD's</h1>";
        
        // $name="Rohit";
        // $department="AI & ML";
        // $email="rohit@acharya.ac.in";     ctrl + /
 
        $name=$_POST['name'];
        $department=$_POST['department'];
        $email=$_POST['email'];


        $sql = "insert into student values(NULL,'$name','$department','$email') ";

        $Res=mysqli_query($con,$sql);

        if ($Res)
            {
                echo "Inserted Successfully";
            }
            else{
                echo "Not Inserted";
            }

    }
?>