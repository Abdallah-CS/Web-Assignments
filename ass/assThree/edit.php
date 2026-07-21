<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'Employee') {

        header('Location: login.php');
        exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header('Location: products.php');   
    exit;
}

$product_id = (int)$_GET['id'];

$sql = "SELECT * FROM products WHERE product_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $product_id]);
$product = $stmt->fetch();

if(!$product) {

    require_once 'header.inc.php';
    echo "<main><p>Product not found. <a href='products.php'>Back to Products</a></p></main>";
    require_once 'footer.inc.php';
    exit;
}   

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $post_product_id = (int)($_POST['product_id'] ?? 0);

    $price = trim($_POST['price'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $default_photo = trim($_POST['default_photo'] ?? '');

    if($price === '' || !is_numeric($price) || (float)$price <=0) {

        $errors[] = "price must be a positive number";
    }
    
    if($quantity === '' || !ctype_digit($quantity) || (int)$quantity <0) {

        $errors[] = "Quantity must be a non_negative integer";
    }
    
    if($description === '') {

        $errors[] = "Description is required";
    }
    
     if (!in_array($default_photo, ['1', '2', '3'])) {
        $errors[] = "Please select a valid default photo.";
    }


    if(empty($errors)) {

        $photoNames = [

            1 => $product['photo1'],
            2 => $product['photo2'],
            3 => $product['photo3'],
        ];

        for ($i = 1; $i<=3; $i++) {

                if (isset($_FILES['photo' . $i]) && $_FILES['photo' . $i]['error'] === UPLOAD_ERR_OK) {

                    if($_FILES['photo' . $i]['type'] !== 'Image/jpeg') {

                        $errors[] = "photo $i must be a JPEG image.";
                        continue;
                    }

                    $fileName = $post_product_id . '_' . $i . '.jpeg';
                    $targetPath = 'Images/' . $fileName;

                    if(move_uploaded_file($_FILES['photo' . $i]['tmp_name'], $targetPath)) {

                        $photoNames[$i] = $fileName;

                    } else {

                            $errors[] = "Failed to upload photo $i.";
                    }
                }
        }

        if (empty($errors)) {

             $defaultPhotoName = $photoNames[(int)$default_photo];
              $updateStmt = $pdo->prepare("UPDATE products SET price = :price, quantity = :quantity,description = :description,
                    photo1 = :photo1,photo2 = :photo2,photo3 = :photo3,default_photo = :default_photo
                WHERE product_id = :product_id");  
                
                $updateStmt->execute([
                ':price'         => (float)$price,
                ':quantity'      => (int)$quantity,
                ':description'   => $description,
                ':photo1'        => $photoNames[1],
                ':photo2'        => $photoNames[2],
                ':photo3'        => $photoNames[3],
                ':default_photo' => $defaultPhotoName,
                ':product_id'    => $post_product_id,
                ]);

                $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :id");
                $stmt ->execute([':id' => $post_product_id]);
                $product = $stmt->fetch();

                require_once 'header.inc.php';
                ?>

                <main>

                    <h2> Product Updated Successfully</h2>
                   <p>Product <strong><?php echo htmlspecialchars($product['product_name']); ?></strong> has been updated.</p>
                     <p><a href="view.php?id=<?php echo $post_product_id; ?>">View Product</a> |
                   <a href="products.php">Back to Products</a></p>
                </main>
                <?php

                require_once 'footer.inc.php';
                exit;
        }

    }

    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch();
}

require_once 'header.inc.php';
?>

<main> 
    <h2> Edit Product</h2>
    <?php if (!empty($errors)): ?>
        <section>
            <h3> Please fix the following errors:</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo $product_id; ?>" enctype="multipart/form-data">

        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <fieldset>
                    <legend> Product Information</legend>
                    
                    <p> 
                        <label for="product_id">Product ID:</label>
                        <input type="text" id="product_id" value="<?php echo htmlspecialchars($product['product_id']); ?>" disabled>
            </p>

            <p> 
                <label for="product_name"> Product Name: </label>
                <input type="text" id="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" disabled>
            </p>

            <p>
                <label for="category"> Category:</label>
                <input type="text" id="category" value="<?php echo htmlspecialchars($product['category']); ?>" disabled>
            </p>
            
            <p> 
                 <label for="rating"> Rating:</label>
                <input type="text" id="rating" value="<?php echo htmlspecialchars($product['rating']); ?>" disabled>
            </p>

             <label for="price"> Price ($):</label>
             <input type="number" id="price" name="price" step="0.01" min="0.01"
                    value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </p>
                    
            <p>
             <label for="quantity"> Quantity ($):</label>
             <input type="number" id="quantity" name="quantity" min="0"
                    value="<?php echo htmlspecialchars($product['quantity']); ?>" required>
            </p>

             <p>
             <label for="description"> Description ($):</label>
             <textarea id="description" name="description" rows="5" cols="40" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </p>

                </fieldset>
            <fieldset>
                <legend> Product Photo</legend>

                <p> 
                    <strong> Current Photo:</strong><br>
                    <img src="Images/<?php echo htmlspecialchars($product['photo1']); ?>" alt="photo 1" width="100"> 
                    <img src="Images/<?php echo htmlspecialchars($product['photo2']); ?>" alt="photo 2" width="100">
                    <img src="Images/<?php echo htmlspecialchars($product['photo3']); ?>" alt="photo 3" width="100"> 
                </p>

                <p>
                    <strong> Default Photo: </strong><br>
                    <input type="radio" id="default1" name="default_photo" value="1"
                    <?php echo ($product['default_photo'] === $product['photo1']) ? 'checked' : ''; ?>>

                    <label for="default1"> Photo 1 </label>
                     <input type="radio" id="default2" name="default_photo" value="2"
                    <?php echo ($product['default_photo'] === $product['photo2']) ? 'checked' : ''; ?>>
                    
                    <label for="default2"> Photo 2 </label>
                     <input type="radio" id="default3" name="default_photo" value="3"
                    <?php echo ($product['default_photo'] === $product['photo3']) ? 'checked' : ''; ?>>

                     <label for="default3">Photo 3</label>

                </p>
                <p>
                     <label for="photo1">Replace Photo 1 (optional, JPEG only):</label>
                     <input type="file" id="photo1" name="photo1" accept="Image/jpeg">
                </p>

                  <p>
                     <label for="photo2">Replace Photo 2 (optional, JPEG only):</label>
                     <input type="file" id="photo2" name="photo2" accept="Image/jpeg">
                </p>

                  <p>
                     <label for="photo3">Replace Photo 3 (optional, JPEG only):</label>
                     <input type="file" id="photo3" name="photo3" accept="Image/jpeg">
                </p>

            </fieldset>

            <p> 
                <input type="submit" value="Save Changes">
            </p>

    </form>

    <p><a href="view.php?id=<?php echo $product_id; ?>">Back to Product</a> |
       <a href="products.php">Back to Products</a>
    </p>

</main>

<?php require_once 'footer.inc.php'; ?>





                </p>
    


