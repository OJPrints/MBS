<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://kit.fontawesome.com/763a7d9dec.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Update</title>
</head>
<header>

  <nav>
    <div class="img">
    <img id="img" src="images/logo.jpg" alt="institutes logo" srcset="" ></div>
    <h1>Current Update</h1><i class="fa-solid fa-lock fa-2x"></i>
  </nav>
</header><br><br><br><br><br><br><br><br><br><br>
<body>
  <style>
    nav{
      position: fixed;
  top:0;
  left:0;
  z-index: 800;
  min-height: 70px;
  display:flex;
  justify-content: center;
  align-items: center;
  width:100%;
  height:17vh;
  background-color:black;
  color: white;
  
      
    }
    #img{
        width: 100px;
        height: 100px;
        border-radius: 50px;
    }

 footer{
  position: relative;
  bottom:0;
  left:0;
  z-index: 800;
  min-height: 70px;
  display:flex;
  justify-content: center;
  align-items: center;
  width:100%;
  height:10vh;
  background-color:rgb(18, 34, 66);
  color: white;
 }

    
.mess input{
  width: 70%;
  height: 4em;
}
form button{
  padding: 1.5rem;
  background: GREEN;
  color: white;
  border: none;
}
form button:hover{
  background: rgb(128, 11, 0);
  
}






  </style>






<?php
  $conn = mysqli_connect('localhost','root','','form');
    $id = $_GET['id'];
   // echo $id;
    $query = "select * from form1 where userid = $id";
    $result = mysqli_query($conn, $query);
    if(!$result){
         die("query failed".mysqli_error());
     }else{
      $row = mysqli_fetch_assoc($result);
     // var_dump( $result);
      //echo $row['Name'];
     }
     
     // Handle form submission for updating the record
if (isset($_POST['Submit'])) {
  // Escaping user inputs to prevent SQL injection
  $name = mysqli_real_escape_string($conn, $_POST['Name']);
  $email = mysqli_real_escape_string($conn, $_POST['Email']);
  $thema = mysqli_real_escape_string($conn, $_POST['Thema']);
  $w3review = mysqli_real_escape_string($conn, $_POST['W3review']);

  // Update query
  $update_query = "UPDATE form1 SET 
      Name = '$name', 
      Email = '$email', 
      Thema = '$thema', 
      W3review = '$w3review' 
      WHERE userid = $id";

  // Execute update query
  if (mysqli_query($conn, $update_query)) {
      echo "<script>alert('Record updated successfully');</script>";
      echo "<script>window.location.href='admin2.php';</script>"; // Redirect after successful update
  } else {
      echo "Error updating record: " . mysqli_error($conn);
  }
}
   


// if(isset($_GET['User ID'])){
//     $id = $_GET['User ID'];


// $query = "select * from form1 where 'User ID' = '$id'";


// if(!$result){
//     die("query failed".mysqli_error());
// }
// else{
//     $row = mysqli_fetch_assoc($result);
//     print_r($row);
// }


// }


?>

<section>

  <form method="post">
    <div class="mess">
      <i class="fa-solid fa-user"></i>
      <input type="text" name="Name" required placeholder="Ihr Name" id="Name" value="<?php echo $row['Name']?>" ><br><br>
      <i class="fa-regular fa-envelope"></i>
      <input type="email" name="Email" id="Email" required placeholder="Deine E-mail"  value="<?php echo $row['Email']?>"><br><br>
      <i class="fa-solid fa-notes-medical"></i>
      <input type="text" name="Thema" placeholder="Thema" id="Thema" value="<?php echo $row['Thema']?>"><br><br><br>
     
      <textarea  id="W3review" name="W3review" rows="12" cols="170" required placeholder="Nachricht..." ><?php echo $row['W3review']?></textarea><br>
     <center> <button type="submit" type="Submit" value="Submit" name="Submit">UPDATE</button></center><br><br><br><br>
    </div>
  </form>

</section>












  <footer><p>© 2024 OJ PRINTS!. All Rights Reserved</p></footer>

</body>
</html>