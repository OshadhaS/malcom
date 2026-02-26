<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show All Gallery Images</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.2/css/dataTables.bootstrap5.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.bootstrap5.js"></script>

</head>

<body>

    <?php include 'header.php'; ?>

    <div style="padding: 80px; width:700px; margin: auto;">

        <h2>Show All Gallery Images</h2><br><br>

        <table id="example" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image Name</th>
                    <th>Image</th>
                    <th>Image Type</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>

                <?php
                //------------DB Connection----------------
                $sever_name = "localhost";
                $db_uname = "root";
                $db_pass = "";
                $db_name = "malcom";

                $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                } else {

                    $sql = "SELECT * FROM imagegallery";

                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {
                            $image_id = $row["image_id"];
                            $image_name = $row["image_name"];
                            $image_path = $row["image_path"];
                            $image_type = $row["image_type"];
                ?>

                            <tr>
                                <td><?php echo $image_id; ?></td>
                                <td><?php echo $image_name; ?></td>
                                <td> <img src='<?php echo $image_path; ?>' height='100'> </td>
                                <td><?php echo $image_type; ?></td>
                                <td><button class="btn btn-warning" onclick="updateGalleryImage('<?php echo $image_id; ?>');">Update</button></td>
                                <td><button class="btn btn-danger" onclick="deleteImage('<?php echo $image_id; ?>');">Delete</button></td>
                            </tr>
                <?php
                        }
                    }

                    $conn->close();
                }

                ?>


            </tbody>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Image Name</th>
                    <th>Image</th>
                    <th>Image Type</th>
                    <th></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>


    </div>



    <?php include 'footer.php'; ?>


    <div class="modal fade" id="updateImage" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="row g-3" action="showAllGalleryImages.php" method="post" enctype="multipart/form-data">
                        <div class="col-md-12">
                            <label for="inputEmail4" class="form-label">Image Name</label>
                            <input type="text" name="iname" class="form-control" id="iname">
                        </div>
                        <div class="col-md-12">
                            <label for="inputPassword4" class="form-label">Image</label>
                            <input type="file" name="ipath" class="form-control" id="inputPassword4">
                        </div>

                        <div class="col-md-12">
                            <label for="inputState" class="form-label">Type</label>
                            <select name="itype" class="form-select" id="itype">
                            <option selected>Choose...</option>
                            <option>Scottish landscape</option>
                            <option>wild life</option>
                            <option>coastal birds</option>
                            <option>Weddings</option>
                            <option>portraits</option>
                            <option>special events</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <img src="" id="imgpath" alt="" width="50%">
                            <input type="text" name="img_id" id="img_id" style="display:none;">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <?php

    if (isset($_POST["iname"])) {

        $image_name = $_POST["iname"];
        // $image_path = $_POST["ipath"];
        $image_type = $_POST["itype"];

        $image_id = $_POST["img_id"];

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
        } else {
            echo "Error: " . $_FILES["ipath"]["error"];
        }


        //------------------------------------------------------Pic upload

        echo "<br>Image path: " . $propic1;


        //------------DB Connection----------------
        $sever_name = "localhost";
        $db_uname = "root";
        $db_pass = "";
        $db_name = "malcom";

        $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        } else {

            $sql = "UPDATE imagegallery SET
       image_name='" . $image_name . "', image_path='" . $propic1 . "', 
       image_type='" . $image_type . "' 
       where image_id = '" . $image_id . "' ";


            if ($propic1 == "") {
                $sql = "UPDATE imagegallery SET
        image_name='" . $image_name . "',
        image_type='" . $image_type . "' 
        where image_id = '" . $image_id . "' ";
            }

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Successfully Updated..'); window.location.replace('showAllGalleryImages.php');</script>";
                $_POST["iname"] = null;
            } else {
                echo "<script>alert('Error! Try Again 
            " . $sql . ": " . $conn->error . "');</script>";
            }
            $conn->close();
        }
    }

    ?>


    <script>
        new DataTable('#example');

        function deleteImage(myId) {

            $.post("deleteImageGallery.php", {
                "image_id": myId
            }, function(data) {
                alert(data);
                window.location.href = "showAllGalleryImages.php";

            });

        }

        function updateGalleryImage(image_id) {

            $.post("setImageGalleryDetails.php", {
                "image_id": image_id
            }, function(data) {
                img_data = data.split(",");
                img_id = img_data[0];
                img_name = img_data[1];
                img_path = img_data[2];
                img_type = img_data[3].trim();
                $("#iname").val(img_name);
                $("#itype").val(img_type);
                $("#imgpath").attr("src", img_path);
                $("#img_id").val(img_id);

            });

            $("#updateImage").modal('show');

        }
    </script>





    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</body>

</html>