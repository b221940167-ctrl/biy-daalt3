<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<h2 class="mt-5 text-center mb-4">Admin: Manage Pizzas</h2>

<?php
// Add new pizza
if(isset($_POST['add'])){
    $name=$_POST['name'];
    $desc=$_POST['description'];
    $price=$_POST['price'];
    $image=$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "img/".$image);
    mysqli_query($conn,"INSERT INTO pizzas (name,description,price,image) VALUES ('$name','$desc','$price','$image')");
    echo "<script>window.location='add.php';</script>";
}

// Delete pizza
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM pizzas WHERE id='".$_GET['delete']."'");
    echo "<script>window.location='add.php';</script>";
}

// Fetch pizzas
$pizzas = mysqli_query($conn,"SELECT * FROM pizzas");
?>

<div class="container mb-5">
    <form method="POST" enctype="multipart/form-data" class="mb-5 col-md-6 mx-auto">
        <label class="form-label">Pizza Name</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3" required></textarea>

        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control mb-3" required>

        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control mb-3" required>

        <button name="add" class="btn btn-success w-100">Add Pizza</button>
    </form>

    <table class="table table-bordered">
        <tr><th>ID</th><th>Name</th><th>Image</th><th>Price</th><th>Action</th></tr>
        <?php while($row=mysqli_fetch_assoc($pizzas)){ ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['name'];?></td>
            <td><img src="img/<?php echo $row['image'];?>" width="80"></td>
            <td>$<?php echo $row['price'];?></td>
            <td>
                <a href="add.php?delete=<?php echo $row['id'];?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include 'footer.php'; ?>
