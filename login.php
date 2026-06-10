<?php
session_start();
include "service/config.php";

if(isset($_POST['login'])){

    $nik      = $_POST['nik'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE nik='$nik'
            AND password='$password'";

  $result = mysqli_query($conn, $sql);

if(!$result){
    die("Error Query: " . mysqli_error($conn));
}


    if(mysqli_num_rows($result) > 0){

        $data = mysqli_fetch_assoc($result);

        $_SESSION['nama'] = $data['nama'];
        $_SESSION['nik']  = $data['nik'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){
            header("Location: index.php");
        } else {
            header("Location: barangkeluar.php");
        }

        exit;

    } else {

        echo "NIK atau Password Salah";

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
  
<h3>Login</h3>



<input type="text"
name="username"
placeholder="">

<input type="password"
name="password"
placeholder="Password">

<form action="login.php" method="POST">



    <button type="submit" name="login">
        Login
    </button>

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



