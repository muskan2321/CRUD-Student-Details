<?php include('includes/header.php'); ?>
<?php include('dbconfig.php'); ?>


<?php
if(isset($_GET['id']))
{ 
$id = $_GET['id'];
$register_query = "SELECT * FROM register WHERE id='$id'";
$register_query_run = mysqli_query($conn, $register_query);

if(mysqli_num_rows($register_query_run) > 0)
{
    while($row= mysqli_fetch_array($register_query_run))
    {
 ?>
       

   
  <div class="container">
        <div class="row">
          <div class="col-md-10">
              <div class="card ">
                  <div class="card-hrader ">
                     <h4>Register - Edit Page</h4>
                  </div>
                  <div class="card-body ">
                       <form action="code.php" method="POST">
                            <input type="hidden" name="edit_id" class="form-control" value="<?php echo $row['id']; ?>" >


                              <div class="mb-3">
                                <label >First Name</label>
                                <input type="text" name="first_name" class="form-control" value="<?php echo $row['fname']; ?>" >
                              </div>

                              <div class="mb-3">
                                <label >Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="<?php echo $row['lname']; ?>">
                              </div>
                              
                              <div class="mb-3">
                                <label >Email address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
                              </div>

                              <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" value="<?php echo $row['password']; ?>">
                              </div>


                              <div class="mb-3">
                                <label >Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="<?php echo $row['phone']; ?>">
                              </div>  

                              <a href="index.php"  class="btn btn-danger">Cancel</a>
                              <button type="submit" name="register_update_btn" class="btn btn-info">update data</button>
                         </form>
            
                    </div>
                </div> 
            </div>
          </div>
  </div>

 <?php
    }
}
else{
    echo "No Data Found by this URL id";
}
}

?>


<?php include('includes/header.php'); ?>
