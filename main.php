<!DOCTYPE html>
<html>
<head>
<title>Citizen Complaint Portal</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
background-image:url("https://images.unsplash.com/photo-1521791136064-7986c2920216");
background-size:cover;
background-repeat:no-repeat;
}
.overlay{
background:rgba(0,0,0,0.7);
min-height:100vh;
}
</style>

</head>

<body>

<div class="overlay flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-lg w-96">

<h2 class="text-2xl font-bold text-center mb-4">
Citizen Complaint Portal
</h2>

<form action="process.php" method="POST">

<input 
type="text"
name="name"
placeholder="Citizen Name"
class="w-full p-2 border rounded mb-3"
required>

<textarea
name="complaint"
placeholder="Complaint Details"
class="w-full p-2 border rounded mb-3"
required>
</textarea>

<button 
class="bg-blue-500 text-white w-full p-2 rounded hover:bg-blue-600">
Submit Complaint
</button>

</form>

</div>

</div>

</body>

</html>