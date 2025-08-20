<?php
require_once __DIR__ . '/../config/databaseConnector.php';
require_once __DIR__ . '/Table.php';
$tables = new TableManager($conn);

// Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    header('Content-Type: application/json');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $status = trim($_POST['status'] ?? 'Available');
    $imagePath = $tables->uploadImage($_FILES['image'] ?? null, 'table_' . $capacity);
    if ($capacity > 0) {
        $newId = $tables->add([
            'capacity' => $capacity,
            'status' => $status,
            'image_path' => $imagePath,
        ]);
        echo json_encode(['success' => true, 'id' => $newId]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Capacity is required']);
    exit;
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    header('Content-Type: application/json');
    $id = (int)($_POST['id'] ?? 0);
    $capacity = (int)($_POST['capacity'] ?? 0);
    $status = trim($_POST['status'] ?? 'Available');
    $imagePath = $tables->uploadImage($_FILES['image'] ?? null, 'table_' . $capacity);
    if ($id && $capacity > 0) {
        $payload = [
            'capacity' => $capacity,
            'status' => $status,
        ];
        if ($imagePath !== null) {
            $payload['image_path'] = $imagePath;
        }
        $tables->update($id, $payload);
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    header('Content-Type: application/json');
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $tables->delete($id);
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'error' => 'Missing ID']);
    exit;
}

// Get one
if (isset($_GET['get_item'])) {
    header('Content-Type: application/json');
    if (($_GET['id'] ?? '') === 'last') {
        echo json_encode($tables->getLast() ?: []);
    } else {
        echo json_encode($tables->getById((int)$_GET['id']));
    }
    exit;
}

$rows = $tables->getAll();
?>
<link rel="stylesheet" href="../assets/css/menu_items.css">
<div class="dashboard-content">
    <h1>
        <ion-icon name="grid-outline"></ion-icon>
        Tables
    </h1>
    <div class="card menu-card">
        <h2 class="card-title">All Tables</h2>
        <div class="card-body menu-table-wrapper">
            <table class="menu-table" id="tablesTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rows) > 0): ?>
                        <?php foreach ($rows as $t): ?>
                            <tr data-id="<?= $t['Table_ID'] ?>">
                                <td>
                                    <?php if (!empty($t['Image_Path'])): ?>
                                        <img src="../<?= htmlspecialchars($t['Image_Path']) ?>" alt="table" class="menu-thumb">
                                    <?php else: ?>
                                        <div class="menu-thumb placeholder"><ion-icon name="image-outline"></ion-icon></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int)$t['Capacity'] ?></td>
                                <td><?= htmlspecialchars($t['Status'] ?? 'Available') ?></td>
                                <td>
                                    <button class="menu-btn edit-btn" data-id="<?= $t['Table_ID'] ?>" data-capacity="<?= (int)$t['Capacity'] ?>" data-status="<?= htmlspecialchars($t['Status'] ?? 'Available') ?>" data-image="<?= htmlspecialchars($t['Image_Path'] ?? '') ?>">
                                        <ion-icon name="create-outline"></ion-icon> Edit
                                    </button>
                                    <button class="menu-btn btn-danger delete-btn" data-id="<?= $t['Table_ID'] ?>">
                                        <ion-icon name="trash-outline"></ion-icon> Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No tables found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <button class="add-menu-btn" id="addTableBtn">
        <ion-icon name="add-circle-outline"></ion-icon> Add New Table
    </button>
</div>

<div id="tableModal" class="modal">
    <div class="modal-content">
        <span id="closeTableModal" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.5em;">&times;</span>
        <h2 id="tableModalTitle">Add Table</h2>
        <form id="tableForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="tableId">
            <input type="hidden" name="action" id="tableAction" value="add">
            <div style="margin-bottom:12px;">
                <label>Capacity</label><br>
                <input type="number" name="capacity" id="tableCapacity" min="1" required style="width:100%;padding:8px;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Image</label><br>
                <input type="file" name="image" id="tableImage" accept="image/*" style="width:100%;padding:8px;background:#fff;border-radius:8px;">
                <div id="tableImagePreviewWrapper" style="margin-top:8px;display:none;">
                    <img id="tableImagePreview" src="" alt="Preview" class="menu-thumb" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #e6e6e6;" />
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label>Status</label><br>
                <input type="text" name="status" id="tableStatus" value="Available" style="width:100%;padding:8px;">
            </div>
            <button type="submit" class="menu-btn" id="tableSaveBtn"><span>Save</span></button>
        </form>
    </div>
    </div>
<script>
(function(){
    const tableModal = document.getElementById('tableModal');
    const addTableBtn = document.getElementById('addTableBtn');
    const closeTableModal = document.getElementById('closeTableModal');
    const tableForm = document.getElementById('tableForm');
    const tableAction = document.getElementById('tableAction');
    const tableId = document.getElementById('tableId');
    const tableCapacity = document.getElementById('tableCapacity');
    const tableStatus = document.getElementById('tableStatus');

    addTableBtn.onclick = () => {
        tableForm.reset();
        tableAction.value = 'add';
        tableId.value = '';
        document.getElementById('tableModalTitle').innerText = 'Add Table';
        tableModal.style.display = 'flex';
    };
    closeTableModal.onclick = () => tableModal.style.display = 'none';
    window.onclick = e => { if (e.target === tableModal) tableModal.style.display = 'none'; };
    document.addEventListener('keydown', ev => { if (ev.key === 'Escape') tableModal.style.display = 'none'; });

    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.onclick = () => {
            tableAction.value = 'edit';
            tableId.value = btn.dataset.id;
            tableCapacity.value = btn.dataset.capacity;
            tableStatus.value = btn.dataset.status;
            const img = btn.dataset.image || '';
            const wrap = document.getElementById('tableImagePreviewWrapper');
            const preview = document.getElementById('tableImagePreview');
            if (img) { preview.src = `../${img}`; wrap.style.display = 'block'; } else { preview.src = ''; wrap.style.display = 'none'; }
            document.getElementById('tableModalTitle').innerText = 'Edit Table';
            tableModal.style.display = 'flex';
        };
    });

    document.getElementById('tableImage').addEventListener('change', function(){
        const file = this.files && this.files[0];
        const wrap = document.getElementById('tableImagePreviewWrapper');
        const preview = document.getElementById('tableImagePreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => { preview.src = ev.target.result; wrap.style.display = 'block'; };
            reader.readAsDataURL(file);
        }
    });

    tableForm.onsubmit = function(e){
        e.preventDefault();
        const fd = new FormData(tableForm);
        fetch('../admin_section/tables.php', { method: 'POST', body: fd })
            .then(res => {
                if (!res.ok) return res.text().then(t => { throw new Error('Request failed: ' + res.status + ' ' + t.slice(0,200)); });
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) return res.text().then(t => { throw new Error('Expected JSON, got: ' + ct + ' ' + t.slice(0,200)); });
                return res.json();
            })
            .then(data => {
                if (!data.success) { alert(data.error || 'Failed'); return; }
                const isNew = tableAction.value === 'add';
                const id = isNew ? (data.id || 'last') : tableId.value;
                fetch('../admin_section/tables.php?get_item=1&id=' + id)
                    .then(r => r.json())
                    .then(item => { updateRow(item, isNew); tableModal.style.display = 'none'; });
            });
    };

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.onclick = () => {
            if (!confirm('Delete this table?')) return;
            fetch('../admin_section/tables.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=delete&id=' + encodeURIComponent(btn.dataset.id)
            }).then(r => r.json()).then(data => {
                if (data.success) { document.querySelector(`tr[data-id='${btn.dataset.id}']`).remove(); }
                else alert(data.error || 'Failed to delete');
            });
        };
    });

    function updateRow(item, isNew){
        const tbody = document.querySelector('#tablesTable tbody');
        let tr = isNew ? document.createElement('tr') : tbody.querySelector(`tr[data-id='${item.Table_ID}']`);
        tr.setAttribute('data-id', item.Table_ID);
        tr.innerHTML = `
            <td>${item.Image_Path ? `<img src="../${item.Image_Path}" class="menu-thumb" alt="table">` : `<div class="menu-thumb placeholder"><ion-icon name="image-outline"></ion-icon></div>`}</td>
            <td>${item.Capacity}</td>
            <td>${item.Status || 'Available'}</td>
            <td>
                <button class="menu-btn edit-btn" data-id="${item.Table_ID}" data-capacity="${item.Capacity}" data-location="${item.Location || ''}" data-status="${item.Status || 'Available'}" data-image="${item.Image_Path || ''}"><ion-icon name="create-outline"></ion-icon> Edit</button>
                <button class="menu-btn btn-danger delete-btn" data-id="${item.Table_ID}"><ion-icon name="trash-outline"></ion-icon> Delete</button>
            </td>
        `;
        if (isNew) { tbody.appendChild(tr); tr.scrollIntoView({behavior:'smooth', block:'nearest'}); }
        else { tbody.replaceChild(tr, tbody.querySelector(`tr[data-id='${item.Table_ID}']`)); }

        tr.querySelector('.edit-btn').onclick = () => {
            tableAction.value = 'edit';
            tableId.value = item.Table_ID;
            tableCapacity.value = item.Capacity;
            tableStatus.value = item.Status || 'Available';
            document.getElementById('tableModalTitle').innerText = 'Edit Table';
            tableModal.style.display = 'flex';
        };
        tr.querySelector('.delete-btn').onclick = () => {
            if (!confirm('Delete this table?')) return;
            fetch('../admin_section/tables.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'action=delete&id=' + encodeURIComponent(item.Table_ID) })
                .then(r => r.json()).then(data => { if (data.success) tr.remove(); else alert(data.error || 'Failed'); });
        };
    }
})();
</script>


