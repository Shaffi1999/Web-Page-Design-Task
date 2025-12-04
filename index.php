<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <div class="container mt-5 d-flex justify-content-center">
    <form action="" method="post" class="p-4 border rounded shadow w-50 bg-light">
        <label for="" class="form-label fw-bold">Enter Employee Id:</label>
        <input type="text" name="id" class="form-control mb-3">
        <div class="container d-flex inline">
        <button type="submit" name="submit" class="btn btn-primary " style="margin:auto; display:block;">Get Details</button>
        <a href="#"></a><button type="submit" name="submit" class="btn btn-info " style="margin:auto; display:block;">Refresh</button></a>
        </div>
    </form>
</div>

</body>
</html>


<?php

include 'connection.php';

if(isset($_POST['submit'])){

    $Emp_Id = $_POST['id'];

    // First check if employee exists
    $sql1 = "SELECT * FROM Employee WHERE Employee_Id='$Emp_Id'";
    $result1 = $conn->query($sql1);

    if ($result1->num_rows > 0) {

        $sql2 = "SELECT 
                    e.Employee_Id,
                    e.Employee_Name,
                    e.Employee_Designation,
                    d.Department_Name 
                 FROM Employee e 
                 JOIN Department d 
                    ON e.Department_Id = d.Department_Id 
                 WHERE e.Employee_Id='$Emp_Id'";

        $result2 = $conn->query($sql2);

        if ($result2->num_rows > 0) {

            $row = $result2->fetch_assoc();

            echo "<div class='container mt-4'>";
            echo "<table class='table table-striped table-bordered'>";
            echo "<tr class='table-dark'>
                    <th>Employee_Id</th>
                    <th>Employee_Name</th>
                    <th>Employee_Designation</th>
                    <th>Department_Name</th>
                  </tr>";

            echo "<tr>";
            echo "<td>".$row['Employee_Id']."</td>";
            echo "<td>".$row['Employee_Name']."</td>";
            echo "<td>".$row['Employee_Designation']."</td>";
            echo "<td>".$row['Department_Name']."</td>";
            echo "</tr>";

            echo "</table>";
            echo "</div>";

            

        } else {
            echo "<script>alert('Employee exists but NO department found');</script>";
        }

    } else {
        echo "<script>alert('No Record Exists With Employee Id: $Emp_Id');</script>";
    }
}

?>
