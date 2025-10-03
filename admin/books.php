<?php
  include "connection.php";
  include "navbar.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Books</title>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3" style="padding-top:20px;">
        <div class="panel panel-default">
          <div class="panel-heading"><strong>Admin Menu</strong></div>
          <div class="panel-body" style="padding:0;">
            <div class="list-group">
              <a href="add.php" class="list-group-item"><span class="glyphicon glyphicon-plus"></span> Add and Delete Book</a>
              <a href="books.php" class="list-group-item">Refresh List</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <div class="col-md-9" style="padding-top:20px;">
        <h2>List Of Books</h2>
        <?php

          $res=mysqli_query($db,"SELECT * FROM `books` ORDER BY `books`.`name` ASC;");

          echo "<table class='table table-bordered table-hover' >";
            echo "<tr style='background-color: white;'>";
              //Table header
              echo "<th>"; echo "ID"; echo "</th>";
              echo "<th>"; echo "Book-Name";  echo "</th>";
              echo "<th>"; echo "Authors Name";  echo "</th>";
              echo "<th>"; echo "Edition";  echo "</th>";
              echo "<th>"; echo "Status";  echo "</th>";
             /* echo "<th>"; echo "Quantity";  echo "</th>";*/
              echo "<th>"; echo "Department";  echo "</th>";
            echo "</tr>"; 

            while($row=mysqli_fetch_assoc($res))
            {
              echo "<tr>";
              echo "<td>"; echo $row['bid']; echo "</td>";
              echo "<td>"; echo $row['name']; echo "</td>";
              echo "<td>"; echo $row['authors']; echo "</td>";
              echo "<td>"; echo $row['edition']; echo "</td>";
              echo "<td>"; echo $row['status']; echo "</td>";
              /*echo "<td>"; echo $row['quantity']; echo "</td>";*/
              echo "<td>"; echo $row['department']; echo "</td>";

              echo "</tr>";
            }
          echo "</table>"
        ; ?>
      </div>
    </div>
  </div>
</body>
</html>