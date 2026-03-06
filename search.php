<?php include 'db.php'; include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Patient — PUP Dental</title>
    <link rel="stylesheet" href="./style/search.css">
</head>
<body>

<!-- ===== STICKY HEADER ===== -->
<header class="site-header">
    <div class="header-inner">
        <div class="header-brand">
            <div class="header-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M12 2C8 2 5 5 5 8c0 2 .5 4 1 6l1 7h2l1-5h4l1 5h2l1-7c.5-2 1-4 1-6 0-3-3-6-7-6z"/>
                </svg>
            </div>
            <div>
                <div class="header-title">PUP Dental Management</div>
                <div class="header-subtitle">Patient Search</div>
            </div>
        </div>
        <a class="header-back" href="<?= ($role === 'receptionist') ? 'receptionist/receptionist_dashboard.php' : 'index.php' ?>">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Home
        </a>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<div class="page-wrapper">

    <!-- Page Title -->
    <div class="page-title-bar">
        <h1>Search Patient</h1>
        <p class="subtitle">Find a patient by name, ID, or contact number.</p>
        <div class="title-accent"></div>
    </div>

    <!-- Search Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/>
                </svg>
            </div>
            <span class="card-title">Search</span>
        </div>
        <div class="card-body">
            <form method="GET">
                <div class="search-bar">
                    <div class="search-wrap">
                        <input
                            type="text"
                            name="q"
                            placeholder="Search by name, ID, or contact number…"
                            value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>"
                            autofocus
                        >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/>
                        </svg>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>
                        Search
                    </button>
                    <?php if (!empty($_GET['q'])): ?>
                        <a href="search.php" class="btn btn-outline">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php
    /* ===== QUERY LOGIC (unchanged) ===== */
    $query = '';
    $results = [];

    if (isset($_GET['q']) && trim($_GET['q']) !== '') {
        $query = trim($_GET['q']);
        $terms = explode(' ', $query);

        $sql = "SELECT * FROM patients WHERE ";
        $params = [];
        $conditions = [];

        foreach ($terms as $term) {
            $term = trim($term);
            if ($term === '') continue;
            $conditions[] = "(name LIKE ? OR id LIKE ? OR contact LIKE ?)";
            $wildcardTerm = "%$term%";
            $params[] = $wildcardTerm;
            $params[] = $wildcardTerm;
            $params[] = $wildcardTerm;
        }

        $sql .= implode(' AND ', $conditions);
        $sql .= " ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->query("SELECT * FROM patients ORDER BY id DESC");
    }

    $results = $stmt->fetchAll();
    ?>

    <!-- Results Card -->
    <div class="card">
        <div class="card-header">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
            </div>
            <span class="card-title">
                <?php if ($query): ?>
                    Results for &ldquo;<?= htmlspecialchars($query) ?>&rdquo;
                <?php else: ?>
                    All Patients
                <?php endif; ?>
            </span>
        </div>

        <?php if (count($results) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Full Name</th>
                            <th>Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr onclick="window.location='profile-view.php?id=<?= htmlspecialchars($row['id']) ?>'">
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['contact']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-footer">
                <?= count($results) ?> patient<?= count($results) !== 1 ? 's' : '' ?> found
            </div>

        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/>
                    </svg>
                </div>
                <p>No patients found<?= $query ? ' for &ldquo;' . htmlspecialchars($query) . '&rdquo;' : '' ?>.</p>
                <?php if ($query): ?>
                    <p class="empty-hint">Try a different name, ID, or contact number.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</div><!-- /.page-wrapper -->

</body>
</html>
