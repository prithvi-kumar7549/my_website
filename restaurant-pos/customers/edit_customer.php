<?php

include("../includes/session.php");
include("../config/db.php");

if(!isset($_GET['id']))
{
    header("Location: view_customers.php");
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query(
    $conn,
    "SELECT * FROM customers WHERE customer_id='$id'"
);

if(mysqli_num_rows($result) == 0)
{
    header("Location: view_customers.php");
    exit();
}

$customer = mysqli_fetch_assoc($result);

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

?>

<div class="content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="bi bi-pencil-square"></i>
Edit Customer

</h4>

</div>

<div class="card-body">

<form method="POST" action="update_customer.php">

<input
type="hidden"
name="customer_id"
value="<?php echo $customer['customer_id']; ?>">

<div class="row">

<!-- Customer Name -->

<div class="col-md-6 mb-3">

<label class="form-label">
Customer Name
</label>

<input
type="text"
name="customer_name"
class="form-control"
value="<?php echo htmlspecialchars($customer['customer_name']); ?>"
required>

</div>


<!-- Phone -->

<div class="col-md-6 mb-3">

<label class="form-label">
Phone Number
</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($customer['phone']); ?>"
required>

</div>


<!-- Email -->

<div class="col-md-6 mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($customer['email']); ?>">

</div>


<!-- Address -->

<div class="col-md-6 mb-3">

<label class="form-label">
Address
</label>

<textarea
name="address"
class="form-control"
rows="3"><?php echo htmlspecialchars($customer['address']); ?></textarea>

</div>

</div>


<button
type="submit"
name="update_customer"
class="btn btn-success">

<i class="bi bi-check-circle"></i>
Update Customer

</button>


<a
href="view_customers.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Back

</a>

</form>

</div>

</div>

</div>

</div>

<?php

include("../includes/footer.php");

?>