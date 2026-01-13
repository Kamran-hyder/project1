<!DOCTYPE html>
<html lang="en">
<head>
  <title>kamran</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container">
 <h2 class="text-center text-danger">Employee Info</h2> <br>  
  <table class="table table-dark">
    <thead>
      <tr>
        <th>Employeee_id</th>
        <th>Employee_name</th>
        <th>Employee_Lastname</th>
        <th>Employee_countryname</th>

       
      </tr>
    </thead>
    <tbody>
        <?php
        include('dbcon.php');
        $qry = "select * from employee";
        $res = mysqli_query($conn, $qry);
        while($row= mysqli_fetch_array($res))
        { 
        ?>

      <tr>
        <td><?php echo $row['ID']; ?></td>
        <td><?php echo $row['First name']; ?></td>
        <td><?php echo $row['Last name']; ?></td>
        <td><?php echo $row['Country_name']; ?></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
