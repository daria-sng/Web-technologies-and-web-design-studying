<?php
    session_start();
    if(($_POST["user_name"]=="user")&&($_POST["user_pass"]=="111")){
        $_SESSION['logged_user']= $_POST["user_name"];
        header("Location: secretplace.php");
        exit;
    }
?>
<html>
    <body>Ви ввели неправильний пароль!</body>
</html>