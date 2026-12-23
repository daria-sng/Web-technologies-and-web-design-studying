<?php
    session_start();
    if(!isset($_SESSION['logged_user'])){
        header("Location: index.php");
        exit;
    }
?>

<html>
    <body>
        Вітаємо, <?php echo $_SESSION['logged_user']; ?>, ви перейшли на закриту сторінку сайта!!! :)
        <br><br>
        <button onclick="window.location.href='logout.php'">Logout</button> 
    </body>
</html> 