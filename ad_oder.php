<?php
include('db.php');
$sql = "select * from orders";
$get =mysqli_query($db,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Order Page</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff7f0;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #d35400;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 30px;
    }

    th, td {
      border: 1px solid #e0c4a8;
      padding: 12px;
      text-align: left;
    }

    th {
      background-color: #f5d6b4;
      color: #5a2e0d;
    }

    tr:nth-child(even) {
      background-color: #fff2e0;
    }

    tr:hover {
      background-color: #ffe6cc;
    }

    .back-button {
      margin-top: 30px;
      display: flex;
      justify-content: left;
    }

    .back-button button {
      padding: 10px 20px;
      background-color: #d35400;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    .back-button button:hover {
      background-color: #a84300;
    }
  </style>
</head>
<body>
<div class="back-button">
    <button onclick="history.back()">← Back</button>
  </div>
  <h1>Admin Order Page</h1>

  <table>
    <thead>
    <tr>
        <th>oder id</th>
        <th>Client Name</th>
        <th>Address</th>
        <th>Mobile</th>
        <th>product image</th>
        <th>Original Price</th>
        <th>Order Name</th>
        <th>qun</th>
        <th>Final Prin['ce</th>
        <th>delete</th>
        <th>payment</th>
        <th>Status</th>
      </tr>
        <?php
         while($n = mysqli_fetch_array($get))
         {
          $count = $n['p_id'];
          $numb = "select * from product where p_id = '$count'";
          $store = mysqli_query($db,$numb);
            ?>
            <td><?php echo $n['o_id'];?></td>
            <td><?php echo $n['cfname'];?><br><?php echo $n['clname'];?></td>
            <td><?php echo $n['capartment'];?><br><?php echo $n['caddress'];?><?php echo $n['ccity'];?><?php echo $n['cpost'];?><td>
            <td><?php echo $n['cmob']; ?></td>
            <td><img src="upload/<?php echo $store['img'];?>" alt=""></td>
            <td></td>
            <td></td>
            <?php
         }
        ?>
      
    </thead>
    <tbody>
    </tbody>
  </table>



</body>
</html>
