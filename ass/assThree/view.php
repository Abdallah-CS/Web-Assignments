<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

$user_role = $_SESSION['role'] ?? null;
 
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    require_once 'header.inc.php';
    echo "<main><p>Error: Product not found. <a href='products.php'>Back to products</a></p></main>";
    
    require_once 'footer.inc.php';
    exit;

}

$product_id = (int)$_GET['id'];

$sql ="SELECT * FROM products WHERE product_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $product_id]);
$stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Product');
$product = $stmt->fetch();

if (!$product) {

    require_once 'header.inc.php';
    echo "<main><p>Error: Product ID <strong>" . htmlspecialchars($product_id) . "</strong> does not exist.
    <a href='products.php'>Back to Products</a></p></main>";
    require_once 'footer.inc.php';
    exit;
}

require_once 'header.inc.php';
echo '<div class="page-wrapper">';

echo $product->displayProductPage($user_role);

echo '</div>';
require_once 'footer.inc.php';

?>

