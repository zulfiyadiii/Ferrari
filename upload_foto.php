<?php 
function upload_foto($File){    
	$uploadOk = 1;
	$hasil = array();
	$message = '';
 
	$FileName = $File['name'];
	$TmpLocation = $File['tmp_name'];
	$FileSize = $File['size'];

	$FileExt = explode('.', $FileName);
	$FileExt = strtolower(end($FileExt));

	$Allowed = array('jpg', 'png', 'gif', 'jpeg');  

	if ($FileSize > 500000) {
		$message .= "Sorry, your file is too large, max 500KB. ";
		$uploadOk = 0;
	}

	if(!in_array($FileExt, $Allowed)){
		$message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed. ";
		$uploadOk = 0; 
	}

	// Check if $uploadOk is set to 0 by an error
	if ($uploadOk == 0) {
		$message .= "Sorry, your file was not uploaded. ";
		$hasil['status'] = false; 
		// if everything is ok, try to upload file
	}else{
		//Create new filename:
        $NewName = date("YmdHis"). '.' . $FileExt;
        $uploadDir = "IMG/";
        // buat folder jika belum ada (permissions default)
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $UploadDestination = $uploadDir . $NewName; 

		if (move_uploaded_file($TmpLocation, $UploadDestination)) {
			//echo "The file has been uploaded.";
			$message .= $NewName;
			$hasil['status'] = true; 
		}else{
			$message .= "Sorry, there was an error uploading your file. ";
			$hasil['status'] = false; 
		}
	}	
	$hasil['message'] = $message; 
	return $hasil;
}
?>