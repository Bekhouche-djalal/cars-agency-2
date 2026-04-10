<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "akli");
if(!$conn){
    die("error");
} // الاتصال بقاعدة البيانا

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1) {
        $_SESSION['email'] = $email;
        header("Location: dashbord.php"); // تحويل للداش بورد
        exit();
    } else {
        echo "Email or password incorrect";
    }
}
?>
<form action="page1.php" method="post">
    <label>EMAIL:</label>
    <input type="email" name="email">
    <label>PASSWORD:</label>
    <input type="password" name="password">
    <input type="submit" name="login">
</form>