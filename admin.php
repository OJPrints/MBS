<?php

require ('form.php');

$conn = new mysqli('localhost','root','','form');
$query = "select * from form";
$result = mysqli_query($conn, $query);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://kit.fontawesome.com/763a7d9dec.js" crossorigin="anonymous"></script>
    <title>Records</title>
</head>
<body class="bg-dark">
<style>
    body{
        background: #2c3e50;

    }
    #img{
        width: 100px;
        height: 100px;
    }
    .adminid{
        color: white;
        padding-top: 3rem;
        padding-bottom: 3rem;
        padding-left: 4rem;
        padding-right: 4rem;
        border-radius: 40%;
        justify-items: center;
        margin: left;
        float: left;
        border: 5px solid white;
        background: rgb(126, 58, 58);

    }
    .adminid i{
        color: #1f254b;
        

    }
    
    .card-header h3{
        padding-top: 1rem;
        border-top: 1px solid goldenrod;
        border-bottom: 1px solid goldenrod;
        padding-bottom: 1rem;
    }
    table tr td{
        border: 1px solid goldenrod;
    }
    .container{
        background: white;
        margin-top: 2rem;
        
    }
    .heading{
        background: black;
        color: white; 
        
    }
</style>
<div class="adminid">
    <a href="#"><i class="fa-duotone fa-solid fa-user fa-5x"></i></a>
    <h3>ADMIN</h3>
</div>

    <div class="container">
        <div class="row mt-5">
            <div class="col">
             <div class="card mt-5">
                 <div class="card-header">
                 <img id="img" src="images/logo.jpg" alt="institutes logo" srcset="" >
                    <h2 class="display-6 text-center"> Konsul Institut Base de Donne des Inscriptions</h2>

        </div>
        <div class="card-body">
            <table class="table table-border text-center">
                <tr class="heading">
                    <td>User ID</td>
                    <td>Name</td>
                    <td>Date of Birth</td>
                    <td>Gender</td>
                    <td>Address</td>
                    <td>Phone Number</td>
                    <td>Email</td>
                    <td>Speciality</td>
                    <td>Level</td>
                    <td>EDIT</td>
                    <td>DELETE</td>
                </tr>
                <tr>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) 
                    {
                    ?>
                        <td><?php echo $row['userid'];?></td>
                        <td><?php echo $row['FullName'];?></td>
                        <td><?php echo $row['Dob'];?></td>
                        <td><?php echo $row['Gender'];?></td>
                        <td><?php echo $row['Address'];?></td>
                        <td><?php echo $row['Phone'];?></td>
                        <td><?php echo $row['Email'];?></td>
                        <td><?php echo $row['Grade'];?></td>
                        <td><?php echo $row['class'];?></td>
                        <td><a href="Update.php?id=<?php echo $row['userid']; ?>" class="btn btn-success">Update</a></td>
                        <td><a href="Delete.php?id=<?php echo $row['userid']; ?>"  onclick="return confirm('Are you sure you want to delete this record?')" class="btn btn-danger">Delete</a></td>
                </tr>
                    <?php
                    }
                
                    ?>
                
            </table>
        </div>
    </div>
    </div>
  </div>
  </div>
    



  <script>
        // The onload function to prompt for a password
        window.onload = function () {
            const correctPassword = "2371"; // Set your desired password
            let userPassword = prompt("Enter the unique secretcode to gain access:");

            while (userPassword !== correctPassword) {
                if (userPassword === null) {
                    alert("You canceled. Redirecting...");
                    window.location.href = "http://localhost/school website/failed.html"; // Redirect to another page
                    return;
                }
                alert("Incorrect password. Please try again.");
                userPassword = prompt("Enter the password to access this page:");
            }

            alert("Access granted. Welcome!");
        };
    </script>
    
</body>
</html>
 
