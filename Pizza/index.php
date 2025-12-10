<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="hero text-center text-white d-flex align-items-center justify-content-center">
    <h1>Welcome to pizza house</h1>
</div>

<div class="container mt-5">
    <h2 class="text-center mb-4">Featured Pizzas</h2>
    <div class="row">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM pizzas LIMIT 3");
    while($row = mysqli_fetch_assoc($result)) {
        echo '
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="img/'.$row['image'].'" class="card-img-top">
                <div class="card-body">
                    <h5>'.$row['name'].'</h5>
                    <p>'.$row['description'].'</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-danger fw-bold">$'.$row['price'].'</span>
                        <a href="menu.php?add='.$row['id'].'" class="btn btn-warning">Add to Cart</a>
                    </div>
                </div>
            </div>
        </div>';
    }
    ?>
    </div>
</div>

<?php include 'footer.php'; ?>
