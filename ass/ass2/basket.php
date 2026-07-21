<?php

session_start();
require_once 'dbconfig.inc.php';

if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {

        $remove_item_id = (int) $_GET['remove'];
        if(isset($_SESSION['basket'][$remove_item_id])) {

                unset($_SESSION['basket'][$remove_item_id]);
        }

        header('Location: basket.php');
        exit;
}

require_once 'header.inc.php';
?>

<div class="page-wrapper"> 

<main> 

    <h2> Shopping Basket</h2>

    <?php if (empty($_SESSION['basket'])) : ?>

        <p> Your basket is empty.</p>
        <p> <a href="products.php"> Shopping to full you basket</a></p>

        <?php else: ?>

            <section> 
                <table class="basket_table" border="1">
                    <thead>
                        <tr class="table_tr">
                            <th class="table_th"> Image</th>
                            <th class="table_th"> Product Name</th>
                            <th class="table_th"> Unit Price</th>
                            <th class="table_th"> Quantity</th>
                            <th class="table_th"> Line Total</th>
                            <th class="table_th"> Actions</th>
                        </tr>
                    </thead>
                    <tbody> 
                        
                        <?php
                        $basketTotal = 0;
                        foreach ($_SESSION['basket'] as $item) :

                            $lineTotal = $item['unit_price'] * $item['quantity'];
                            $basketTotal = $basketTotal + $lineTotal;
                            ?>

                            <tr class="table_tr">
                                <td class="table_td">
                                    <img src="Images/<?php echo htmlspecialchars($item['default_photo']); ?>"
                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                    width="60">
                                </td>
                                <td class="table_td"> <?php echo htmlspecialchars($item['product_name']); ?> </td>
                                <td class="table_td_p"> <?php echo number_format($item['unit_price'], 2); ?> </td>
                                <td class="table_td_p"> <?php echo (int) $item['quantity']; ?> </td>
                                <td class="table_td_p"> <?php echo number_format($lineTotal, 2); ?> </td>
                                <td class="table_td-btn"> <a href="basket.php?remove=<?php echo (int)$item['product_id']; ?>"> Remove</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="basket_total"><strong>Basket Total: $<?php echo number_format($basketTotal,2); ?></strong></p>
                <p> 
                    <a class="btn-detail" href="products.php">Continue Shopping</a> | 
                    <a class="btn-add" href="checkout.php">Proceed to Checkout</a>
                </p>
            </section>
            </div>
            <?php endif; ?>
</main>
<?php require_once 'footer.inc.php'; ?>

                    
                    