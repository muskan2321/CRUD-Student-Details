<?php include('includes/header.php'); ?>
   
  <div class="container">
        <div class="row">
          <div class="col-md-10">
              <div class="card ">
                  <div class="card-hrader ">
                     <h4>Register Now</h4>
                  </div>
                  <div class="card-body ">
                       <form action="code.php" method="POST">

                              <div class="mb-3">
                                <label >First Name</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Enter First Name">
                              </div>

                              <div class="mb-3">
                                <label >Last Name</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name">
                              </div>
                              
                              <div class="mb-3">
                                <label >Email address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email Id">
                              </div>

                              <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter Password">
                              </div>


                              <div class="mb-3">
                                <label >Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" placeholder="Enter Phone Number">
                              </div>  

                              <a href="index.php"  class="btn btn-danger">Cancel</a>
                              <button type="submit" name="register_btn" class="btn btn-primary">Submit</button>
                         </form>
            
                    </div>
                </div> 
            </div>
          </div>
  </div>




<?php include('includes/header.php'); ?>
