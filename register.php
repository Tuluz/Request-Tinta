<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
include "service/config.php";

if(isset($_POST['register'])){
    $id = $_POST["id"];
    $nik = $_POST["nik"];
    $nama = $_POST["nama"];
    $regional = $_POST["regional"];
    $password = $_POST["password"];
    $role = $_POST["role"];
    
echo "<pre>";
print_r($_POST);
echo "</pre>";

$sql = "INSERT INTO users
            (id, nik, nama, regional, password, role)
            VALUES
            ('$id','$nik','$nama','$regional','$password','$role')";

    if(mysqli_query($conn, $sql)){
        echo "Data berhasil disimpan";
    } else {
        die("Gagal menyimpan data: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
  
<body>
  
<h3>Register</h3>

<form action="register.php" method="POST">

<input type="id"
name="id"
placeholder="ID">

<input type="text"
name="nik"
placeholder="NIK">

<input type="nama"
name="nama"
placeholder="Nama">

<input type="password"
name="password"
placeholder="Password">

<input type="regional"
name="regional"
placeholder="Regional">

<input type="role"
name="role"
placeholder="Role">

<button type="submit" name="register">
    Register
</button>
<input type="reset" value="Reset ">

</form>

<script>

document.getElementById('loginForm')
.addEventListener('submit', function(e){

e.preventDefault();

let formData =
new FormData(this);

fetch('login.php',{
method:'POST',
body:formData
})
.then(res=>res.json())
.then(data=>{

if(data.status=="success"){

alert("Login Berhasil");

}else{

alert(data.message);

}

});

});
</script>

</body>
</html>



