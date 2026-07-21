<?php

if (session_status() === PHP_SESSION_NONE) {

         session_start(); 
  }
  
require_once 'dbconfig.inc.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {

    header('Location: products.php');
    exit;
} 

$user_errors = [];
$user_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_email = trim($_POST['email'] ?? '');
    $user_pass = trim($_POST['password'] ?? '');

    if ($user_email === ''){

        $user_errors [] = "you must fill the eamil";
    }

    if ($user_pass === '') {

        $user_errors [] = "you must fill the password";
    }

    if (empty($user_errors)) {

        $st = $pdo ->prepare("SELECT * FROM users WHERE email = :email");
        $st ->execute([':email' => $user_email]);
        $user = $st->fetch();
      
    if ($user && password_verify($user_pass, $user['password'])) {      
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];


            if (isset($_SESSION['redirect_url'])) {

                  $redirect = $_SESSION['redirect_url'];
                  unset($_SESSION['redirect_url']);
                  header('Location: ' . $redirect);  
                  exit;  
            }

            header('Location: products.php');
            exit;

        } else {

            $user_errors [] = "you have an error in email or password please try again";
        }

    }


}

require_once 'header.inc.php';
?>

<div class="page-wrapper">  

<main> 

    <h2> Login to Your Account </h2>

    <?php if (!empty($user_errors)): ?>

        <section>

            <h3> please fix these errors: </h3>
            <ul> 

                <?php foreach ($user_errors as $error): ?> 
                    
                    <li> <?php echo htmlspecialchars($error); ?> </li>
                <?php endforeach; ?>
            </ul>
            
        </section>

        <?php endif; ?>

        <form method="POST" action="login.php">

                <fieldset>
                    
                    <legend> Account login </legend>

                    <p> 

                        <label for="email"> Email Address:</label>
                        <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($user_email); ?>" required>
                    </p>
                    
                    <p>
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </p>

                </fieldset>

                <p> 
                    <input type="submit" value="Login">
                </p>   

                </form>

                <p> if you dont have an account <a href="register.php"> make an Account from her</a> </p>
                
                </div>   
            </main>

<?php require_once 'footer.inc.php'; ?>


    