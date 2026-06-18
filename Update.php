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
// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'form');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve ID from URL
$id = $_GET['id'];
$query = "SELECT * FROM form WHERE userid = $id";
$result = mysqli_query($conn, $query);

// Fetch user details
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
} else {
    $row = mysqli_fetch_assoc($result);
}

// Handle form submission
if (isset($_POST['Submit'])) {
    // Escape user inputs
    $FullName = mysqli_real_escape_string($conn, $_POST['FullName']);
    $Dob = mysqli_real_escape_string($conn, $_POST['Dob']);
    $Gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $Address = mysqli_real_escape_string($conn, $_POST['address']);
    $Phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $Email = mysqli_real_escape_string($conn, $_POST['email']);
    $Grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);

    // Update query
    $update_query = "UPDATE form SET 
        FullName = '$FullName', 
        Dob = '$Dob', 
        Gender = '$Gender', 
        Address = '$Address', 
        Phone = '$Phone', 
        Email = '$Email', 
        Grade = '$Grade',
        class = '$class' 
        WHERE userid = $id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Record updated successfully');</script>";
        echo "<script>window.location.href='admin.php';</script>"; // Redirect after success
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>


<section>

  <form method="post">
<div class="mess">
    <label for="FullName">Full Name</label>
        <input type="text" id="FullName"  name="FullName" required value="<?php echo $row['FullName']?>">
             <div id="FullnameError" class="error"></div>
     
      

     
          <label for="dob">Date of Birth</label>
          <input type="date" id="Dob" name="Dob" value="<?php echo $row['Dob']?>" required>
          <div id="dobError" class="error"></div>
    <label for="gender">Gender</label>
          <select id="gender" name="gender" required  value="<?php echo $row['Gender']?>"> 
            <option value="" disabled selected>Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
          <div id="genderError" class="error"></div>
      
      

        <label for="address">Home Address</label>
        <textarea id="address" name="address" rows="4"  value="<?php echo $row['Address']?>" required ></textarea>
        <div id="addressError" class="error"></div>
      
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone"  value="<?php echo $row['Phone']?>" required >
        <div id="phoneError" class="error"></div>
      
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required  value="<?php echo $row['Email']?>" >
        <div id="emailError" class="error"></div>
      
        <label for="grade">Speciality</label>
        <select id="grade" name="grade"  value="<?php echo $row['Grade']?>" required>
          <option value="" disabled selected>Select Speciality</option>
          <option value="Klempner/i">Klempner/i</option>
          <option value="Fachverkäuferin im Lebensmittelhandwerk">Fachverkäuferin im Lebensmittelhandwerk</option>
          <option value="Beton und Stahl, Betonbauer">Beton und Stahl, Betonbauer</option>
          <option value="Fleischer Fleischerin">Fleischer Fleischerin </option>
          <option value="Rohrleitungsbauer/in">Rohrleitungsbauer/in</option>
           <option value="⁠Struckateur">⁠Struckateur</option>
            <option value="Gerüstbauer/in">Gerüstbauer/in</option>
            <option value="Fachmannfachfrau für Systemgastronomie">Fachmannfachfrau für Systemgastronomie</option>
            <option value="Bäckerin Bäckerin">Bäckerin Bäckerin</option>
            </select>
        <div id="gradeError" class="error"></div>

        <div>
        <label for="class">Level</label>
        <select id="class" name="class" required>
          <option value="Select class" disabled selected>Select Class</option>
          <option value="A1">A1</option>
          <option value="B1">B1</option>
          <option value="A2">A2</option>
          <option value="B2">B2 </option>
  
        </select>
        <div id="classError" class="error"></div>
      </div>
 </div>
     <center> <button type="submit" type="Submit" value="Submit" name="Submit">UPDATE</button></center><br><br><br><br><br><br><br><br>
    </div>
</div>
  </form>
 
</section>












  <footer><p>© 2024 OJ PRINTS!. All Rights Reserved</p></footer>

</body>
</html>