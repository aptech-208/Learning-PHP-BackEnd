
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: sans-serif; padding: 2rem; background: #f5f5f5; }
    h2 { margin-bottom: 1rem; font-size: 18px; }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid #e0e0e0;
    }
    thead tr { background: #f0f0f0; }
    th {
      padding: 10px 16px;
      text-align: left;
      font-size: 13px;
      color: #666;
      border-bottom: 1px solid #e0e0e0;
    }
    td {
      padding: 10px 16px;
      border-bottom: 1px solid #e0e0e0;
      font-size: 14px;
    }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #fafafa; }

    .pass {
      font-family: monospace;
      letter-spacing: 2px;
      color: #999;
    }
  </style>

<?php
    $name = "John Doe";
    $email = "john@example.com";
    $password = "secret123";

    //Echo $name . "<br>" . $email . "<br>" . $password;
?>

  <h2>Users</h2>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td><?php echo $name; ?></td>
        <td><?php echo $email; ?></td>
        <td><div class="pass"><?php echo $password; ?></div></td>
      </tr>
    </tbody>
  </table>
