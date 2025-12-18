<?php 
if(isset($_FILES['file_name'])){
    $files = $_FILES['file_name'];
    foreach($files['tmp_name'] as $key => $tmp_name){
        $file_name = $files['name'][$key];
        $file_tmp = $files['tmp_name'][$key];
        move_uploaded_file($file_tmp, "uploads/".$file_name);
    }
}
?>