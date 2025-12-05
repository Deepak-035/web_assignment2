<?php
$name = $_POST['name'];
$dob = $_POST['dob'];
$age = $_POST['age'];
$phno = $_POST['phno'];

$uploadFolder = "uploads/";
$filename = time() . "_" . basename($_FILES["photo"]["name"]);
$targetPath = $uploadFolder . $filename;

if(move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPath)){
    $photoURL = $targetPath;
} else {
    echo "Photo upload failed!";
    exit();
}

echo "
<html>
<head>
<title>Registration Details</title>
<style>
    body{
        font-family: Arial;
        background: #ffe6e6;
    }
    .card{
        width:450px;
        background:white;
        margin:auto;
        margin-top:50px;
        padding:15px;
        border-radius:10px;
        box-shadow:0 0 10px gray;
    }
    img{
        width:150px;
        height:150px;
        border-radius:50%;
        border:2px solid black;
        object-fit:cover;
    }
</style>
</head>
<body>

<div class='card'>
    <h2>Submitted Application Details</h2>
    <img src='$photoURL'><br><br>
    <b>Name:</b> $name <br><br>
    <b>Date of Birth:</b> $dob <br><br>
    <b>Age:</b> $age <br><br>
    <b>Phone:</b> $phno <br><br>
</div>

</body>
</html>
";
?>