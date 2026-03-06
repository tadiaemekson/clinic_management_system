<?php
include 'db.php';
include 'header.php';

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;
$search = $_GET['search'] ?? '';

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $generic = $_POST['generic_name'];
    $brand = $_POST['brand_name'];
    $strength = $_POST['dosage_strength'];
    $form = $_POST['dosage_form'];
    $category = $_POST['pharmacologic_category'];
    $packaging = $_POST['packaging'];
    $current = (int)$_POST['current_stock'];
    $adjustment = (int)$_POST['stock_adjustment'];
    $stocks = $current + $adjustment;

    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO inventory (generic_name, brand_name, dosage_strength, dosage_form, pharmacologic_category, packaging, available_stocks) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$generic, $brand, $strength, $form, $category, $packaging, $stocks]);
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE inventory SET generic_name=?, brand_name=?, dosage_strength=?, dosage_form=?, pharmacologic_category=?, packaging=?, available_stocks=? WHERE id=?");
        $stmt->execute([$generic, $brand, $strength, $form, $category, $packaging, $stocks, $_POST['id']]);
    }

    header("Location: inventory.php");
    exit;
}

// Handle delete
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: inventory.php");
    exit;
}

// Handle edit
$editData = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch filtered data
$searchQuery = "";
$params = [];

if ($search) {
    $searchQuery = "WHERE generic_name LIKE :search OR brand_name LIKE :search OR pharmacologic_category LIKE :search OR dosage_form LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

// Count total for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM inventory $searchQuery");
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);

// Fetch paginated data
$stmt = $pdo->prepare("SELECT * FROM inventory $searchQuery ORDER BY id ASC LIMIT :limit OFFSET :offset");
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drug Inventory — PUP Dental</title>
    <link rel="stylesheet" href="./style/inventory.css">
</head>
<body>

<!-- ===== STICKY HEADER ===== -->
<header class="site-header">
    <div class="header-inner">
        <div class="header-brand">
            <div class="header-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M3 3h18v4H3zM3 10h18v11H3z"/>
                    <line x1="8" y1="10" x2="8" y2="21"/>
                    <line x1="16" y1="10" x2="16" y2="21"/>
                </svg>
            </div>
            <div>
                <div class="header-title">PUP Dental Management</div>
                <div class="header-subtitle">Drug Inventory System</div>
            </div>
        </div>
        <button class="header-back" onclick="window.location.href='index.php'">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Dashboard
        </button>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1><?= $editData ? 'Edit Drug Entry' : 'Drug Inventory' ?></h1>
        <p class="subtitle"><?= $editData ? 'Update the details for this drug record.' : 'Manage medication stock, search, and reporting.' ?></p>
        <div class="title-accent"></div>
    </div>


    <!-- ===== ADD / EDIT FORM ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon <?= $editData ? 'gold' : '' ?>">
                <?php if ($editData): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <?php endif; ?>
            </div>
            <span class="card-title"><?= $editData ? 'Edit Drug Entry' : 'Add New Drug' ?></span>
        </div>

        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <?php endif; ?>
                <input type="hidden" name="current_stock" value="<?= $editData['available_stocks'] ?? 0 ?>">

                <div class="form-grid">
                    <div class="field-group">
                        <label for="generic_name">Generic Name</label>
                        <input id="generic_name" name="generic_name" value="<?= htmlspecialchars($editData['generic_name'] ?? '') ?>" required placeholder="e.g. Amoxicillin">
                    </div>

                    <div class="field-group">
                        <label for="brand_name">Brand Name</label>
                        <input id="brand_name" name="brand_name" value="<?= htmlspecialchars($editData['brand_name'] ?? '') ?>" required placeholder="e.g. Amoxil">
                    </div>

                    <div class="field-group">
                        <label for="dosage_strength">Dosage Strength</label>
                        <input id="dosage_strength" name="dosage_strength" value="<?= htmlspecialchars($editData['dosage_strength'] ?? '') ?>" required placeholder="e.g. 500mg">
                    </div>

                    <div class="field-group">
                        <label for="dosage_form">Dosage Form</label>
                        <input id="dosage_form" name="dosage_form" value="<?= htmlspecialchars($editData['dosage_form'] ?? '') ?>" required placeholder="e.g. Capsule">
                    </div>

                    <div class="field-group">
                        <label for="pharmacologic_category">Pharmacologic Category</label>
                        <input id="pharmacologic_category" name="pharmacologic_category" value="<?= htmlspecialchars($editData['pharmacologic_category'] ?? '') ?>" required placeholder="e.g. Antibiotic">
                    </div>

                    <div class="field-group">
                        <label for="packaging">Packaging</label>
                        <input id="packaging" name="packaging" value="<?= htmlspecialchars($editData['packaging'] ?? '') ?>" required placeholder="e.g. Box of 100">
                    </div>

                    <div class="field-group">
                        <label>Available Stocks (Current)</label>
                        <input type="number" value="<?= htmlspecialchars($editData['available_stocks'] ?? 0) ?>" disabled>
                        <span class="stock-note">Current count — read only. Use adjustment below.</span>
                    </div>

                    <div class="field-group">
                        <label for="stock_adjustment">Stock Adjustment (+/-)</label>
                        <input id="stock_adjustment" type="number" name="stock_adjustment" value="0" placeholder="Enter positive or negative number">
                        <span class="stock-note">Add or subtract from current stock.</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <?= $editData ? 'Update Drug' : 'Add Drug' ?>
                    </button>
                    <?php if ($editData): ?>
                        <a href="inventory.php" class="btn btn-outline">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>


    <!-- ===== SEARCH ===== -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon accent">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
            </div>
            <span class="card-title">Search Inventory</span>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="search-bar">
                    <div class="search-wrap">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                               placeholder="Search by generic name, brand, dosage form, or category…">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?>
                        <a href="inventory.php" class="btn btn-outline">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>


    <!-- ===== INVENTORY TABLE ===== -->
    <div class="card" id="inventory-list">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3h18v4H3zM3 10h18v11H3z"/></svg>
            </div>
            <span class="card-title">Inventory List<?= $search ? ' — Results for "' . htmlspecialchars($search) . '"' : '' ?></span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Generic Name</th>
                        <th>Brand Name</th>
                        <th>Strength</th>
                        <th>Form</th>
                        <th>Category</th>
                        <th>Packaging</th>
                        <th>Stocks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['id']) ?></td>
                        <td><?= htmlspecialchars($item['generic_name']) ?></td>
                        <td><?= htmlspecialchars($item['brand_name']) ?></td>
                        <td><?= htmlspecialchars($item['dosage_strength']) ?></td>
                        <td><?= htmlspecialchars($item['dosage_form']) ?></td>
                        <td><?= htmlspecialchars($item['pharmacologic_category']) ?></td>
                        <td><?= htmlspecialchars($item['packaging']) ?></td>
                        <td class="<?= $item['available_stocks'] < 10 ? 'stock-low' : 'stock-ok' ?>">
                            <?= htmlspecialchars($item['available_stocks']) ?>
                        </td>
                        <td>
                            <a class="action-link edit" href="?action=edit&id=<?= $item['id'] ?>">Edit</a>
                            <span class="action-sep">|</span>
                            <a class="action-link delete" href="?action=delete&id=<?= $item['id'] ?>" onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>#inventory-list"
                   class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>


    <!-- ===== IMPORT / EXPORT ===== -->
    <div class="utility-row">

        <!-- Export -->
        <div class="utility-card">
            <div class="utility-card-title">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="vertical-align:middle;margin-right:5px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export Inventory
            </div>
            <p style="font-size:0.78rem;color:var(--text-mid)">Download the current inventory as a CSV file.</p>
            <a href="export_inventory.php" class="btn btn-gold">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download CSV
            </a>
        </div>

        <!-- Import -->
        <div class="utility-card">
            <div class="utility-card-title">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="vertical-align:middle;margin-right:5px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Import CSV
            </div>
            <p style="font-size:0.78rem;color:var(--text-mid)">Upload a CSV file to bulk-import inventory records.</p>
            <form method="POST" enctype="multipart/form-data" action="import_inventory.php">
                <div class="utility-card file-input-wrap" style="padding:0;border:none;box-shadow:none;background:none;gap:10px;display:flex;flex-wrap:wrap;align-items:center;">
                    <input type="file" name="csv_file" accept=".csv" required style="font-size:0.78rem;color:var(--text-mid);flex:1;min-width:120px;">
                    <button type="submit" class="btn btn-primary btn-sm">Upload</button>
                </div>
            </form>
        </div>

    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
