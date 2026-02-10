<?php
include 'config.php';

// ADD ITEM
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $sql = "INSERT INTO items (name, quantity, price) VALUES ('$name', '$quantity', '$price')";
    $coni->query($sql);
    header("Location: inventory.php");
    exit();
}

// DELETE ITEM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id=$id");
    header("Location: inventory.php");
    exit();
}

// EDIT ITEM
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $coni->query("UPDATE items SET name='$name', quantity='$quantity', price='$price' WHERE id=$id");
    header("Location: inventory.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">Inventory Management</h2>

    <!-- Add Form -->
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Item Name" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add" class="btn btn-success w-100">Add</button>
        </div>
    </form>

    <!-- Inventory Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total Value</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $coni->query("SELECT * FROM items ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            $lowStock = ($row['quantity'] <= 5) ? "style='color:red; font-weight:bold;'" : "";
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td $lowStock>{$row['quantity']}</td>
                    <td>{$row['price']}</td>
                    <td>".($row['quantity'] * $row['price'])."</td>
                    <td>
                        <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#edit{$row['id']}'>Edit</button>
                        <a href='inventory.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                  </tr>";

            // Edit Modal
            echo "
            <div class='modal fade' id='edit{$row['id']}' tabindex='-1'>
              <div class='modal-dialog'>
                <div class='modal-content'>
                  <form method='POST'>
                    <div class='modal-header'>
                      <h5 class='modal-title'>Edit Item</h5>
                      <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                    </div>
                    <div class='modal-body'>
                      <input type='hidden' name='id' value='{$row['id']}'>
                      <div class='mb-3'>
                        <label>Name</label>
                        <input type='text' name='name' class='form-control' value='{$row['name']}' required>
                      </div>
                      <div class='mb-3'>
                        <label>Quantity</label>
                        <input type='number' name='quantity' class='form-control' value='{$row['quantity']}' required>
                      </div>
                      <div class='mb-3'>
                        <label>Price</label>
                        <input type='number' step='0.01' name='price' class='form-control' value='{$row['price']}' required>
                      </div>
                    </div>
                    <div class='modal-footer'>
                      <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>
                      <button type='submit' name='update' class='btn btn-primary'>Save changes</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            ";
        }
        ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
