<?php
include('header.php');
//session_start();
include('connection.php');
?>

      <!-- comments  section -->
      <div class="contact ">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2> <span class="yellow"></span><br>Welcome</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-8 offset-md-2" style="background-color: cadetblue;">
					  <div class="subscribe_main">
						 <form class="news_form" enctype="multipart/form-data" action="" method="POST">
							<input class="enter_form" placeholder="Enter your message" name="uploadedfile1" type="file"  style="background-color: #d2a0c4;" required> <br><br>
							
							<input class="enter_form" placeholder="Enter your email" name="uploadedfile" type="file"  style="background-color: #d2a0c4;" required> <br><br>
							
							<select class="enter_form" name="rec"   style="background-color: #d2a0c4;" required>
								<option value=''>--select user--</option>
								<?php
								$sel=mysqli_query($con,"SELECT * FROM user where id!='$_SESSION[uid]'");
								while($row=mysqli_fetch_array($sel))
								{
									//$_SESSION['email']=$row['email'];
								?>
								<option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
								<?php
								}
								?>
							</select> <br><br>
							<input type="hidden" value="<?php echo $_SESSION['email']; ?>">
							<button class="subscribe_btn">submit</button>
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
		//$msg = $_POST['msg'];
		
		
		$target_path = "uploads/";
		$target_path = basename( $_FILES['uploadedfile1']['name']); 

		if(move_uploaded_file($_FILES['uploadedfile']['tmp_name'],"input.png")) 
		{
			//$filename="$target_path2/".basename( $_FILES['uploadedfile']['name']).".bz2"; 
			//$data=file_get_contents($target_path);
				
			move_uploaded_file($_FILES['uploadedfile1']['tmp_name'], $target_path);
			
			
			// open file for writing
				$img=basename( $_FILES['uploadedfile1']['name']);
			echo "<p style='color:black;'>The file ".  basename( $_FILES['uploadedfile']['name']). 
			" has been uploaded </p>";
			mysqli_query($con,"INSERT INTO `fileupload`(`user_id`,`file`,receiver) VALUES('$_SESSION[uid]','$img','$_POST[rec]')");
			//echo "INSERT INTO `fileupload`(`user_id`, `file`) VALUES('$_SESSION[uid]','$img')";
			
			//$file = "message.txt";
			//$fh = fopen($file, 'w') or die("can't open file");
			//fwrite($fh, $msg );
			//fclose($fh);
			
		} 
		else
		{
			echo "There was an error uploading the file, please try again!";
		}
	}
?>

<?php

$filename=basename( $_FILES['uploadedfile1']['name']); 
$infile=$target_path;
$pass=rand(1000,9999);

    
 // Open the file and returns a file pointer resource. 
    $handle = fopen($infile, "rb") or die("Could not open a file."); 
     // Returns the read string.
    $contents = fread($handle, filesize($infile));
     // Close the opened file pointer.
    fclose($handle);
	
	
    # the key should be random binary, use scrypt, bcrypt or PBKDF2 to
    # convert a string into a key
    # key is specified using hexadecimal
    $key = pack('H*', $pass);
    # show key size use either 16, 24 or 32 byte keys for AES-128, 192
    # and 256 respectively
    $key_size =  strlen($key);
   // echo "Key size: " . $key_size . "\n";
	
 #--- ENCRYPTION ---	

    # create a random IV to use with CBC encoding
    $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
    $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
    
    # creates a cipher text 
    # to keep the text confidential 
    # only suitable for encoded input that never ends with value 00h
    # (because of default zero padding)
    $ciphertext = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key,
                                 $contents, MCRYPT_MODE_CBC, $iv);

    # prepend the IV for it to be available for decryption
    $ciphertext = $iv . $ciphertext;
    
    # encode the resulting cipher text so it can be represented by a string
    $ciphertext_base64 = base64_encode($ciphertext);

    #echo  $ciphertext_base64 . "\n";
	$cipher = "encrypted/$filename";
	$fh = fopen($cipher, 'w') or die("can't open file");
	fwrite($fh, $ciphertext_base64 );
    fclose($fh);
	
	$cipher = "message.txt";
	$fh = fopen($cipher, 'w') or die("can't open file");
	fwrite($fh, $pass );
    fclose($fh);
	
	
	$python=`python enc.py`;
	
?>






<?php
	$st="stegno.png";
	$k="key.txt";
	//$python=`python enc.py`;
	include('mail1.php');
?>
<a href="stegno.png" download='stegno.png'>Download Stegno image<a/>

<a href="key.txt" download='key.txt'>Download your Key<a/>
