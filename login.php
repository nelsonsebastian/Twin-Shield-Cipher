<?php
include("header.php");
?>

      <!-- comments  section -->
      <div class="contact ">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                     <h2> <span class="yellow">Get Connected</span><br>Login Now</h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-md-10 offset-md-1">
                  <form id="contac_form" class="contac_form" method="post" action="log.php">
                     <div class="row">
                        <div class="col-md-12 ">
                           <input class="contac_control" placeholder="Email" type="email" name="email"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contac_control" placeholder="Password " type="password" name="password">                          
                        </div>
                        <div class="col-md-12">
                           <button class="send_btn" name="login">Login</button><br><br>
						   <center><h2 style="color:black">Don't have an account? <a href="register.php" style="color:blue">Register Now</a><h2></center>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- end contact  section -->

<?php
//include("footer.php");
?>