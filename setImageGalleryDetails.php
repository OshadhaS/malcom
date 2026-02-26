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

        $sql = "SELECT * FROM imagegallery WHERE image_id='$image_id' ";

        $result = $conn->query($sql);
        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                $image_id = $row["image_id"];
                $image_name = $row["image_name"];
                $image_path = $row["image_path"];
                $image_type = $row["image_type"];

                echo "$image_id,$image_name,$image_path,$image_type";
            }
        }

        $conn->close();
    }
}
