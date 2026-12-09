<?php
include "../../Controller/RegisterController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Recruiter AI Dashboard</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body>

<div class="dashboard-card">

    <div class="top-header">
        <div class="header-title">
            <h2>Create an Account</h2>
            <p>Register to access Recruiter AI Dashboard</p>
        </div>
    </div>

    <form id="registerForm" method="post" action="" novalidate>
        <fieldset class="form-fieldset">
            <legend class="form-legend">Personal Information</legend>

            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" class="form-input" placeholder="Enter your full name" value="<?php echo htmlspecialchars($Name); ?>">
                <div class="error-text"><?php echo $NameError; ?></div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email address" value="<?php echo htmlspecialchars($Email); ?>">
                <div class="error-text"><?php echo $EmailError; ?></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="e.g. 017XXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                    <div class="error-text"><?php echo $PhoneError; ?></div>
                </div>

                <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" class="form-input" placeholder="e.g. HR Manager / Recruiter" value="<?php echo htmlspecialchars($Designation); ?>">
                    <div class="error-text"><?php echo $DesignationError; ?></div>
                </div>
            </div>
        </fieldset>

        <fieldset class="form-fieldset">
            <legend class="form-legend">Account</legend>

            <div class="form-group">
                <label for="username">UserName</label>
                <input type="text" id="username" name="username" class="form-input" placeholder="Choose a username" value="<?php echo htmlspecialchars($UserName); ?>">
                <div class="error-text"><?php echo $UserNameError; ?></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter password">
                    <div class="error-text"><?php echo $PasswordError; ?></div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" placeholder="Re-enter password">
                    <div class="error-text"><?php echo $ConfirmPasswordError; ?></div>
                </div>
            </div>
        </fieldset>

        <div class="btn-group">
            <button type="submit" class="btn-submit">Register</button>
            <button type="reset" class="btn-reset">Reset</button>
        </div>
    </form>

    <div class="login-redirect">
        Already have an account? <a href="Login.php">Back in the login</a>
    </div>

</div>

</body>
</html>