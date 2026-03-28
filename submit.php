
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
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

                ?>

                <div class="container mt-5">
    <div class="card shadow">

        <div class="card-header text-center">
            <h3>Student Records</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $sql = "select * from student";
                        $result = mysqli_query($con, $sql); 
                        if ($result->num_rows > 0) {
                            $i = 1;
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>".$i++."</td>
                                        <td>".$row["name"]."</td>
                                        <td>".$row["department"]."</td>
                                        <td>".$row["email"]."</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No data found</td></tr>";
                        } 
                        ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

                <?php
            }
            else{
                echo "Not Inserted";
            }

    }
?>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>