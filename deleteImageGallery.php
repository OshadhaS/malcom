<?php

    if (isset($_POST["image_id"])) {

        $image_id = $_POST["image_id"];
        

        //------------DB Connection----------------
        $sever_name = "localhost";
        $db_uname = "root";
        $db_pass = "";
        $db_name = "malcom";

        $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } else {

            $sql = "DELETE FROM imagegallery WHERE image_id= '".$image_id."' ";

            if ($conn->query($sql) === TRUE) {
               echo "Successfully Deleted....";
                // echo "<script>alert('Successfully Deleted');</script>";
            } else {
                echo "Error....";
                //echo "<script>alert('Error! Try Again " . $sql . ": " . $conn->error . "');</script>";
            }
            $conn->close();
        }
    }

    ?>