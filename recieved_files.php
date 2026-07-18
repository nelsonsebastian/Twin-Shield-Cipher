<?php
include('header.php');
session_start();
include('connection.php');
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
					  <table class="table">
						<tr>
							<th>#</th>
							<th>User</th>
							<th>File</th>
							<th>Decrypt</th>
						</tr>
						<?php
						$sel=mysqli_query($con,"SELECT * FROM fileupload where receiver='$_SESSION[uid]'");
						echo "SELECT * FROM fileupload where receiver='$_SESSION[uid]'";
						$i=1;
						while($row=mysqli_fetch_array($sel))
						{
							$sel1=mysqli_query($con,"SELECT * FROM user where id='$row[user_id]'");
							$row1=mysqli_fetch_array($sel1);
						?>
						<tr>
							<th><?php echo $i; ?></th>
							<th><?php echo $row1['name']; ?></th>
							<th><?php echo $row['file']; ?></th>
							<th><a href="decryption.php?id=<?php echo $row['id']; ?>">decrypt</a></th>
						</tr>
						<?php
						$i++;
						}
						?>
					  
					  </table>
					  </div>
				   </div>
            </div>
         </div>
      </div>
      <!-- end contact  section -->

