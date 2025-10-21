<?php
    session_start();
?>
<?php
    $Iemail = $_POST['email'];
    $Ipassword = $_POST['pass'];
    $Ifullname = $_POST['fullnaam'];
    $Iusername = $_POST['usernam'];

    $connection = mysqli_connect ('localhost','root','','signup');

    $query= "INSERT INTO `user data` (meadress,`password`,fullname,username) 
    VALUES ('$Iemail','$Ipassword','$Ifullname','$Iusername')";

    mysqli_query($connection,$query);

    $_SESSION['ticket'] = $Iusername;
    $_SESSION['Profile'] = $Ifullname;


    header('Location:http://localhost:3000/index.php');




?>