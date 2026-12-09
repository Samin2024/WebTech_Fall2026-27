<?php
// require "";
// require_once "";
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>Registration Page</h1>
 
        <form method="post" action="">
            <div class="field-row">
                <label for="Name">Name</label>
                <div class="input-group">
                    <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
                    <span class="error"><?php echo $NameError; ?></span>
                </div>
            </div>
 
            <div class="field-row">
                <label for="Phone">Phone</label>
                <div class="input-group">
                    <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
                    <span class="error"><?php echo $PhoneError; ?></span>
                </div>
            </div>
 
            <div class="field-row">
                <label for="Email">Email</label>
                <div class="input-group">
                    <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
                    <span class="error"><?php echo $EmailError; ?></span>
                </div>
            </div>
 
            <div class="field-row">
                <label for="Username">Username</label>
                <div class="input-group">
                    <input type="text" id="Username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
                    <span class="error"><?php echo $UserNameError; ?></span>
                </div>
            </div>
 
            <div class="field-row">
                <label for="Password">Password</label>
                <div class="input-group">
                    <input type="password" id="Password" name="password">
                    <span class="error"><?php echo $PasswordError; ?></span>
                </div>
            </div>
 
            <div class="field-row">
                <label for="Address">Address</label>
                <div class="input-group">
                    <input type="text" id="Address" name="Address" value="<?php echo htmlspecialchars($Address); ?>">
                    <span class="error"><?php echo $AddressError; ?></span>
                </div>
            </div>
 
            <input type="submit" id="submit" value="Register">
        </form>
    </body>
</html>