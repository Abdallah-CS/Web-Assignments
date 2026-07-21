<?php 


class Product {

    private $product_id;
    private $product_name;
    private $category;
    private $description;
    private $price;
    private $quantity;
    private $rating;
    private $photo1;
    private $photo2;
    private $photo3;
    private $default_photo;

    public function __construct(
        $product_id = null, $product_name = '', $category = '', $description = '',
        $price = 0.0, $quantity = 0, $rating = 0, $photo1 = '', $photo2 = '',
        $photo3 = '', $default_photo = ''
        
    ) {

        $this->product_id = $product_id;
        $this->product_name = $product_name;
        $this->category = $category;
        $this->description = $description;
        $this->price = $price;
        $this->quantity = $quantity;    
        $this->rating = $rating;
        $this->photo1 = $photo1;
        $this->photo2 = $photo2;
        $this->photo3 = $photo3;
        $this->default_photo = $default_photo;
    }

    public function getProductId() {

        return $this->product_id;
    } 

    public function setProductId($id) {

        $this->product_id = $id;
    }

     public function getProductName() {

        return $this->product_name;
    } 

    public function setProductName($name) {

        $this->product_name = $name;
    }

     public function getCategory() {

        return $this->category;
    } 

    public function setCategory($cate) {

        $this->category = $cate;
    }

    public function getDescription() {

        return $this->description;
    } 

    public function setDescription($des) {

        $this->description = $des;
    }

    public function getPrice() {

        return $this->price;
    } 

    public function setPrice($pri) {

        $this->price = $pri;
    }

    public function getQuantity() {

        return $this->quantity;
    } 

    public function setQuantity($quan) {

        $this->quantity = $quan;
    }
    
     public function getRating() {

        return $this->rating;
    } 

    public function setRating($rat) {

        $this->rating = $rat;
    }

  public function getPhoto1() { 

       return $this->photo1;
  }
  public function setPhoto1($ph1) { 
    
        $this->photo1 = $ph1; 
  
  }

  public function getPhoto2() { 
    
       return $this->photo2; 
  
  }
  public function setPhoto2($ph2) { 
    
      $this->photo2 = $ph2; 
  
  }

  public function getPhoto3() { 
    
      return $this->photo3;
  
  }
  public function setPhoto3($ph3) { 
    
     $this->photo3 = $ph3; 
  
  }

  public function getDefaultPhoto() { 
    
    return $this->default_photo; 
  
  }
  public function setDefaultPhoto($dph) { 
    
    $this->default_photo = $dph; 
  
  }


  public function displayInCard ($userRole = null) {

    $class = 'badge-' . strtolower(str_replace(' ', '-', $this->category));

    $html = "<article class='product-card'>";

    $html .= "<img src='Images/" . htmlspecialchars($this->default_photo) . "' alt='" .
    htmlspecialchars($this->product_name) . "' class='card-main-photo'>";

    $html .= "<h3 class='card_product_id'><a href='view.php?id=" . $this->product_id . "'>#" . 
    sprintf("%04d", $this->product_id) . "</a></h3>";

    $html .= "<p class='card_product_name'>" . htmlspecialchars($this->product_name) . "</p>";

    $html .= "<div class='thumbnail-row'>";

    foreach ([$this->photo1, $this->photo2, $this->photo3] as $photo) {

        if ($photo === $this->default_photo) {
            $activeClass = 'thumbnail thumbnail-active';
        } else {
            $activeClass = 'thumbnail';
        }

        $html .= "<a href='view.php?id=" . $this->product_id . "'>";

        $html .= "<img src='Images/" . htmlspecialchars($photo) . "' alt='thumbnail' class='" . $activeClass . "'>";

        $html .= "</a>";
    }

    $html .= "</div>";

    $html .= "<span class='badge " . $class . "'>" . htmlspecialchars($this->category) . "</span>";

    $html .= "<p class='card_price'>$" . number_format($this->price, 2) . "</p>";

    $html .= "<nav class='card_actions'>";

    $html .= "<a href='view.php?id=" . $this->product_id . "'class='btn btn-neutral'>View</a>";

    if($userRole === 'Employee') {

        $html .= "<a href='edit.php?id=" . $this->product_id . "' class='btn btn-neutral'>Edit</a>";
    } else {
        $html .= "<a href='add_to_basket.php?id=" . $this->product_id . "' class='btn btn-add'>+ Add to Basket</a>";
    }

    $html .= "</nav>";
    $html .= "</article>";

    return $html;

  }

  public function displayInTable ($userRole = null) {

    $html = "<tr>";

    $html .= "<td><img src='Images/" . htmlspecialchars($this->default_photo) . "' alt='" . htmlspecialchars($this->product_name) . "' width='50'></td>";


    $html .= "<td> <a href='view.php?id=" . $this->product_id . "'>" . sprintf("%04d", $this->product_id) . "</a></td>"; 

    $html .= "<td>" . htmlspecialchars($this->product_name) . "</td>";
    $html .= "<td>" . htmlspecialchars($this->category) . "</td>";
    $html .= "<td>" . number_format($this->price , 2) . "</td>";
    $html .= "<td>" . (int) $this->quantity . "</td>";

    $html .= "<td>";

    $html .= "<a href='view.php?id=" . $this->product_id . "'> View </a> | ";

    if ($userRole == 'Employee') {

        $html .= "<a href='edit.php?id=" . $this->product_id . "'>Edit</a>";

    } else {

        $html .= "<a href='add_to_basket.php?id=" . $this->product_id . "'>Add to Basket</a>";  
    }

    $html .= "</td>";
    $html .= "</tr>";

    return $html;

  }

  public function displayProductPage($userRole = null) {

        $isEmployee = ($userRole === 'Employee');
        $disabledEdit = $isEmployee ? '' : 'disabled';

        $photo =[

            '1' => $this->photo1,
            '2' => $this->photo2,
            '3' => $this->photo3,
        ];

        $radioHtml = '';

        foreach ($photo as $num => $filename) {
            $active_photo = '';
            if ($filename === $this->default_photo) {

                $active_photo = 'intial-photo-active';
            }

            $radioHtml .= "<a href='view.php?id=" . $this->product_id . "&photo=$num'>
            <img src='Images/" .htmlspecialchars($filename) . "' class='intial_image $active_photo' alt='Photo $num'>
            </a>";
        }
          
          $bottomButtons = '';
          if ($isEmployee) {

                $bottomButtons = "<input type='hidden' name='product_id' value='" . $this->product_id . "'>";
                $bottomButtons .= "<p class='action'><input type='submit' class='sub-btn-de' value='Save Changes'></p>";
          } else {

                $bottomButtons = "<p class='action'><a class='btn-detail' href='products.php'>Back to Products</a> | ";
                $bottomButtons .= "<a class='btn-add' href='add_to_basket.php?id=" . $this->product_id . "'>Add to Basket</a></p>";
          }

       $formAction = $isEmployee ? 'edit.php' : 'view.php';

       $html = "<main class='main-container-for-view'>";
       $html .= "<form class='card-details' method='POST' action='$formAction'>";   
       $html .= "<h2>" . htmlspecialchars($this->product_name) . "</h2>";
       $html .= " <p><label> Product ID:</label><br>
                  <input type='text' value='" . $this->product_id . "' disabled></p>"; 
       $html .= " <p><label> Product Name:</label><br>
                  <input type='text' value='" . htmlspecialchars($this->product_name) . "' disabled></p>"; 

       $html .= " <p><label> Category:</label><br>
                <select disabled>
                 <option>" . htmlspecialchars($this->category) . "</option>  </select></p>";

       $html .= " <p><label> Description:</label><br>
                    <textarea name='description' $disabledEdit rows='5' cols='40'>" . htmlspecialchars($this->description) . "</textarea></p>";

       $html .= " <p><label> Price ($):</label><br>
                    <input type='number' step='0.01' name='price' value='" . $this->price . "' $disabledEdit></p>";

       $html .= " <p><label> Quantity:</label><br>
                    <input type='number' name='quantity' value='" . $this->quantity . "' $disabledEdit></p>";
             
                    
       $html .= " <p><label> Rating:</label><br>
                  <input type='text' value='" . $this->rating . "' disabled></p>";              

      $html .= "<figure class='main-photo'>
      
                  <img class='de-main-photo' src='Images/" . htmlspecialchars($this->default_photo) . "' width='300' alt='" . htmlspecialchars($this->product_name) . "'> </figure>";

      $html .= "<div class='images'>$radioHtml</div>";     

      $html .= $bottomButtons;
      $html .= "</form>";
      $html .= "</main>";
        
       return $html;

  }

}

?>