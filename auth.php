<?php

if(isset($_POST['submit']))
    {
        $Email = $_POST['Email'];
        $password = $_POST['password'];
        echo "<script>console.log(" . json_encode($Email, $password) . ");</script>";
    }

?>
