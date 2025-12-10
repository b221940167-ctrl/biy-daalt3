<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Your Cart</h2>

    <?php
    if(isset($_GET['remove'])){
        mysqli_query($conn,"DELETE FROM cart WHERE id='".$_GET['remove']."'");
        echo "<script>window.location='cart.php';</script>";
    }

    $cart = mysqli_query($conn,"SELECT cart.id, pizzas.name, pizzas.price, pizzas.image, cart.quantity 
                                FROM cart 
                                JOIN pizzas ON cart.pizza_id=pizzas.id");

    if(mysqli_num_rows($cart)>0){
        echo '<table class="table table-bordered">
        <tr><th>Pizza</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th></tr>';
        $total = 0;
        while($row=mysqli_fetch_assoc($cart)){
            $subtotal = $row['price']*$row['quantity'];
            $total += $subtotal;
            echo '<tr>
                    <td>'.$row['name'].'</td>
                    <td>$'.$row['price'].'</td>
                    <td>'.$row['quantity'].'</td>
                    <td>$'.$subtotal.'</td>
                    <td><a href="cart.php?remove='.$row['id'].'" class="btn btn-danger btn-sm">Remove</a></td>
                  </tr>';
        }
        echo '<tr><td colspan="3" class="text-end fw-bold">Total:</td><td>$'.$total.'</td><td></td></tr>';
        echo '</table>';
    } else {
        echo '<p class="text-center">Your cart is empty!</p>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>
