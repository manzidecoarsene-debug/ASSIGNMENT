<?php 
include(
    "database.php"
);
if(isset($_POST["submit"])){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $age=$_POST["age"];
    $phone=$_POST["phone"];

    

   $query = "INSERT INTO arsene (name, email,age,phone_number) VALUES ('$name', '$email', '$age', '$phone')";
   $result = mysqli_query($connection, $query);
   if($result){
    header("Location: index.php");
   }
   else{
    echo "Error";
   }
}


?>