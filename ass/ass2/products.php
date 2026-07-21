<?php

session_start();
require_once 'dbconfig.inc.php';
require_once 'Product.class.php';

$state = [

    'name'  => '',
    'max_price' => '',
    'category' => '',
    'sort_col' => 'product_id',
    'sort_dir' => 'ASC',
    'current_page' => 1,
    'per_page' => 10,
];

if (isset($_SESSION['product_search_state'])) {

    $saved = json_decode($_SESSION['product_search_state'], true);
    if (is_array($saved)) {

        $state= $saved;
    }
}

if (isset($_GET['reset'])) {

    unset($_SESSION['product_search_state']);
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

     $state['name'] = trim($_POST['name'] ?? '');
     $state['max_price'] = trim($_POST['max_price'] ?? '');
     $state['category'] = trim($_POST['category'] ?? '');
     $state['sort_col'] = 'product_id';   
     $state['sort_dir'] = 'ASC';
     $state['current_page'] = 1;
     $state['per_page'] = (int)($_POST['per_page'] ?? 10);
}

if (isset($_GET['sort'])) {

    $allowed = ['product_id', 'price', 'category'];
    $col = $_GET['sort'];
    if (in_array($col, $allowed)) {

        if($state['sort_col'] === $col){

            $state['sort_dir'] = ($state['sort_dir'] === 'ASC') ? 'DESC' : 'ASC';
        
        } else {

            $state['sort_col'] = $col;
            $state['sort_dir'] = 'ASC';
        }

    }

}

if (isset($_GET['page'])){

    $state['current_page'] = max(1, (int)$_GET['page']);
}

if (isset($_GET['per_page'])) {

    $state['per_page'] = (int)$_GET['per_page'];

}

$_SESSION['product_search_state'] = json_encode($state);

$where = "WHERE 1=1";
$params = [];

if ($state['name'] !== ''){

    $where .= " AND product_name LIKE :name";
    $params[':name'] = '%' . $state['name'] . '%';
}

if ($state['max_price'] !== ''){

    $where .= " AND price <= :max_price";
    $params[':max_price'] = (float) $state['max_price'];
}

if ($state['category'] !== ''){

    $where .= " AND category = :category";
    $params[':category'] = $state['category'];
}

$sql = "SELECT COUNT(*) FROM products $where";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = (int) $stmt->fetchColumn();

$num_page = ($state['per_page'] == 0) ? $result : $state['per_page'];
$tot_page = ($num_page > 0 ) ? ceil($result / $num_page) : 1 ;
$curr_page = min($state['current_page'] , max(1, $tot_page));
$res = ($curr_page - 1 ) * $num_page;

$sort_array = in_array($state['sort_col'], ['product_id','price','category']) ?
$state['sort_col'] : 'product_id';
$sort = ($state['sort_dir'] === 'DESC') ? 'DESC' : 'ASC';

$sql = "SELECT * FROM products $where ORDER BY $sort_array $sort";
if($state['per_page'] != 0) {

   $sql .= " LIMIT :limit OFFSET :offset";
} 

$stmt = $pdo->prepare($sql);
foreach($params as $key => $val){

    $stmt->bindValue($key,$val);
}

if ($state['per_page'] != 0) {

    $stmt->bindValue(':limit',  $num_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $res,  PDO::PARAM_INT);
}

$stmt->execute();
$products = [];

$stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Product');
while ($obj = $stmt->fetch()) {
    $products[] = $obj;
}

$catstmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $catstmt->fetchAll();

function buildQuery($state, $overrides = []) {
    $merged = array_merge($state, $overrides);
    return http_build_query([
        'sort'     => $merged['sort_col'],
        'dir'      => $merged['sort_dir'],
        'page'     => $merged['current_page'],
        'per_page' => $merged['per_page'],
    ]);
}
$role = $_SESSION['role'] ?? 'Guest';
$hasSidebar = true;
require_once 'header.inc.php';
?>

<div class="all_page"> 

<aside class="the_side_bar">
    
    <h2 class="h2"> Filter Products </h2>

    <form method="POST" action="products.php">

    <p>  
        <label for="name">Product Name</label>   
        <input type="text" id="name" name="name" placeholder="Product Name" 
        value="<?php echo htmlspecialchars($state['name']); ?>">

    </p>
    
    <p> 
        <label for="max_price">Max Price ($)</label>
        <input type="number" id="max_price" step="0.01" name="max_price" placeholder="Max Price"
        value="<?php echo htmlspecialchars($state['max_price']); ?> ">    
    </p> 

    <p> 
        <label for="category"> Category</label>
        <select id="category" name="category">
            <option value=""> Select Category </option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat['category']); ?>"
                <?php echo ($state['category'] === $cat['category']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['category']); ?>
                </option>
                <?php endforeach; ?>
        </select>
    </p>
    
    <p> 
        <label> Number of Item on pages</label>
        <select name="per_page">
            <?php foreach ([5,10,15,20,0] as $opt) : ?>
                <option value="<?php echo $opt; ?>"
                <?php echo ($state['per_page'] == $opt) ? 'selected' : ''; ?>>
                <?php echo ($opt == 0) ? 'All' : $opt; ?>
                </option>
                <?php endforeach; ?>
        </select>
    </p>

    <p> 
        
        <input type="submit" class="submit_btn" value="Filter">
        <a class="reset_link" href="products.php?reset=1">Reset / Show All</a>
    </p>

    </form>

</aside>

<main> 

<?php if ($role === 'Employee') { ?>

    <p> <a href="add.php"> Add Product </a> </p>

<?php } ?>  

<section>

       <h2> Products </h2>         
       <p> Page <?php echo $curr_page; ?> of <?php echo $tot_page; ?>
       (<?php echo $result; ?> products found) </p> 
       
       <p> 

            <?php if ($curr_page > 1) { ?>

                <a href="products.php?page=<?php echo $curr_page - 1; ?>&<?php echo buildQuery($state); ?>">Previous</a>

           <?php } ?>

           <?php if ($curr_page < $tot_page) : ?>
            <a href="products.php?page=<?php echo $curr_page + 1; ?>&<?php echo buildQuery($state); ?>">Next</a>
            <?php endif; ?>

           </p>

           <div class="product_grid">

                <?php if(empty($products)): ?>
                    <p class="no_products"> No products found.</p>
                <?php else: ?>
                    <?php foreach ($products as $product) : ?>
                        <?php echo $product->displayInCard($role); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
                
           </div> 

           <nav class="pagination"> 
            <?php if ($curr_page > 1): ?>
               <a class="page_btn"
href="products.php?<?php echo buildQuery($state, ['current_page' => $curr_page - 1]); ?>"> Previous </a>
            <?php else: ?>
                <a href="#" class="page_btn disabled"> Previous </a>
            <?php endif; ?>
            <p class="page_info"> 
             Page <?php echo $curr_page; ?> of <?php echo $tot_page; ?>   
            </p>    

            <?php if ($curr_page < $tot_page): ?>
            <a class="page_btn"href="products.php?<?php echo buildQuery($state, ['current_page' => $curr_page + 1]); ?>"> Next </a>            <?php else: ?>
                <a href="#" class="page_btn disabled">Next</a>
            <?php endif; ?>

           </nav> 

</section>

</main>

</div>
                    
<?php require_once 'footer.inc.php'; ?>
              



                
