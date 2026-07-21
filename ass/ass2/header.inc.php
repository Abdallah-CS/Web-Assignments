<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> OlivaRoots </title>
    <link rel="stylesheet" href="../assThree/style.css">
</head>

<body>

    <header class="head">

        <div class="container_for_logo">  

            <figure>
                <img class="logo" src="../ass1/images/Shop_Logo.png" alt="OlivaRoots Logo" name="Logo" title="this is the logo for our shop"
                width="270" height="220">
            </figure>

            <h1 class="name_of_store"> OlivaRoots Shop </h1>
        </div>

            <?php 

            if (isset ($_SESSION['logged_in']) && $_SESSION['logged_in'] === true  ): ?>
            <p class="information_of_user">
                Welcome, <strong> <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . 
                $_SESSION['last_name']); ?></strong>
                | Role: <strong> <?php echo htmlspecialchars($_SESSION['role']); ?> </strong>
            </p>
            <?php endif; ?>

            <nav class="nav">

                <a href="products.php"> Products </a> 

                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true ): ?>
                    <a href="basket.php"> Basket</a> 
                    <a href="logout.php"> Logout</a>
                <?php else: ?>
                    
                    <a href="register.php"> Register</a> 
                    <a href="login.php"> Login</a> 
                    <a href="basket.php"> Basket</a>

                <?php endif; ?>
                
                 <a href="../ass1/contact.html"> Contact Us </a>

            </nav>       
</header>

