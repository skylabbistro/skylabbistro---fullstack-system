<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Customer.php';
$customerObj = new Customer($conn);

// AJAX endpoint to render a customer detail snippet
if (isset($_GET['get_customer']) && isset($_GET['id'])) {
    header('Content-Type: text/html; charset=UTF-8');
    $id = (int)$_GET['id'];
    $c = $customerObj->getById($id);
    if (!$c) { echo '<div>Customer not found.</div>'; exit; }
    $full = trim(($c['First_Name'] ?? '') . ' ' . ($c['Last_Name'] ?? ''));
    $img = !empty($c['Profile_Image']) ? (strpos($c['Profile_Image'], '../') === 0 ? $c['Profile_Image'] : '../' . $c['Profile_Image']) : '../uploads/profile/default.png';
    echo '<div class="customer-header">'
        . '<img class="customer-avatar" src="' . htmlspecialchars($img) . '" alt="avatar">'
        . '<div>'
        . '<div class="customer-name">' . htmlspecialchars($full ?: 'N/A') . '</div>'
        . '<div class="customer-meta">' . htmlspecialchars($c['Email'] ?? $c['User_Email'] ?? 'N/A') . ' • ' . htmlspecialchars($c['Phone'] ?? 'N/A') . '</div>'
        . '</div>'
        . '</div>'
        . '<div class="detail-grid">'
        . '<div class="label">Role</div><div class="value">' . htmlspecialchars($c['Role'] ?? 'user') . '</div>'
        . '<div class="label">Member Since</div><div class="value">' . htmlspecialchars($c['Created_At'] ?? '') . '</div>'
        . '<div class="label">Loyalty Points</div><div class="value">' . htmlspecialchars($c['Loyalty_Points'] ?? '0') . '</div>'
        . (isset($c['Location']) ? '<div class="label">Location</div><div class="value">' . htmlspecialchars($c['Location']) . '</div>' : '')
        . (isset($c['Bio']) && $c['Bio'] !== null ? '<div class="label">Bio</div><div class="value">' . nl2br(htmlspecialchars($c['Bio'])) . '</div>' : '')
        . '</div>';
    exit;
}

$customers = $customerObj->getAll();
?>
<link rel="stylesheet" href="../assets/css/customers.css">
<div class="dashboard-content">
    <h1>
        <ion-icon name="people-outline"></ion-icon>
        Customers
    </h1>
    <div class="card menu-card">
        <h2 class="card-title">All Customers</h2>
        <div class="card-body menu-table-wrapper">
            <table class="menu-table" id="customerTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($customers) > 0): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars(trim(($customer['First_Name'] ?? '') . ' ' . ($customer['Last_Name'] ?? ''))) ?></td>
                                <td><?= htmlspecialchars($customer['Email'] ?? $customer['User_Email']) ?></td>
                                <td><?= htmlspecialchars($customer['Phone']) ?></td>
                                <td><?= htmlspecialchars($customer['Created_At']) ?></td>
                                <td><span style="color: #03733F;">Active</span></td>
                                <td>
                                    <button class="menu-btn edit-btn view-customer" data-customer-id="<?= (int)$customer['Customer_ID'] ?>">
                                        <ion-icon name="eye-outline"></ion-icon> View
                                    </button>
                                    <button class="menu-btn btn-danger delete-btn">
                                        <ion-icon name="remove-circle-outline"></ion-icon> Deactivate
                                    </button>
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
    <button class="add-menu-btn" id="addCustomerBtn">
        <ion-icon name="add-circle-outline"></ion-icon> Add New Customer
    </button>
</div>

<div id="customerViewModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width:640px;">
        <span id="closeCustomerView" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.5em;">&times;</span>
        <h2 style="margin-bottom:12px;">Customer Details</h2>
        <div id="customerViewBody">Loading...</div>
    </div>
</div>

<script>
(function(){
    const modal = document.getElementById('customerViewModal');
    const closeBtn = document.getElementById('closeCustomerView');
    function openModal(){ modal.style.display = 'flex'; }
    function closeModal(){ modal.style.display = 'none'; }
    closeBtn.onclick = closeModal;
    window.onclick = e => { if (e.target === modal) closeModal(); };

    document.querySelectorAll('.view-customer').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.customerId;
            const body = document.getElementById('customerViewBody');
            body.innerHTML = 'Loading...';
            fetch('../admin_section/customers.php?get_customer=1&id=' + encodeURIComponent(id))
              .then(r => r.text())
              .then(html => { body.innerHTML = html; openModal(); });
        });
    });
})();
</script>