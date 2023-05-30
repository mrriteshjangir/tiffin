<?php
require_once './env.php';
require_once './db-config.php';
require_once './db-ops.php';
require_once './functions/validations.php';
require_once './functions/utils.php';

// this page name
$thisPage = "login";

// Initialize variables
$name = $email = $password = "";

if (isset($_POST['signin'])) {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    // Validate form data (you can add more validation if needed)
    $errList = array();
    $errList = signInValid();

    if (!count($errList)) {
        $query = "SELECT * FROM mark WHERE email = '$email'";
        $data = fetchTableData($query);

        if (!empty($data) && $data[0]["email"] === $email) {
            if (password_verify($password, $data[0]["userkey"])) {
                // Successful login
                session_start();
                $_SESSION["userID"] = $data[0]["markId"];

                // Check if "Save Me" checkbox is clicked
                if (isset($_POST["saveMe"])) {
                    // Set a cookie named "userID" with a value of $data[0]["markId"] that expires in 30 days
                    $encryptedCookie = encryptIt($data[0]["markId"]);
                    setcookie("userID", $encryptedCookie, time() + (30 * 24 * 60 * 60));
                }

                $message = "Login successful.";
                generateAlert("Success", $message, "success", "./index.php");

                exit();
            } else {
                // Incorrect password
                $message = "Incorrect password.";
            }
        } else {
            // User not found
            $message = "User not found.";
        }
        generateAlert("Error", $message, "error", "./login.php");
        exit();
    }
}

if (isset($_POST['signup'])) {
    // Retrieve form data

    $id = generateUniqueId(); // Generate a unique ID
    $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Validate form data (you can add more validation if needed)
    $errList = array();
    $errList = signupValid();

    if (!count($errList)) {

        if (!empty($email)) {
            $query = "SELECT * FROM mark WHERE email = '$email'";
            $data = fetchTableData($query);
            if (!empty($data)) {
                $message = "Email already exists.";
                generateAlert("Error", $message, "error", "./login.php");
                exit();
            }
        }

        $table = "mark";
        $data = [
            "markId" => $id,
            "username" => $name,
            "email" => $email,
            "userkey" => $hashedPassword
        ];

        if (insertRecord($table, $data)) {
            $latestId = getLatestId("mark", "markid");

            $message = "Account created successfullwith ID: $latestId";
            generateAlert("Success", $message, "success", "./index.php");
            exit();
        } else {
            $message = "Something went wrong.";
            generateAlert("Error", $message, "error", "./login.php");
            exit();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title><?php echo ucfirst($thisPage) . ' | ' . PROJECT_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <script>
        addEventListener("load", function() {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <link rel="stylesheet" href="assets/login/css/style.css" type="text/css" media="all">
    <link rel="stylesheet" href="assets/login/css/font-awesome.css" type="text/css" media="all">
    <link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
    <style>
        .hidden {
            display: none;
        }

        .toggle {
            cursor: pointer;
            color: white;
        }

        .checkbox {
            color: white;
        }
    </style>
</head>

<body>

    <h1 class="title-agile text-center toggle-heading">Sign in form</h1>
    <div class="content-w3ls toggle-div">
        <div class="content-bottom">
            <h2>Sign In Here</h2>

            <form action="#" method="post">
                <div class="field-group">
                    <span class="fa fa-envelope" aria-hidden="true"></span>
                    <div class="wthree-field">
                        <input name="email" value="<?php echo $email; ?>" type="email" placeholder="Email">
                    </div>
                </div>
                <?php if (isset($errList['email'])) {
                    echo "<span class='text-danger'>" . $errList['email'] . "</span>";
                } ?>
                <div class="field-group">
                    <span class="fa fa-lock" aria-hidden="true"></span>
                    <div class="wthree-field">
                        <input class="password" name="password" value="<?php echo $password; ?>" onkeyup="checkPasswordStrength(this.value)" type="Password" placeholder="Password">
                    </div>
                </div>
                <?php if (isset($errList['password'])) {
                    echo "<span class='text-danger'>" . $errList['password'] . "</span>";
                } ?>

                <p class="password-message text-danger"></p>

                <ul class="list-login">
                    <li class="switch-agileits">
                        <label class="checkbox">
                            <input type="checkbox" class="show-password-checkbox">
                            <i> </i>show password</label>
                    </li>
                    <li>
                        <p class="text-right toggle">Register here !</p>
                    </li>
                    <li class="clearfix"></li>
                </ul>

                <div class="wthree-field">
                    <input class="submit-button" name="signin" type="submit" value="sign in" />
                </div>
                <ul class="list-login">
                    <li class="switch-agileits">
                        <label class="switch">
                            <input type="checkbox" name="saveMe">
                            <span class="slider round"></span>
                            keep signed in
                        </label>
                    </li>
                    <li>
                        <a href="#" class="text-right">forgot password?</a>
                    </li>
                    <li class="clearfix"></li>
                </ul>
            </form>
        </div>
    </div>

    <h1 class="title-agile text-center hidden toggle-heading">Sign up form</h1>
    <div class="content-w3ls hidden toggle-div">
        <div class="content-bottom">
            <h2>Sign up Here</h2>

            <form action="#" method="post">
                <div class="field-group">
                    <span class="fa fa-user" aria-hidden="true"></span>
                    <div class="wthree-field">
                        <input name="name" value="<?php echo $name; ?>" type="name" placeholder="Name">
                    </div>
                </div>
                <?php if (isset($errList['name'])) {
                    echo "<span class='text-danger'>" . $errList['name'] . "</span>";
                } ?>
                <div class="field-group">
                    <span class="fa fa-envelope" aria-hidden="true"></span>
                    <div class="wthree-field">
                        <input name="email" value="<?php echo $email; ?>" type="email" placeholder="Email">
                    </div>
                </div>
                <?php if (isset($errList['email'])) {
                    echo "<span class='text-danger'>" . $errList['email'] . "</span>";
                } ?>
                <div class="field-group">
                    <span class="fa fa-lock" aria-hidden="true"></span>
                    <div class="wthree-field">
                        <input class="password" name="password" value="<?php echo $password; ?>" onkeyup="checkPasswordStrength(this.value)" type="Password" placeholder="Password">
                    </div>
                </div>
                <?php if (isset($errList['password'])) {
                    echo "<span class='text-danger'>" . $errList['password'] . "</span>";
                } ?>

                <p class="password-message text-danger"></p>

                <ul class="list-login">
                    <li class="switch-agileits">
                        <label class="checkbox">
                            <input type="checkbox" class="show-password-checkbox">
                            <i> </i>show password</label>
                    </li>
                    <li>
                        <p class="text-right toggle">Login here !</p>
                    </li>
                    <li class="clearfix"></li>
                </ul>

                <div class="wthree-field">
                    <input class="submit-button" name="signup" type="submit" value="sign up" />
                </div>
            </form>
        </div>
    </div>

    <div class="copyright text-center">
        <p>© 2018 Food Sign In Form. All rights reserved | Design by
            <a href="http://w3layouts.com">W3layouts</a>
        </p>
    </div>

    <script>
        function checkPasswordStrength(password) {
            // Regular expressions to match password criteria
            var hasUpperCase = /[A-Z]/.test(password);
            var hasLowerCase = /[a-z]/.test(password);
            var hasNumber = /\d/.test(password);
            var hasSpecialChar = /[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(password);

            // Determine the password requirements
            var message = '';

            // Check each requirement using switch-case
            switch (true) {
                case !hasUpperCase:
                    message = 'at least one uppercase letter';
                    break;
                case !hasLowerCase:
                    message = 'at least one lowercase letter';
                    break;
                case !hasNumber:
                    message = 'at least one number';
                    break;
                case !hasSpecialChar:
                    message = 'at least one special character';
                    break;
            }

            // Display the password message
            var passwordMessages = document.querySelectorAll('.password-message');
            passwordMessages.forEach(function(passwordMessage) {
                passwordMessage.textContent = message;
            });

            // Disable the submit button if requirements are not met
            var submitButtons = document.querySelectorAll('.submit-button');
            submitButtons.forEach(function(submitButton) {
                if (message !== '') {
                    submitButton.disabled = true;
                } else {
                    submitButton.disabled = false;
                }
            });

        }

        // Get references to the elements
        const headings = document.querySelectorAll('.toggle-heading');
        const divs = document.querySelectorAll('.toggle-div');
        const toggler = document.querySelectorAll('.toggle');

        // Function to toggle div and heading
        function toggleDivAndHeading(showDiv, hideDiv, showHeading, hideHeading) {
            showDiv.style.display = 'block';
            hideDiv.style.display = 'none';
            showHeading.style.display = 'block';
            hideHeading.style.display = 'none';

            document.querySelectorAll('form').forEach(function(form) {
                form.reset();
            });
            document.querySelectorAll('.password-message').forEach(function(passwordMessage) {
                passwordMessage.textContent = '';
            });
        }

        toggler.forEach(function(button, index) {
            button.addEventListener('click', function() {
                const showDiv = divs[index === 0 ? 1 : 0];
                const hideDiv = divs[index];
                const showHeading = headings[index === 0 ? 1 : 0];
                const hideHeading = headings[index];
                toggleDivAndHeading(showDiv, hideDiv, showHeading, hideHeading);
            });
        });


        function togglePasswordVisibility() {
            var checkboxes = document.querySelectorAll('.show-password-checkbox');
            var passwordInputs = document.querySelectorAll('.password');

            checkboxes.forEach(function(checkbox, index) {
                var passwordInput = passwordInputs[index];
                if (checkbox.checked) {
                    passwordInput.type = 'text';
                } else {
                    passwordInput.type = 'password';
                }
            });
        }

        var showPasswordCheckboxes = document.querySelectorAll('.show-password-checkbox');
        showPasswordCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('click', togglePasswordVisibility);
        });
    </script>

</body>

</html>