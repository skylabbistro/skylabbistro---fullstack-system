<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/MenuItem.php';
$menuItem = new MenuItem($conn);

// Handle AJAX Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    header('Content-Type: application/json');
    $dish = trim($_POST['dish'] ?? '');
    $cat = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $imagePath = $menuItem->uploadImage($_FILES['image'] ?? null, $dish);
    if ($dish && $cat) {
        $newId = $menuItem->add([
            'dish' => $dish,
            'category' => $cat,
            'price' => $price,
            'description' => $desc,
            'image_path' => $imagePath
        ]);
        echo json_encode(['success' => true, 'id' => $newId]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}
// Handle AJAX Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    header('Content-Type: application/json');
    $id = intval($_POST['id'] ?? 0);
    $dish = trim($_POST['dish'] ?? '');
    $cat = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $imagePath = $menuItem->uploadImage($_FILES['image'] ?? null, $dish);
    if ($id && $dish && $cat) {
        $payload = [
            'dish' => $dish,
            'category' => $cat,
            'price' => $price,
            'description' => $desc
        ];
        if ($imagePath !== null) {
            $payload['image_path'] = $imagePath;
        }
        $menuItem->update($id, $payload);
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}
// Handle AJAX Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    header('Content-Type: application/json');
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        $menuItem->delete($id);
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Missing ID']);
    exit;
}
// Endpoint to get a single item
if (isset($_GET['get_item'])) {
    header('Content-Type: application/json');
    if ($_GET['id'] === 'last') {
        $item = $menuItem->getLast();
        echo json_encode($item ?: []);
    } else {
        $id = intval($_GET['id']);
        echo json_encode($menuItem->getById($id));
    }
    exit;
}
// Fetch items for display
$menuItems = $menuItem->getAll();
?>
<link rel="stylesheet" href="../assets/css/menu_items.css">
<div class="dashboard-content">
    <h1>
        <ion-icon name="restaurant-outline"></ion-icon>
        Menu Items
    </h1>
    <div class="card menu-card">
        <h2 class="card-title">All Menu Items</h2>
        <div class="card-body menu-table-wrapper">
            <table class="menu-table" id="menuTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Dish Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($menuItems) > 0): ?>
                        <?php foreach ($menuItems as $item): ?>
                            <tr data-id="<?= $item['Menu_Item_ID'] ?>">
                                <td>
                                    <?php if (!empty($item['Image_Path'])): ?>
                                        <img src="../<?= htmlspecialchars($item['Image_Path']) ?>" alt="<?= htmlspecialchars($item['Dish_Name']) ?>" class="menu-thumb">
                                    <?php else: ?>
                                        <div class="menu-thumb placeholder"><ion-icon name="image-outline"></ion-icon></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($item['Dish_Name']) ?></td>
                                <td><?= htmlspecialchars($item['Category']) ?></td>
                                <td>₱<?= number_format($item['Price'], 2) ?></td>
                                <td><span style="color: #03733F;">Available</span></td>
                                <td>
                                    <button class="menu-btn edit-btn" data-id="<?= $item['Menu_Item_ID'] ?>" data-dish="<?= htmlspecialchars($item['Dish_Name']) ?>" data-category="<?= htmlspecialchars($item['Category']) ?>" data-price="<?= $item['Price'] ?>" data-description="<?= htmlspecialchars($item['Description']) ?>" data-image="<?= htmlspecialchars($item['Image_Path'] ?? '') ?>">
                                        <ion-icon name="create-outline"></ion-icon> Edit
                                    </button>
                                    <button class="menu-btn btn-danger delete-btn" data-id="<?= $item['Menu_Item_ID'] ?>">
                                        <ion-icon name="trash-outline"></ion-icon> Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No menu items found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <button class="add-menu-btn" id="addMenuBtn">
        <ion-icon name="add-circle-outline"></ion-icon> Add New Menu Item
    </button>
</div>
<!-- Add/Edit Modal -->
<div id="menuModal" class="modal">
    <div class="modal-content">
        <span id="closeModal" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.5em;">&times;</span>
        <h2 id="modalTitle">Add Menu Item</h2>
        <form id="menuForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="menuId">
            <input type="hidden" name="action" id="menuAction" value="add">
            <!-- <img src="../assets/images/banner.png" alt=""> -->
            <div style="margin-bottom:12px;">
                <label>Dish Name</label><br>
                <input type="text" name="dish" id="dishName" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Image</label><br>
                <input type="file" name="image" id="dishImage" accept="image/*" style="width:100%;padding:8px;background:#fff;border-radius:8px;">
                <div id="imagePreviewWrapper" style="margin-top:8px;display:none;">
                    <img id="imagePreview" src="" alt="Preview" class="menu-thumb" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #e6e6e6;" />
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label>Category</label><br>
                <input type="text" name="category" id="dishCategory" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Price</label><br>
                <input type="number" name="price" id="dishPrice" min="0" step="0.01" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Description</label><br>
                <textarea name="description" id="dishDescription" rows="2" style="width:100%;padding:8px;"></textarea>
            </div>
            <button type="submit" class="menu-btn" id="saveBtn"><span id="saveBtnText">Save</span></button>
        </form>
    </div>
</div>
<script>
(function() {
    // Modal logic
    const menuModal = document.getElementById('menuModal');
    const addMenuBtn = document.getElementById('addMenuBtn');
    const closeModal = document.getElementById('closeModal');
    const menuForm = document.getElementById('menuForm');
    const menuAction = document.getElementById('menuAction');
    const menuId = document.getElementById('menuId');
    const dishName = document.getElementById('dishName');
    const dishCategory = document.getElementById('dishCategory');
    const dishPrice = document.getElementById('dishPrice');
    const dishDescription = document.getElementById('dishDescription');
    let editing = false;
    let deleteId = null;

    addMenuBtn.onclick = () => {
        menuForm.reset();
        menuAction.value = 'add';
        menuId.value = '';
        document.getElementById('modalTitle').innerText = 'Add Menu Item';
        menuModal.style.display = 'flex';
    };
    closeModal.onclick = () => menuModal.style.display = 'none';
    window.onclick = e => {
        if (e.target === menuModal) menuModal.style.display = 'none';
    };
    // Close modal on Escape key
    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') {
            menuModal.style.display = 'none';
        }
    });
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.onclick = () => {
            menuAction.value = 'edit';
            menuId.value = btn.dataset.id;
            dishName.value = btn.dataset.dish;
            dishCategory.value = btn.dataset.category;
            dishPrice.value = btn.dataset.price;
            dishDescription.value = btn.dataset.description;
            const currentImg = btn.dataset.image || '';
            const previewWrapper = document.getElementById('imagePreviewWrapper');
            const previewImg = document.getElementById('imagePreview');
            if (currentImg) {
                previewImg.src = `../${currentImg}`;
                previewWrapper.style.display = 'block';
            } else {
                previewImg.src = '';
                previewWrapper.style.display = 'none';
            }
            document.getElementById('modalTitle').innerText = 'Edit Menu Item';
            menuModal.style.display = 'flex';
        };
    });
    menuForm.onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(menuForm);
        fetch('../admin_section/menu_items.php', {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) {
                    return res.text().then(t => { throw new Error('Request failed: ' + res.status + ' ' + t.slice(0, 200)); });
                }
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) {
                    return res.text().then(t => { throw new Error('Expected JSON, got: ' + ct + ' ' + t.slice(0, 200)); });
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    let isNew = menuAction.value === 'add';
                    let idToFetch = isNew ? (data.id || 'last') : menuId.value;
                    fetch('../admin_section/menu_items.php?get_item=1&id=' + idToFetch)
                        .then(r => {
                            if (!r.ok) {
                                return r.text().then(t => { throw new Error('Request failed: ' + r.status + ' ' + t.slice(0, 200)); });
                            }
                            const ct = r.headers.get('content-type') || '';
                            if (!ct.includes('application/json')) {
                                return r.text().then(t => { throw new Error('Expected JSON, got: ' + ct + ' ' + t.slice(0, 200)); });
                            }
                            return r.json();
                        })
                        .then(item => {
                            updateTableRow(item, isNew);
                            menuModal.style.display = 'none';
                        });
                } else {
                    alert(data.error || 'Failed to save.');
                }
            });
    };
    // update preview when selecting a new file
    document.getElementById('dishImage').addEventListener('change', function (e) {
        const file = this.files && this.files[0];
        const previewWrapper = document.getElementById('imagePreviewWrapper');
        const previewImg = document.getElementById('imagePreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                previewWrapper.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.onclick = () => {
            if (confirm('Are you sure you want to delete this item?')) {
                fetch('../admin_section/menu_items.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'action=delete&id=' + encodeURIComponent(btn.dataset.id)
                    })
                    .then(res => {
                        if (!res.ok) {
                            return res.text().then(t => { throw new Error('Request failed: ' + res.status + ' ' + t.slice(0, 200)); });
                        }
                        const ct = res.headers.get('content-type') || '';
                        if (!ct.includes('application/json')) {
                            return res.text().then(t => { throw new Error('Expected JSON, got: ' + ct + ' ' + t.slice(0, 200)); });
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (data.success) {
                            document.querySelector(`tr[data-id='${btn.dataset.id}']`).remove();
                        } else {
                            alert(data.error || 'Failed to delete.');
                        }
                    });
            }
        };
    });

    function updateTableRow(item, isNew = false) {
        const tbody = document.querySelector('#menuTable tbody');
        let tr = isNew ? document.createElement('tr') : tbody.querySelector(`tr[data-id='${item.Menu_Item_ID}']`);
        tr.setAttribute('data-id', item.Menu_Item_ID);
        tr.innerHTML = `
    <td>${item.Image_Path ? `<img src=\"../${item.Image_Path}\" alt=\"${item.Dish_Name}\" class=\"menu-thumb\">` : `<div class=\"menu-thumb placeholder\"><ion-icon name=\"image-outline\"></ion-icon></div>`}</td>
    <td>${item.Dish_Name}</td>
    <td>${item.Category}</td>
    <td>₱${parseFloat(item.Price).toFixed(2)}</td>
    <td><span style=\"color: #03733F;\">Available</span></td>
    <td>
      <button class=\"menu-btn edit-btn\" data-id=\"${item.Menu_Item_ID}\" data-dish=\"${item.Dish_Name}\" data-category=\"${item.Category}\" data-price=\"${item.Price}\" data-description=\"${item.Description || ''}\"><ion-icon name=\"create-outline\"></ion-icon> Edit</button>
      <button class=\"menu-btn btn-danger delete-btn\" data-id=\"${item.Menu_Item_ID}\"><ion-icon name=\"trash-outline\"></ion-icon> Delete</button>
    </td>
  `;
        if (isNew) {
            tbody.appendChild(tr);
            tr.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
            tbody.replaceChild(tr, tbody.querySelector(`tr[data-id='${item.Menu_Item_ID}']`));
        }
        // Re-attach event listeners
        tr.querySelector('.edit-btn').onclick = () => {
            menuAction.value = 'edit';
            menuId.value = item.Menu_Item_ID;
            dishName.value = item.Dish_Name;
            dishCategory.value = item.Category;
            dishPrice.value = item.Price;
            dishDescription.value = item.Description || '';
            document.getElementById('modalTitle').innerText = 'Edit Menu Item';
            menuModal.style.display = 'flex';
        };
        tr.querySelector('.delete-btn').onclick = () => {
            if (confirm('Are you sure you want to delete this item?')) {
                fetch('../admin_section/menu_items.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: 'action=delete&id=' + encodeURIComponent(item.Menu_Item_ID)
                    })
                    .then(res => {
                        if (!res.ok) {
                            return res.text().then(t => { throw new Error('Request failed: ' + res.status + ' ' + t.slice(0, 200)); });
                        }
                        const ct = res.headers.get('content-type') || '';
                        if (!ct.includes('application/json')) {
                            return res.text().then(t => { throw new Error('Expected JSON, got: ' + ct + ' ' + t.slice(0, 200)); });
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (data.success) {
                            tr.remove();
                        } else {
                            alert(data.error || 'Failed to delete.');
                        }
                    });
            }
        };
    }
})();
</script>