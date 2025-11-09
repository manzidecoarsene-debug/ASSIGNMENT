<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
   <form action="submit.php" method="post">
    <label for="Name">Name</label>
    <input type="text" name="name" required /><br><br>
    <label for="Email">Email</label>
    <input type="email"  name="email" required /><br><br>
    <label for="Age">Age</label>
    <input type="number" name="age" ><br><br>
    <label for="Phone-number">Phone number</label>
    <input type="number" name="phone" required /><br><br>
    <button name="submit">Submit</button>
   </form>
   
   <h1>Saved Information</h1>
<?php 
    include("database.php");
    $query = "Select * from arsene";
    $result = mysqli_query($connection, $query);

    if($result) {
        echo "<table>";
        echo "<tr><th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Phone number</th>
        </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . ($row['id']) . "</td>";
            echo "<td>" . ($row['name']) . "</td>";
            echo "<td>" . ($row['email']) . "</td>";
            echo "<td>" . ($row['age']) . "</td>";
            echo "<td>" . ($row['phone_number']) . "</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
?>
</body>
</html>