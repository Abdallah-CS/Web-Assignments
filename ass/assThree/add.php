<?php
session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'Employee') {

    header('Location:login.php');
    exit;
}

$errors = [];
$user_input = [

    'product_name' => '',
    'category' => '',
    'price' => '',
    'quantity' => '',
    'rating' => '',
    'description' => '',
     'default_photo' => '1',
];

$categories = ['Embroidery', 'Olive Wood', 'Ceramics', 'Jewelry', 'Accessories', 'Home Decor'];

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_input['product_name'] = trim($_POST['product_name'] ?? '');
    $user_input['category'] = trim($_POST['category'] ?? '');
    $user_input['price'] = trim($_POST['price'] ?? '');
    $user_input['quantity'] = trim($_POST['quantity'] ?? '');
    $user_input['rating'] = trim($_POST['rating'] ?? '');
    $user_input['description'] = trim($_POST['description'] ?? '');
    $user_input['default_photo'] = trim($_POST['default_photo'] ?? '1');

}

if ($user_input['product_name'] === '') {

        $errors[] = "product name is required";
}

if ($user_input['category'] === '') {

        $errors[] = "category is required";
}

if ($user_input['description'] === '') {

        $errors[] = "description is required";
}

if ($user_input['price'] === '' || !is_numeric($user_input['price']) || (float)$user_input['price'] <= 0) {

    $errors[] = "price must be a poositve number also it is required";
}

if ($user_input['quantity'] === '' || !ctype_digit($user_input['quantity']) || (int) $user_input['quantity'] < 0) {


    $errors [] = "Quantity must be a non_negative integer";
}

if ($user_input['rating'] === '' || !is_numeric($user_input['rating']) || (float) $user_input['rating'] < 1 || (float)$user_input['rating'] > 5) {

    $errors[] = "Rating must be a number between 1 and 5.";
}

$photoerror = false;

for ($i = 1; $i <=3; $i++) {

    if (!isset($_FILES['photo' . $i]) || $_FILES['photo' . $i]['error'] !== UPLOAD_ERR_OK) {

           $errors [] = "photo $i is required.";
           $photoerror = true;

    } elseif ($_FILES['photo' . $i]['type'] !== 'image/jpeg') {

            $errors[] = "photo $i must be a JPEG image."; 
            $photoerror = true;
    }
}

if (empty($errors)) {

      $stmt = $pdo->prepare("
            INSERT INTO products (product_name, category, description, price, quantity, rating, photo1, photo2, photo3, default_photo)
            VALUES (:product_name, :category, :description, :price, :quantity, :rating, :photo1, :photo2, :photo3, :default_photo)");
            
      $stmt->execute([

         ':product_name' => $user_input['product_name'],   
         ':category' => $user_input['category'],
         ':description' => $user_input['description'],
         ':price' => (float)$user_input['price'],
         ':quantity' => (int) $user_input['quantity'],
         ':rating' => (float) $user_input['rating'],
         ':photo1' => 'temp',
         ':photo2' => 'temp',
         ':photo3' => 'temp',
         ':default_photo' => 'temp',
      ]);  

      $product_id = $pdo->lastInsertId();

      $photoNames = [];
      $uploadSuccess = true;

      for ($i = 1; $i <= 3 ; $i++) {

        $file_name = $product_id . '_' . $i . '.jpeg';
        $target_path = 'Images/' . $file_name;
      if (!move_uploaded_file($_FILES['photo' . $i]['tmp_name'], $target_path)) {

          $errors [] = "Failed to upload photo $i.";      
          $uploadSuccess = false;
          break;
      }

      $photoNames[$i] = $file_name;
}

if ($uploadSuccess == true) {

        $defaultPhotoName = $photoNames[(int)$user_input['default_photo']];

        $updatestmt = $pdo->prepare("
                UPDATE products
                SET photo1 = :photo1, photo2 = :photo2, photo3 = :photo3, default_photo = :default_photo
                WHERE product_id = :product_id");

         $updatestmt->execute([

               ':photo1' => $photoNames[1], 
               ':photo2' => $photoNames[2],
               ':photo3' => $photoNames[3],
               ':default_photo' => $defaultPhotoName,
               ':product_id' => $product_id,
         ]);       

         require_once 'header.inc.php';

?>

<main> 

    <h2> Product Added Successfully</h2>
    <p>Product <strong><?php echo htmlspecialchars($user_input['product_name']); ?></strong> has been added.</p>
     <p>Product ID: <strong><?php echo $product_id; ?></strong></p>
    <p><a href="products.php">Back to Products</a></p>
</main>

<?php 
require_once 'footer.inc.php';
exit;

     }

   }

require_once 'header.inc.php';
?>

<main> 

    <h2> Add New Product</h2>
    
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

        <form method="POST" action="add.php" enctype="multipart/form-data">
              
            <fieldset>
                <legend> Product Information </legend>

                <p>
                     <label for="product_name">Product Name:</label>
                     <input type="text" id="product_name" name="product_name"
                      value="<?php echo htmlspecialchars($user_input['product_name']); ?>" required>
                </p>


                <p> 
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"
                            <?php echo ($user_input['category'] === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p> 

               <label for="price">price ($):</label>
               <input type="number" id="price" name="price" step="0.01" min="0.01"
                    value="<?php echo htmlspecialchars($user_input['price']); ?>" required>
            </p>
            
            <p>
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="0"
                 value="<?php echo htmlspecialchars($user_input['quantity']); ?>" required>        
            </p>

             <p>
                <label for="rating">Rating (1-5):</label>
                <input type="number" id="rating" name="rating" min="1" max="5" step="0.1"
                 value="<?php echo htmlspecialchars($user_input['rating']); ?>" required>        
            </p>

             <p>
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="5" cols="40" required><?php echo htmlspecialchars($user_input['description']); ?></textarea>
            </p>

            </fieldset>

            <fieldset>
                <legend> Produt Photos (JPEG only) </legend>        

                <p>
                    <label for="phpto1"> Photo 1:</label>
                    <input type="file" id="photo1" name="photo1" accept="image/jpeg" required>
                </p>
                 
                <p>
                    <label for="phpto2"> Photo 2:</label>
                    <input type="file" id="photo2" name="photo2" accept="image/jpeg" required>
                </p>

                <p>
                    <label for="phpto3"> Photo 3:</label>
                    <input type="file" id="photo3" name="photo3" accept="image/jpeg" required>
                </p>

                <p>
                
                    <strong> Default photo:</strong><br>
                    <input type="radio" id="default1" name="default_photo" value="1"
                    <?php echo ($user_input['default_photo'] === '1') ? 'checked' : ''; ?>>
                    <label for="default1">Photo 1</label>        
            
                    <input type="radio" id="default2" name="default_photo" value="2"
                    <?php echo ($user_input['default_photo'] === '2') ? 'checked' : ''; ?>>
                    <label for="default1">Photo 2</label>    
            
                    <input type="radio" id="default3" name="default_photo" value="3"
                    <?php echo ($user_input['default_photo'] === '3') ? 'checked' : ''; ?>>
                    <label for="default1">Photo 3</label>        
                </p>

            </fieldset>

            <p> 
                <input type="submit" value="Insert Product">

            </p>

        </form>
</main>

<?php require_once 'footer.inc.php'; ?>


            