<?php 
session_start();
require_once 'dbconfig.inc.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['redirect_url'] = 'checkout.php';
    header('Location: login.php');
    exit;
} 

if (empty($_SESSION['basket'])) {

    header('Location: basket.php');
    exit;
}

$errors = [];
$user_input = [

    'cardholder_name' => '',
    'card_number' => '',
    'expiry_month' => '',
    'expiry_year' => '',    
    'cvv' => '',
];

$curr_year = (int) date('Y');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_input['cardholder_name'] = trim($_POST['cardholder_name'] ?? '');
    $user_input['card_number'] = trim($_POST['card_number'] ?? '');
    $user_input['expiry_month'] = trim($_POST['expiry_month'] ?? '');
    $user_input['expiry_year'] = trim($_POST['expiry_year'] ?? '');
    $user_input['cvv'] = trim($_POST['cvv'] ?? '');

    if ($user_input['cardholder_name'] === '') {

            $errors[] = "Cardholder name is required";
    }

    if ($user_input['card_number'] === '' || !ctype_digit($user_input['card_number']) || strlen($user_input['card_number']) !== 16){


        $errors[] = "Card number must be exactly 16 digits";
    }

    if ($user_input['expiry_month'] === '') {

        $errors[] = "Expier month is required";
    }

     if ($user_input['expiry_year'] === '') {

        $errors[] = "Expier year is required";
    }
    
     if ($user_input['cvv'] === '' || !ctype_digit($user_input['cvv']) || strlen($user_input['cvv']) !== 3) {

        $errors[] = "Cvv must be exactly 3 digits";
    }

    if (empty($errors)) {

        $ordertotal = 0;
        foreach ($_SESSION['basket'] as $item) {

             $ordertotal = $ordertotal + $item['unit_price'] * $item['quantity'];   
        }

        do {

            $order_id = strval(rand(1000000000, 9999999999));
            $chkstmt = $pdo->prepare("SELECT order_id FROM orders WHERE order_id = :order_id");
            $chkstmt->execute([':order_id' => $order_id]);
            
        } while ($chkstmt->fetch());

        $orderstmt = $pdo->prepare("
            INSERT INTO orders (order_id, user_id, order_date, total)
            VALUES (:order_id, :user_id, :order_date, :total)
        ");

        $orderstmt->execute([

            ':order_id' => $order_id,
            ':user_id' => $_SESSION['user_id'],
             ':order_date' => date('Y-m-d H:i:s'),
             ':total' => $ordertotal,   
        ]);

        $itemstmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity)
            VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity)
        ");

        foreach ($_SESSION['basket'] as $item) {

            $itemstmt->execute([

                ':order_id' => $order_id,
                ':product_id' => $item['product_id'],
                ':product_name' => $item['product_name'],
                ':unit_price' => $item['unit_price'],
                ':quantity' => $item['quantity'],
            ]);
        }

        unset($_SESSION['basket']);
        
        require_once 'header.inc.php';
        ?>

        <main> 
            <h2> Order Placed Successfully</h2>
            <p> Thank you <strong> <?php echo htmlspecialchars($_SESSION['first_name']);?></strong></p>
            <p> Your Order ID is: <strong> <?php echo htmlspecialchars($order_id); ?> </strong></p>
            <p> Order Total: <strong><?php echo number_format($ordertotal, 2); ?></strong></p>
            <p> <a href="products.php"> Continue Shopping</a></p>
        </main>

        <?php

        require_once 'footer.inc.php';
        exit;
    }
}

require_once 'header.inc.php';
?>

<diV class="page-wrapper">  

<main> 
    <h2> Checkout </h2>

    <section class="order_summary"> 
        <h3> Order Summary </h3>
        <table border="1">
            <thead>
                <tr>
                    <th> Image</th>
                    <th> Product Name</th>
                    <th> Unit Price</th>
                    <th> Quantity</th>
                    <th> Line Total</th>
                </tr>
            </thead>
            
            <tbody> 

            <?php
            $baskettotal = 0;
            foreach ($_SESSION['basket'] as $item) :

                $linetotal = $item['unit_price'] * $item['quantity'];
                $baskettotal = $baskettotal + $linetotal;
                ?>

                <tr> 
                    <td> 
                        <img src="Images/<?php echo htmlspecialchars($item['default_photo']); ?>"
                            alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="60">

                    </td>

                    <td> <?php echo htmlspecialchars( $item['product_name']); ?> </td>
                    <td> <?php echo number_format( $item['unit_price'], 2); ?> </td>
                    <td> <?php echo (int) $item['quantity']; ?> </td>
                    <td> <?php echo number_format($linetotal, 2); ?> </td>

                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
        <p> <strong> Total: $<?php echo number_format($baskettotal, 2); ?> </strong></p>
    </section>

    <?php if (!empty($errors)): ?>

        <section class="errors">
            <h3> Please fix the following errors: </h3>
            <ul> 
                <?php foreach ($errors as $error) : ?>
                    <li> <?php echo htmlspecialchars($error); ?> </li>
                    <?php endforeach; ?>

            </ul>
        </section>
        <?php endif; ?>

        <section class="payment_section"> 
            <h3> Payment Information </h3>
            <form class="register_form" method="POST" action="checkout.php"> 

            <fieldset class="register_fieldset">
                    <legend class="register_legend"> Credit Card Details</legend>

                    <p> 
                        <label for="cardholder_name"> Cardholder Name:</label>
                        <input type="text" id="cardholder_name" name="cardholder_name"
                        value="<?php echo htmlspecialchars($user_input['cardholder_name']); ?>" required>
                    </p>

                     <p> 
                        <label for="card_number"> Card Number (16 digits):</label>
                        <input type="text" id="card_number" name="card_number"
                        value="<?php echo htmlspecialchars($user_input['card_number']); ?>"
                        maxlength="16" required>
                    </p>

                    <p> 
                        <label for="expiry_month"> Expiry Month:</label>
                        <select id="expiry_month" name="expiry_month" required>
                        <option value="">Select Month</option>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo sprintf('%02d', $m); ?>"
                                <?php echo ($user_input['expiry_month'] === sprintf('%02d', $m)) ? 'selected' : ''; ?>>
                                <?php echo sprintf('%02d', $m); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </p>

                  <p> 
                        <label for="expiry_year"> Expiry Year:</label>
                        <select id="expiry_year" name="expiry_year" required>
                        <option value="">Select Year</option>
                        <?php for ($y = $curr_year; $y <= $curr_year + 10; $y++): ?>
                                <option value="<?php echo $y; ?>"
                                <?php echo ($user_input['expiry_year'] == $y) ? 'selected' : ''; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </p>

                <p> 
                    <label for="cvv"> CVV (3 digits):</label>
                    <input type="text" id="cvv" name="cvv"
                    value="<?php echo htmlspecialchars($user_input['cvv']); ?>"
                    maxlength="3" required>
                </p>

            </fieldset>

            <p> 
                <input class="submit" type="submit" value="Place Order"> 

            </p>

            </form>
        </section>

        <p> <a href="basket.php"> Back yo Basket</a></p>
</div>
        
</main>

<?php require_once 'footer.inc.php'; ?>
