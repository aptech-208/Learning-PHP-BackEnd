
<?php
  $conn = mysqli_connect("localhost", "root", "", "shop");
  $result = mysqli_query($conn, "SELECT * FROM products");
  $api = [];
  while ($row = mysqli_fetch_row($result)) {
    $api[] = [$row[1], $row[2], $row[3], $row[4], $row[5]];
  }
  mysqli_close($conn);
?>