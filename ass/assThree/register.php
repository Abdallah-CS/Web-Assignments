<?php 
session_start();
require 'dbconfig.inc.php';

$user_errors = [];
$field_errors = [];
$forminput = [

    'first_name'  => '',
    'last_name'  => '',
    'email'  => '',
    'mobile'  => '',
    'dob'  => '',
    'flat'  => '',
    'street'  => '',
    'city'  => '',
    'country'  => '',
    'postal_code'  => '',
    'role'  => 'Customer',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $forminput['first_name'] = trim($_POST['first_name'] ?? '');
    $forminput['last_name'] = trim($_POST['last_name'] ?? '');
    $forminput['email'] = trim($_POST['email'] ?? '');
    $forminput['mobile'] = trim($_POST['mobile'] ?? '');
    $forminput['dob'] = trim($_POST['dob'] ?? '');
    $forminput['flat'] = trim($_POST['flat'] ?? '');
    $forminput['street'] = trim($_POST['street'] ?? '');
    $forminput['city'] = trim($_POST['city'] ?? '');
    $forminput['country'] = trim($_POST['country'] ?? '');
    $forminput['postal_code'] = trim($_POST['postal_code'] ?? '');
    $forminput['role'] = trim($_POST['role'] ?? 'Customer');
    $password = trim($_POST['password'] ?? '');
    $confirm_password  = trim($_POST['confirm_password'] ?? '');


    if ($forminput['first_name'] === '') {
         $user_errors[] = "You must fill first name.";
         $field_errors['first_name'] = true;
    }
    if ($forminput['last_name'] === '') {
         $user_errors[] = "You must fill last name.";
         $field_errors ['last_name'] = true;
    }

    if ($forminput['email'] === '') {
         $user_errors[] = "You must fill email.";
        $field_errors['email'] = true;
    }

    if ($forminput['mobile'] === '') {
         $user_errors[] = "You must fill mobile number.";
        $field_errors['mobile'] = true;
    }
    if ($forminput['dob'] === '') {
         $user_errors[] = "You must fill Date Of Birth.";
         $field_errors['dob'] = true;
    }
    if ($forminput['street'] === '') {
         $user_errors[] = "You must fill street name.";
         $field_errors['street'] = true;   
    }
    if ($forminput['city'] === '') {
         $user_errors[] = "You must fill city name.";
         $field_errors['city'] = true;
    }
    if ($forminput['country'] === '') {
         $user_errors[] = "You must fill country name.";
         $field_errors['country'] = true;
    }
    if ($forminput['postal_code'] === '') {
         $user_errors[] = "You must fill postal code.";
         $field_errors['postal_code'] = true;    
    }
    if ($password === '') {
         $user_errors [] = "You must fill the password";
         $field_errors['password'] = true;
    }
    if ($confirm_password === '') {
         $user_errors [] = "please confirm your password";
         $field_errors['confirm_password'] = true;
    }

    if ($forminput['email'] !== '' && !filter_var($forminput['email'], FILTER_VALIDATE_EMAIL)){

            $user_errors[] = "The email have a problem please enter it again";
            $field_errors['email'] = true;
    }

    if ($forminput['email'] !== '' && filter_var($forminput['email'], FILTER_VALIDATE_EMAIL)){

            $st = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
            $st->execute([':email'=> $forminput['email']]);
            if($st->fetch()) {
                  $user_errors[] = "this email address is already registered";  
                  $field_errors['email'] = true;
            } 
        }
        
    if ($forminput['dob'] !== '') {

            $dob = date_create($forminput['dob']);
            $dob_of_today = date_create(date('Y-m-d'));

        if (!$dob || $dob >= $dob_of_today) {

                $user_errors[] = "Date of birth must be less than today date of birth.";
                $field_errors['dob'] =  true;
        } else {

            $user_age = date_diff ($dob, $dob_of_today)->y;
            if ($user_age < 18) {

                $user_errors[] = "the user age must be grater than 18 years old to register";
                $field_errors['dob'] = true;
            }

        }

    }    

    if ($forminput['postal_code'] !== '') {

            if (!ctype_digit($forminput['postal_code']) || strlen($forminput['postal_code']) != 6){

                    $user_errors[] = "The Postal Code must be 6 digit only";
                    $field_errors['postal_code'] = true;
            }

    }


    if ($password !== '' && $confirm_password !== '' && $password !== $confirm_password) {

        $user_errors[] = "the password and confirm password are not the same.";
        $field_errors['password'] = true;
        $field_errors['confirm_password'] = true;
    }


    if (empty($user_errors)) {

        do {

            $user_id = strval(rand(1000000000, 9999999999));
            $st = $pdo->prepare("SELECT user_id FROM users WHERE user_id = :user_id");
            $st->execute([':user_id' => $user_id]);

        } while ($st->fetch());

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $st = $pdo->prepare("

            INSERT INTO users (user_id, first_name, last_name, email, mobile, dob, flat, street, city, country, postal_code, password, role) VALUES
            (:user_id, :first_name, :last_name, :email, :mobile, :dob, :flat, :street, :city, :country, :postal_code, :password, :role)
        ");

        $st->execute([

            ':user_id'  => $user_id,
            ':first_name' => $forminput['first_name'],
            ':last_name' => $forminput['last_name'],
            ':email' => $forminput['email'],
            ':mobile' => $forminput['mobile'],
            ':dob' => $forminput['dob'],
            ':flat' => $forminput['flat'],
            ':street' => $forminput['street'],
            ':city' => $forminput['city'],
            ':country' => $forminput['country'],
            ':postal_code' => $forminput['postal_code'],
            ':password' => $hashed_password,
            ':role'  => $forminput['role'],
        ]);

        require_once 'header.inc.php';

        ?>

        <main>

            <h2> Registration Successfull </h2>
            <p> Welcome, <Strong> <?php echo htmlspecialchars($forminput['first_name']); ?> </strong> </p>
            <p> Your User ID is: <Strong> <?php echo htmlspecialchars($user_id); ?> </strong> </p>
            <p> please save your User ID for your records. </p>
            <p> <a href="login.php">  press her to Login </a> </p>

    </main>
    <?php    
     
    require_once 'footer.inc.php';
    exit; 

    }

}


require_once 'header.inc.php';

?>

<div class="page-wrapper">  

<main> 

    <h2> Create Your Account </h2>
    <p> PLease fill out the form below to join the OlivaRoots community.</p>

    <?php if (!empty($user_errors)): ?>

        <section class="errors"> 
            <h3> Please fix the errors to join to our community:</h3>
            <ul>
                <?php foreach ($user_errors as $error): ?>
                    <li> <?php echo htmlspecialchars($error); ?> </li>
                <?php endforeach; ?>
                
            </ul>
            
            </section>
    <?php endif; ?>
    
    <form class="register_form" method="POST" action="register.php">

            <fieldset class="register_fieldset">
                <legend class="register_legend">Personal Information</legend>

                <p>
                    <label for="first_name"> First Name: </label>
                    <input type="text" id="first_name" name="first_name"
                        value="<?php echo htmlspecialchars($forminput['first_name']); ?>"
                        class="<?php echo isset($field_errors['first_name']) ? 'input-error' : ''; ?>" required>

                </p>      
                
                <p>
                    <label for="last_name"> Last Name: </label>
                    <input type="text" id="last_name" name="last_name"
                          value="<?php echo htmlspecialchars($forminput['last_name']); ?>"
                          class="<?php echo isset($field_errors['last_name']) ? 'input-error' : ''; ?>" required>


                </p>      

                <p>
                    <label for="email"> Email Address: </label>
                    <input type="email" id="email" name="email"
                         value="<?php echo htmlspecialchars($forminput['email']); ?>"
                         class="<?php echo isset($field_errors['email']) ? 'input-error' : ''; ?>" required>



                </p>      

                <p>
                    <label for="mobile"> Mobile Number: </label>
                    <input type="text" id="mobile" name="mobile"
                          value="<?php echo htmlspecialchars($forminput['mobile']); ?>"
                          class="<?php echo isset($field_errors['mobile']) ? 'input-error' : ''; ?>" required>



                </p>      

                <p>
                    <label for="dob"> Date Of Birth: </label>
                    <input type="date" id="dob" name="dob"
                         value="<?php echo htmlspecialchars($forminput['dob']); ?>"
                         class="<?php echo isset($field_errors['dob']) ? 'input-error' : ''; ?>" required>



                </p>      

                <p>
                    <label for="role"> Role: </label><br>
                    <input type="radio" id="role_customer" name="role" value="Customer"
                        <?php echo ($forminput['role'] === 'Customer') ? 'checked' : ''; ?>>
                        <label for="role_customer">Customer</label>

                    <input type="radio" id="role_employee" name="role" value="Employee"
                        <?php echo ($forminput['role'] === 'Employee') ? 'checked' : ''; ?>>
                        <label for="role_employee">Employee</label>     

                </p>      
                    
                </fieldset>
                
                <fieldset class="register_fieldset"> 
                    <legend class="register_legend"> Address Information </legend>

                <p>
                      
                        <label for="flat">Flat(Unit No) (Optional):</label>
                        <input type="text" id="flat" name="flat"
                           value="<?php echo htmlspecialchars($forminput['flat']); ?>"
                           class="<?php echo isset($field_errors['flat']) ? 'input-error' : ''; ?>">

                </p>
                
                <p>
                      
                        <label for="street">Street Name:</label>
                        <input type="text" id="street" name="street"
                            value="<?php echo htmlspecialchars($forminput['street']); ?>"
                            class="<?php echo isset($field_errors['street']) ? 'input-error' : ''; ?>" required>

                </p>

                <p>
                      
                        <label for="city">City Name:</label>
                        <input type="text" id="city" name="city"
                            value="<?php echo htmlspecialchars($forminput['city']); ?>"
                            class="<?php echo isset($field_errors['city']) ? 'input-error' : ''; ?>" required>

                </p>

                <p>
                      
                        <label for="country">Country Name:</label>
                        <input type="text" id="country" name="country"
                            value="<?php echo htmlspecialchars($forminput['country']); ?>"
                            class="<?php echo isset($field_errors['country']) ? 'input-error' : ''; ?>" required>

                </p>

                <p>
                      
                        <label for="postal_code">Postal Code:</label>
                        <input type="text" id="postal_code" name="postal_code"
                             value="<?php echo htmlspecialchars($forminput['postal_code']); ?>"
                             class="<?php echo isset($field_errors['postal_code']) ? 'input-error' : ''; ?>" required>

                </p>

                </fieldset>

                <fieldset class="register_fieldset">
                    <legend class="register_legend"> Account Security</legend>

                <p>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"
                    class="<?php echo isset($field_errors['password']) ? 'input-error' : ''; ?>" required>
                </p>

                 <p>
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                    class="<?php echo isset($field_errors['confirm_password']) ? 'input-error' : ''; ?>" required>
                </p>

                </fieldset>

                <p> 
                    <input type="submit" class="submit" value="Create Account">

                </p>
                
                </form>

              </div> 

            </main>  

            <?php require_once 'footer.inc.php'; ?>            


                
                

 
            