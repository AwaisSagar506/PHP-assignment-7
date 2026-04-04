<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$complaint = $_POST['complaint'];

$data = array(
"Citizen Name" => $name,
"Complaint" => $complaint,
"Date" => date("Y-m-d"),
"Time" => date("h:i:sa")
);

$json = json_encode($data);

$file = fopen("complaints.txt","a");

fwrite($file,$json . PHP_EOL);

fclose($file);

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Complaint Submitted</title>

<style>

body{
margin:0;
padding:0;
font-family:Arial, sans-serif;
background-image:url("https://images.unsplash.com/photo-1521791136064-7986c2920216");
background-size:cover;
background-repeat:no-repeat;
}

.overlay{
background:rgba(0,0,0,0.7);
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.card{
background:white;
padding:30px;
border-radius:10px;
text-align:center;
width:350px;
box-shadow:0 0 20px rgba(0,0,0,0.3);
}

h2{
color:green;
}

.btn{
display:inline-block;
margin-top:15px;
padding:10px 20px;
background:#007bff;
color:white;
text-decoration:none;
border-radius:5px;
}

.btn:hover{
background:#0056b3;
}

</style>

</head>

<body>

<div class="overlay">

<div class="card">

<h2>Complaint Submitted Successfully ✅</h2>

<p>Your complaint has been saved.</p>

<a href="index.php" class="btn">Go Back</a>

</div>

</div>

</body>

</html>