<html>
<head>
    <title>Form Handling in PHP</title>
</head>
<body>
    <form method="post" action="form.php" enctype="multipart/form-data">
        Name: <input type="text" name="name" required><br><br>

        Education: <input type="checkbox" name="edu[]" value="10th">10th
                   <input type="checkbox" name="edu[]" value="12th">12th
                   <input type="checkbox" name="edu[]" value="Graduate">Graduate<br><br>

        Cities: <select name="cities[]" multiple>
                    <option value="New York">New York</option>
                    <option value="Edinburgh">Edinburgh</option>
                    <option value="Japan">Japan</option>
                    <option value="Vinland">Vinland</option>
                    <option value="Iceland">Iceland</option>
                </select><br><br>

        Upload Files: <input type="file" name="file_upload" multiple><br><br>

        <input type="submit" value="submit" name="btn">
    </form>

    <?php
    if (isset($_POST['btn']))
        {
            $file_upload=$_FILES['file_upload']['name'];
            $temp_name=$_FILES['file_upload']['tmp_name'];
            $filetype=$_FILES['file_upload']['type'];
            $filesize=$_FILES['file_upload']['size'];

            if($filetype=="application/pdf" && $filesize <= 200000)
            {
                if(move_uploaded_file($temp_name, "uploads/".$file_upload))
                {
                    echo "<br>File Uploaded Successfully";
                    echo "<br>File Name: " . $file_upload;
                    echo "<br>Temp Name: " . $temp_name;
                    echo "<br>File Type: " . $filetype;
                    echo "<br>File Size: " . $filesize;
                    echo "<br>";    
                }
            }
            else
            {
                
                echo "<br>Error in File Uploading!!";

            }

            echo $_POST['name'];
            $edu_details=$_POST['edu'];
            $cities=$_POST['cities'];
            print_r($cities);
            print_r($edu_details);
            

            $edu_str=implode(", ", $edu_details);
            echo $edu_str;

            $edu_array=explode(", ", $edu_str);
            print_r($edu_array);

    }
    ?>
</body>
</html>