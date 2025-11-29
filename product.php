<?php
include("header.php");
$row = null; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($connect, "SELECT * FROM product WHERE id = $id");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
    }
}
?>
<style>
    body {
        background-color: #000 !important;
        color: #fff !important;
    }
</style>

<?php if ($row) { ?>
<div class="container my-5 mt-5" style="background-color:#121212; color:#fff; padding:40px; border-radius:10px; box-shadow:0 0 15px rgba(255,94,0,0.2);">
    <div class="row justify-content-center align-items-center">
        <div class="col-md-6 text-center mb-4">
            <img src="img/<?php echo $row['image']; ?>" 
                 alt="<?php echo $row['name']; ?>" 
                 class="img-fluid rounded shadow" 
                 style="max-height:400px; object-fit:cover; border:2px solid #ff5e00;">
        </div>
        <div class="col-md-6">
            <h2 style="color:#ff5e00; font-weight:bold;"><?php echo $row['name']; ?></h2>
            <p style="color:#f1f1f1;"><?php echo $row['description']; ?></p>
            <h4 style="color:#fff; font-weight:bold;">$<?php echo $row['price']; ?></h4>
            <p>
                <strong style="color:#ff5e00;">Stock:</strong> 
                <?php echo ($row['stock'] > 0) ? "<span style='color:#0f0;'>Available (".$row['stock'].")</span>" : "<span style='color:red;'>Out of stock</span>"; ?>
            </p>
            <a href="cart.php?add=<?php echo $row['id']; ?>" 
               class="btn btn-lg" 
               style="background-color:#ff5e00; color:#fff; font-weight:bold; border:none; padding:10px 25px;">
                Add to Cart
            </a>
        </div>
    </div>
</div>
<?php } else { ?>
    <div class="container text-center mt-5">
        <h3 style="color:red;">❌ Product not found!</h3>
    </div>
<?php } ?>

<?php include("footer.php"); ?>

