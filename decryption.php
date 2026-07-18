<?php
include('header.php');
//session_start();
include('connection.php');
set_time_limit(0);
?>

      <!-- comments  section -->
      <div class="contact ">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2> <span class="yellow"></span><br>Decryption</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-8 offset-md-2" style="background-color: cadetblue;">
					  <div class="subscribe_main">
						 <form class="news_form" enctype="multipart/form-data" action="" method="POST">
							<label>Add Stegno image</label>
							<input class="enter_form" placeholder="Enter your email" name="uploadedfile" type="file"  style="background-color: #d2a0c4;"> <br><br>
							<label>Add Key</label>
							<input class="enter_form" placeholder="Enter your email" name="key" type="file"  style="background-color: #d2a0c4;"> <br><br>
							
							<button class="subscribe_btn" name='submit'>submit</button>
						 </form>
						 <br><br>
					  </div>
				   </div>
            </div>
         </div>
      </div>
      <!-- end contact  section -->

<?php
	if($_FILES['uploadedfile']['name']!="")
	{
		//$target_path = "key.bmp";
		//$target_path = $target_path ."/". basename( $_FILES['uploadedfile']['name']); 

		if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'], "stegno.png")) 
		{
			move_uploaded_file($_FILES['key']['tmp_name'], "key.txt");
			//$filename="$target_path2/".basename( $_FILES['uploadedfile']['name']).".bz2"; 
			//$data=file_get_contents($target_path);

			// open file for writing
				
			//echo "<p style='color:black;'>The file ".  basename( $_FILES['uploadedfile']['name']). 
			" has been uploaded </p>";
//mysqli_query($con,"INSERT INTO `fileupload`(`user_id`, `file`,receiver) VALUES('$_SESSION[uid]','$img','$_POST[rec]')");
			//echo "INSERT INTO `fileupload`(`user_id`, `file`) VALUES('$_SESSION[uid]','$img')";
		} 
		else
		{
			echo "There was an error uploading the file, please try again!";
		}
	}
?>




			
			
			

<?php
if(isset($_POST['submit']))
{

$python=`python dec.py`;

$sel=mysqli_query($con,"select * from fileupload where id='$_REQUEST[id]'");
$row=mysqli_fetch_array($sel);





$file=$row['file'];

$filename="encrypted/$file";


$fp = fopen('decrypted.txt', 'r');
$pass2 = fread($fp, 4);
fclose($fp);



  // Open the file and returns a file pointer resource. 
    $handle2 = fopen($filename, "rb") or die("Could not open a file."); 
     // Returns the read string.
    $ciphertext_base64 = fread($handle2, filesize($filename));
     // Close the opened file pointer.
    fclose($filename);


    # the key should be random binary, use scrypt, bcrypt or PBKDF2 to
    # convert a string into a key
    # key is specified using hexadecimal
    $key = pack('H*', $pass2);
    # show key size use either 16, 24 or 32 byte keys for AES-128, 192
    # and 256 respectively
  $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);


    $ciphertext_dec = base64_decode($ciphertext_base64);
    
    # retrieves the IV, iv_size should be created using mcrypt_get_iv_size()
    $iv_dec = substr($ciphertext_dec, 0, $iv_size);
    
    # retrieves the cipher text (everything except the $iv_size in the front)
    $ciphertext_dec = substr($ciphertext_dec, $iv_size);

    # may remove 00h valued characters from end of plain text
    $plaintext_dec = mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $key,
                                    $ciphertext_dec, MCRYPT_MODE_CBC, $iv_dec);
    

	$myFile = "decryption/$file";
	$fh = fopen($myFile, 'w') or die("can't open file");
	fwrite($fh, $plaintext_dec );
    fclose($fh);
	
	
	echo "<a href='$myFile' class='btn btn-danger' download>DOWNLOAD FILE</a>";
	
	
}	
	?>