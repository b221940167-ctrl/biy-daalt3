<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Checkout</h2>

    <?php
    $cart = mysqli_query($conn,"SELECT cart.id, pizzas.name, pizzas.price, cart.quantity 
                                FROM cart JOIN pizzas ON cart.pizza_id=pizzas.id");
    if(mysqli_num_rows($cart)>0){
        $total=0;
        while($row=mysqli_fetch_assoc($cart)){
            $total += $row['price']*$row['quantity'];
        }
    } else {
        echo '<p class="text-center">Cart is empty!</p>';
        include 'footer.php'; exit;
    }

if(isset($_POST['place'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Loop through cart items again
    $cart_items = mysqli_query($conn,"SELECT * FROM cart");

    while($item = mysqli_fetch_assoc($cart_items)){
        $pizza_id = $item['pizza_id'];
        $quantity = $item['quantity'];

        mysqli_query($conn,
            "INSERT INTO orders (pizza_id, name, email, address, quantity)
             VALUES ('$pizza_id', '$name', '$email', '$address', '$quantity')");
    }

    mysqli_query($conn,"DELETE FROM cart");

    echo '<p class="text-center text-success fw-bold">Order placed successfully!</p>';
}

    ?>

    <form method="POST" class="col-md-6 mx-auto">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <label class="form-label">Address</label>
        <textarea name="address" class="form-control mb-3" rows="4" required></textarea>

        <p>Total: <strong>$<?php echo $total; ?></strong></p>

        <button type="submit" name="place" class="btn btn-success w-100">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>
