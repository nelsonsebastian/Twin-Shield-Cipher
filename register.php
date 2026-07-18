<?php
include("header.php");
?>

      <!-- comments  section -->
      <div class="contact ">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2> <span class="yellow">Get Connected</span><br>Register Now</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-10 offset-md-1">
                  <form id="contac_form" class="contac_form" method="POST">
                     <div class="row">
                        <div class="col-md-12 ">
                           <input class="contac_control" placeholder="Name" type="text" name="name"> 
                        </div>
						<div class="col-md-12 ">
                           <input class="contac_control" placeholder="Email" type="email" name="email"> 
                        </div>
						<div class="col-md-12 ">
                           <input class="contac_control" placeholder="Phone" type="text" name="phone"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contac_control" placeholder="Password " type="password" name="password">                          
                        </div>
                        <div class="col-md-12">
                           <button class="send_btn" name="submit">Register</button><br><br>
						   <center><h2 style="color:black">Already have an account? <a href="login.php" style="color:blue">Login Now</a><h2></center>
                        </div>
                     </div>
                  </form>
				  <?php
				  include("connection.php");
				  if(isset($_POST['submit']))
				  {
					  $name=$_POST['name'];
					  $email=$_POST['email'];
					  $phone=$_POST['phone'];
					  $password=$_POST['password'];
					  
					  $ins="insert into user(name,email,phone,password) values('$name','$email','$phone','$password')";
					  $res=mysqli_query($con,$ins);
					  echo '<script>alert("Succesfully Registered!")
						  window.location="login.php";
						  </script>';
				  }
				  ?>
               </div>
            </div>
         </div>
      </div>
      <!-- end contact  section -->

<?php
//include("footer.php");
?>