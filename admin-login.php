<?php include 'includes/head.php' ?>


<?php include 'includes/navbar.php' ?>
<?php require('actions/admin/login.php') ?>
<form method="POST" class="container" >
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="name">
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password">
    </div>
    <button type="submit" class="btn btn-primary" name="validate">Submit</button>
    <p><?= $message ?></p>
</form>

<?php include 'includes/footer.php' ?>