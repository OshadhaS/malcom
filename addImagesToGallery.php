<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Images To gallery </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>

<body>

    <?php include  'header.php';  ?>

    <div style="padding: 70px;">
        <h2>Add images to Gallery</h2><br><br>
        <form class="row g-3" action="addImagesToGallery.php" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <label for="inputEmail4" class="form-label">Image Name</label>
                <input type="text" name="iname" class="form-control" id="inputEmail4">
            </div>
            <div class="col-md-12">
                <label for="inputPassword4" class="form-label">Image</label>
                <input type="file" name="ipath" class="form-control" id="inputPassword4">
            </div>

            <div class="col-md-12">
                <label for="inputState" class="form-label">Type</label>
                <select id="inputState" name="itype" class="form-select">
                    <option selected>Choose...</option>
                    <option>Scottish landscape</option>
                    <option>wild life</option>
                    <option>coastal birds</option>
                    <option>Weddings</option>
                    <option>portraits</option>
                    <option>special events</option>

                </select>
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck">
                    <label class="form-check-label" for="gridCheck">
                        Check me out
                    </label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>

    </div>

    <?php
    if (isset($_POST["iname"])) {
        $image_name = $_POST["iname"];
        //$image_path = $_POST["ipath"];
        $image_type = $_POST["itype"];

        echo "<br>Image name : " . $image_name;
        //echo "<br>Image path : " .$image_path;
        echo "<br>Image type : " . $image_type;

        $propic1 = "";

        //------------------------------------------------------Pic upload

        // Check if file was uploaded without errors
        if (isset($_FILES["ipath"]) && $_FILES["ipath"]["error"] == 0) {
            $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
            $filename = $_FILES["ipath"]["name"];
            $filetype = $_FILES["ipath"]["type"];
            $filesize = $_FILES["ipath"]["size"];

            // Verify file extension
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            if (!array_key_exists($ext, $allowed)) die("Error: Please select a valid file format.");

            // Verify file size - 5MB maximum
            $maxsize = 5 * 1024 * 1024;
            if ($filesize > $maxsize) die("Error: File size is larger than the allowed limit.");

            // Verify MYME type of the file
            if (in_array($filetype, $allowed)) {
                // Check whether file exists before uploading it
                if (file_exists("uploads/" . $filename)) {
                    echo $filename . " is already exists.";
                } else {
                    move_uploaded_file($_FILES["ipath"]["tmp_name"], "uploads/" . $filename);
                    $propic1 = "uploads/" . $filename;
                }
            } else {
                echo "Error: There was a problem uploading your file. Please try again.";
            }
        }
        else
        {
            echo "Error: " . $_FILES["ipath"]["error"];
        }


        //------------------------------------------------------Pic upload

        echo "<br>Image Path : " .$propic1;


        //database connection 
        $server_name = "localhost";
        $db_uname = "root";
        $db_pass = "";
        $db_name = "malcom";  

        $conn = mysqli_connect($server_name, $db_uname, $db_pass, $db_name);
        if(!$conn)
        {
            die("connection failed : " .mysqli_connect_error()); 
        }
        else
        {
            $sql = "INSERT INTO imagegallery
            (image_name,image_path,image_type) VALUES
            ('".$image_name."','".$propic1."','".$image_type."')  ";

            if($conn->query($sql) === TRUE)
            {
                echo "<script>alert('Successfully Inserted...');</script>";
                $_POST["iname"] = null;
            }
            else{
                echo "<script>alert('Error! Try Again ".$sql.": ".$conn->error."');</script>";
            }
            $conn->close();
        }



    }

    ?>



    <?php include 'footer.php'; ?>

</body>

</html>