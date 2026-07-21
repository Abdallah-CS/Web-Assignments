<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header('Location: products.php');   
    exit;
}

$product_id = (int)$_GET['id'];

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        $_SESSION['redirect_url'] = 'add_to_basket.php?id=' . $product_id;
        header('Location: login.php');
        exit;
}

if ($_SESSION['role'] === 'Employee') {

    header('Location: products.php');
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :id");
$stmt->execute([':id' => $product_id]);
$product = $stmt->fetch();

if(!$product) {

    require_once 'header.inc.php';
    echo "<main><p>Product not found. <a href='products.php'>Back to Products</a></p></main>";
    require_once 'footer.inc.php';
    exit;
}   

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $quantity = trim($_POST['quantity'] ?? '');

    if ($quantity === '' || !ctype_digit($quantity) || (int) $quantity <= 0) {

            $errors[] = "Quantity must be a positive integer";
    }

if (empty($errors)) {

    $qty = (int) $quantity;
    $stockStmt = $pdo->prepare("SELECT quantity FROM products WHERE product_id = :id");
    $stockStmt->execute([':id' => $product_id]);
    $stock = $stockStmt->fetch();

    if ($qty > (int)$stock['quantity']) {

        $errors[] = "Requested quantity exceeds available stock (" . $stock['quantity'] . " available).";
    }

}


if (empty($errors)) {


    if (!isset($_SESSION['basket'])) {

        $_SESSION['basket'] = [];
    }

    if(isset($_SESSION['basket'][$product_id])) {

        $newQty = $_SESSION['basket'][$product_id]['quantity'] + $qty;

        if ($newQty > (int)$stock['quantity']) {

            $errors [] = "Total quantity in basket would exceed available stock (" . $stock['quantity'] . " available).";
        }else {

            $_SESSION['basket'][$product_id]['quantity'] = $newQty;
            header('Location: basket.php');
            exit;
        }    

    } else {

        $_SESSION['basket'][$product_id] = [

            'product_id' => $product_id,
            'product_name' => $product['product_name'],
            'unit_price' => $product['price'],
            'quantity' => $qty,
            'default_photo' => $product['default_photo'],
        ];

        header('Location: basket.php');
        exit;
    }

}

}

require_once 'header.inc.php';
?>

<main> 
    <h2> Add to Basket</h2>

    <?php if (!empty($errors)): ?>
        <section> 
            <h3> Please fix the following errors:</h3>
            <ul> 
                <?php foreach ($errors as $error): ?>
                    <li> <?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
            </ul>
        </section>
        <?php endif; ?>

        <section> 
            <h3> <?php echo htmlspecialchars($product['product_name']); ?></h3>

            <figure>
                <img src="Images/<?php echo htmlspecialchars($product['default_photo']); ?>"
                alt="<?php echo htmlspecialchars($product['product_name']); ?>" width="150">
            </figure>

            <form method="POST" action="add_to_basket.php?id=<?php echo $product_id; ?>">
                <fieldset>
                    <legend> Product Details</legend>
                    <p> 
                        <label for="pid"> Product ID: </label>
                        <input type="text" id="pid" value="<?php echo htmlspecialchars($product['product_id']); ?>" disabled>
                    </p>

                    <p> 
                        <label for="pname"> Product Name: </label>
                        <input type="text" id="pname" value="<?php echo htmlspecialchars($product['product_name']); ?>" disabled>
                    </p>

                    <p> 
                        <label for="pprice"> Unit Price: </label>
                        <input type="text" id="pprice" value="<?php echo number_format($product['price'], 2); ?>" disabled>
                    </p>

                    <p> 
                        <label for="quantity"> Quantity: </label>
                        <input type="number" id="quantity" name="quantity"  min="1" max="<?php echo (int)$product['quantity']; ?>"
                        value="1" require>
                    </p>

                </fieldset>

                <p> 
                    <input type="submit" value="Add to Basket">
                </p>
            </form>
            <p> <a href="products.php">Back to Products</a></p>
        </section>
</main>
<?php require_once 'footer.inc.php';?>