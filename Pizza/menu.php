<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<?php
// Add to cart
if(isset($_GET['add'])){
    $pizza_id = $_GET['add'];
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE pizza_id='$pizza_id'");
    if(mysqli_num_rows($check)>0){
        mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE pizza_id='$pizza_id'");
    } else {
        mysqli_query($conn,"INSERT INTO cart (pizza_id, quantity) VALUES ('$pizza_id',1)");
    }
    echo "<script>window.location='menu.php';</script>";
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Menu</h2>
    <div class="row">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM pizzas");
    while($row = mysqli_fetch_assoc($result)){
        echo '
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="img/'.$row['image'].'" class="card-img-top">
                <div class="card-body">
                    <h5>'.$row['name'].'</h5>
                    <p>'.$row['description'].'</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-danger fw-bold">$'.$row['price'].'</span>
                        <a href="menu.php?add='.$row['id'].'" class="btn btn-warning">Add to card</a>
                    </div>
                </div>
            </div>
        </div>';
    }
    ?>
    </div>
</div>

<?php include 'footer.php'; ?>
