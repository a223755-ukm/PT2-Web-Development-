<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($acustomer) ? 'Edit Customer' : 'Customer Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>
            <div class="col-auto"><span class="badge bg-primary">* Required fields</span></div>
        </div>
        <hr>

        <form action="<?= BASE_URL ?>customercontroller/<?= isset($acustomer) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="cid" class="form-label">Customer ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_num" id="cid" type="text" class="form-control" placeholder="Enter Customer ID"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_num']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="cname" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_name" id="cname" type="text" class="form-control" placeholder="Enter Name"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_name']) : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label for="cgender" class="form-label">Gender <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $genders = ['Male', 'Female'];
                    $selectedGender = $acustomer['fld_customer_gender'] ?? '';
                    ?>
                    <select name="customer_gender" id="cgender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <?php foreach ($genders as $gender): ?>
                            <option value="<?= htmlspecialchars($gender) ?>" <?= $selectedGender === $gender ? 'selected' : '' ?>><?= htmlspecialchars($gender) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="cphone" class="form-label">Phone <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="customer_phone" id="cphone" type="text" class="form-control" placeholder="Enter Phone"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_phone']) : '' ?>" required>
                </div>
                <div class="col-md-2">
                    <label for="cdate" class="form-label">Register Date <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="register_date" id="cdate" type="date" class="form-control"
                        value="<?= htmlspecialchars($acustomer['fld_customer_register_date'] ?? date('Y-m-d')) ?>" required>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <button type="submit" name="<?= isset($acustomer) ? 'update' : 'create' ?>" class="btn btn-primary">
                <i class="bi bi-save me-1"></i><?= isset($acustomer) ? 'Update' : 'Create' ?>
            </button>
            <button type="reset" class="btn btn-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
            </button>
            <?php if (isset($acustomer)): ?>
                <input type="hidden" name="original_customer_num" value="<?= htmlspecialchars($acustomer['fld_customer_num']) ?>">
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0"><i class="bi bi-table text-primary me-2"></i>Customer List</h5>
                <small class="text-muted">View and manage all customers</small>
            </div>
            <div class="col-auto"><span class="badge bg-success">Total: <?= count($customers ?? []) ?> items</span></div>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['fld_customer_num']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_name']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_gender']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_phone']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_register_date']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>customercontroller/edit/<?= htmlspecialchars($customer['fld_customer_num']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>customercontroller/delete/<?= htmlspecialchars($customer['fld_customer_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>