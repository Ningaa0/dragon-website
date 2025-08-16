<?php
include './inc/dp.php';
include './inc/form.php';
include './inc/selct.php';
include './inc/db_close.php';

?>

<?php include_once './parts/header.php';?>

<body>

<div class="container">
    
<div style="background-color: rgba(221, 203, 203, 0.5); border-radius: 10px; text-align: center; padding: 30px;">
    <img src="./images/222.gif"alt="" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
    <div style="margin: 0; padding: 0;">
    <h1 style="margin: 0; padding: 0;">The Majesty of Dragons</h1>
    <p style="margin: 0; padding: 0;">
 

        Dragons are legendary creatures from myths and folklore, 
        often depicted with large wings, fiery breath, and immense power. 
        They have inspired stories and legends for centuries. 
    </p> 
    <h3><p id="countdown"></p></h3>
    <a class="btn btn-outline-secondary" href="#">Coming soon</a>
</div>
   </p>
</div>

    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light" 
         style="background-image: url('./images/ss.jpg'); 
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat; 
                color: white;"> 

        <div class="col-md-5 p-lg-5 mx-auto my-5">
            
            <form class="mt-5"  action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <h3>Please enter information</h3>

                <div class="mb-3">
                    <label for="firstname" class="form-label">Firstname</label>
                    <input type="text" name="firstname" id="firstname" class="form-control"  value="<?php echo $firstname ?>">
                    <div class="form-text error"><?php echo $errors['firstnameError'] ?></div>
                </div>

                <div class="mb-3">
                    <label for="lastname" class="form-label">Lastname</label>
                    <input type="text" name="lastname" id="lastname" class="form-control"  value="<?php echo $lastname ?>">
                    <div class="form-text error"><?php echo $errors['lastnameError'] ?></div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control"  value="<?php echo $password ?>">
                    <div class="form-text error"><?php echo $errors['passwordError'] ?></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" name="email" id="email"  class="form-control"  value="<?php echo $email ?>">
                    <div class="form-text error"><?php echo $errors['emailError'] ?></div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            </form>
</div>
    </div>
      

    <!-- Button trigger modal -->
 <div class="d-grid gap-2 col-6 mx-auto my-5"> 
  <button type="button" id="winner" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#moda">
    select winner
  </button>
  </div>

<!-- Modal -->
<div class="modal fade" id="moda" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel"> winner is :</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       
        <?php foreach ($users as $user): ?> 
        <h3 class="modal-title fs-5" id="staticBackdropLabel"><?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname'])  ?></h3>
        <?php endforeach; ?> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
    <!-- <div id="cards" class="row mb-5 pd-5">
        
         عرض المستخدمين 
       
            <div class="col-sm-6">
                <div class="card-body my-2 bg-light">
                    <h5 class="card-title">
                     <   . ' - ' . htmlspecialchars($user['email']);>
                    </h5>
                </div>
            </div>
         
  
-->
<?php include_once './parts/footer.php';?>
