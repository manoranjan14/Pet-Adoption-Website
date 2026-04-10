<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include('includes/dbconn.php');

// Handle Order Actions securely
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['deliver']) || isset($_POST['cancel'])) {
        $status = isset($_POST['deliver']) ? 'Completed' : 'Cancel';
        $order_id = intval($_POST['fdid']);
        
        $stmt = $con->prepare("UPDATE tblorders SET ostatus = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        $stmt->close();
        
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | Pet Adoption Platform</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/main.css" rel="stylesheet">
    <script>
    function printContent(el){
        var printcontent = document.getElementById(el).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        document.body.innerHTML = originalContents;
    }
    
    function toggleAdminMenu() {
        const menu = document.getElementById('admin-dropdown');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
    </script>
</head>
<body>
    <nav class="navbar text-center">
        <a href="index.php" class="logo">
            <i class="fa fa-paw"></i> Admin Dashboard
        </a>
        <ul class="nav-links" style="align-items:center;">
            <li style="position:relative;">
                <a href="#" onclick="toggleAdminMenu()"><i class="fa fa-th"></i> Manage Pets <i class="fa fa-caret-down"></i></a>
                <ul id="admin-dropdown" style="display:none; position:absolute; top: 100%; left:0; background:white; padding:1rem; box-shadow:var(--shadow); list-style:none; border-radius:8px; min-width: 150px;">
                    <li style="margin-bottom:0.5rem;"><a href="addcnp.php">Add Pet</a></li>
                    <li><a href="update_cnp.php">Update/Delete Pet</a></li>
                </ul>
            </li>
            <li><a href="index.php"><i class="fa fa-calendar"></i> Orders</a></li>
            <li><a href="adminacc.php"><i class="fa fa-user"></i> Admin Account</a></li>
            <li><a href="logout_process.php" class="btn btn-primary"><i class="fa fa-sign-out-alt"></i> Logout</a></li>                  
        </ul>
    </nav>

    <div class="container" style="min-height: 70vh;">
        <h2 style="margin-bottom: 2rem; color: var(--dark);"><i class="fa fa-list"></i> Recent Orders</h2>
        
        <div class="card" style="padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center;">
                    <p style="margin: 0;"><em>Order List</em></p>
                    <input type="text" id="orderSearch" onkeyup="searchTable()" placeholder="Search orders..." class="form-control" style="width: 250px; margin-left: 1rem; padding: 0.5rem;">
                    <select id="statusFilter" class="form-control" style="width: 150px; margin-left: 1rem; padding: 0.5rem;" onchange="searchTable()">
                        <option value="">All Statuses</option>
                        <option value="New">Pending (New)</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancel">Cancelled</option>
                    </select>
                </div>
                <div>
                    <button onClick="window.print()" class="btn btn-secondary"><i class="fa fa-print"></i> Print</button>
                    <a href="index.php" class="btn btn-primary"><i class="fa fa-sync"></i> Refresh</a>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table id="orderTable" style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background: var(--dark); color: white;">
                        <tr>
                            <th style="padding: 1rem;">Action</th>
                            <th style="padding: 1rem; cursor:pointer;" onclick="sortTable(1)">Customer <i class="fa fa-sort" style="font-size:0.8rem; opacity:0.5;"></i></th>
                            <th style="padding: 1rem; cursor:pointer;" onclick="sortTable(2)">Pet Name <i class="fa fa-sort" style="font-size:0.8rem; opacity:0.5;"></i></th>
                            <th style="padding: 1rem; cursor:pointer;" onclick="sortTable(3)">Address <i class="fa fa-sort" style="font-size:0.8rem; opacity:0.5;"></i></th>
                            <th style="padding: 1rem; cursor:pointer;" onclick="sortTable(4)">Contact <i class="fa fa-sort" style="font-size:0.8rem; opacity:0.5;"></i></th>
                            <th style="padding: 1rem; cursor:pointer;" onclick="sortTable(5)">Date <i class="fa fa-sort" style="font-size:0.8rem; opacity:0.5;"></i></th>
                            <th style="padding: 1rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT o.*, c.name, c.image, c.price, c.description FROM tblorders o LEFT JOIN tblcnp c ON o.cnpoid = c.id ORDER BY o.id DESC LIMIT 100";
                        $result = mysqli_query($con, $sql);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $total = floatval($row['price']) * intval($row['oqty']);
                        ?>
                        <tr class="order-row" data-id="<?php echo $row['id']; ?>" style="border-bottom: 1px solid #eee;">
                            <td style="padding: 1rem;">
                                <button onclick="openModal('viewModal<?php echo $row['id']; ?>')" class="btn btn-secondary" style="padding:0.5rem 1rem;"><i class="fa fa-search"></i> View</button>
                            </td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($row['cname']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($row['address']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($row['contact']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($row['timestamp']); ?></td>
                            <td style="padding: 1rem;" data-status="<?php echo htmlspecialchars($row['ostatus']); ?>">
                                <?php 
                                    if(strtolower($row['ostatus']) == 'new') echo '<span style="color:#e67e22; font-weight:bold;">New</span>';
                                    else if(strtolower($row['ostatus']) == 'completed') echo '<span style="color:var(--secondary); font-weight:bold;">Completed</span>';
                                    else echo '<span style="color:var(--primary); font-weight:bold;">Cancelled</span>';
                                ?>
                            </td>
                        </tr>

                        <!-- Order View Modal -->
                        <div class="modal-overlay" id="viewModal<?php echo $row['id']; ?>">
                            <div class="modal-content" style="max-width: 600px;">
                                <span class="modal-close" onclick="closeModal('viewModal<?php echo $row['id']; ?>')">&times;</span>
                                <h2><i class="fa fa-exclamation-circle text-primary"></i> Order Information</h2>
                                
                                <form method="post" action="">
                                    <div id="printArea<?php echo $row['id']; ?>" style="text-align: left; margin-top: 2rem;">
                                        <input type="hidden" name="fdid" value="<?php echo $row['id']; ?>">
                                        
                                        <div style="display:flex; justify-content:space-between; margin-bottom:1rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                                            <div>
                                                <p><strong>Pet:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                                                <p><strong>Price:</strong> Rs. <?php echo htmlspecialchars($row['price']); ?></p>
                                                <p><strong>Qty:</strong> <?php echo htmlspecialchars($row['oqty']); ?></p>
                                                <p><strong>Total:</strong> Rs. <?php echo number_format($total, 2); ?></p>
                                            </div>
                                            <div>
                                                <img src="<?php echo htmlspecialchars($row['image']); ?>" width="90" style="border-radius: 8px;">
                                            </div>
                                        </div>
                                        
                                        <h4 style="color:var(--dark); margin-bottom:1rem;">Customer Details</h4>
                                        <div style="background:#f9f9f9; padding: 1rem; border-radius: 8px;">
                                            <p><strong>Ordered By:</strong> <?php echo htmlspecialchars($row['cname']); ?></p>
                                            <p><strong>Address:</strong> <?php echo htmlspecialchars($row['address']); ?></p>
                                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
                                            <p><strong>Date Ordered:</strong> <?php echo htmlspecialchars($row['timestamp']); ?></p>
                                            <p><strong>Status:</strong> <span style="color:var(--secondary); font-weight:bold;"><?php echo htmlspecialchars($row['ostatus']); ?></span></p>
                                        </div>
                                    </div>
                                    
                                    <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
                                        <button type="button" onClick="printContent('printArea<?php echo $row['id']; ?>')" class="btn btn-secondary"><i class="fa fa-print"></i> Receipt</button>
                                        <?php if(strtolower($row['ostatus']) == 'new') { ?>
                                        <button type="submit" name="cancel" class="btn" style="background:#dc3545; color:white;"><i class="fa fa-ban"></i> Cancel</button>
                                        <button type="submit" name="deliver" class="btn btn-primary"><i class="fa fa-check"></i> Complete</button>
                                        <?php } ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <?php 
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="7" style="padding: 2rem; text-align: center; color: #999;">No orders found.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
    function searchTable() {
        var input = document.getElementById("orderSearch");
        var filter = input.value.toUpperCase();
        var statusFilter = document.getElementById("statusFilter").value.toUpperCase();
        var table = document.getElementById("orderTable");
        var tr = table.querySelectorAll("tbody > tr.order-row");
        for (var i = 0; i < tr.length; i++) {
            var rowStatusAttr = tr[i].querySelector("td[data-status]");
            var rowStatus = rowStatusAttr ? rowStatusAttr.getAttribute("data-status").toUpperCase() : "";
            var textMatch = false;
            var statusMatch = false;
            
            // Check status
            if (statusFilter === "" || rowStatus === statusFilter) {
                statusMatch = true;
            }
            
            // Check text
            var td = tr[i].getElementsByTagName("td");
            for (var j = 1; j < td.length - 1; j++) { // Skip action and status
                if (td[j]) {
                    var txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        textMatch = true;
                        break;
                    }
                }
            }
            
            if (statusMatch && (filter === "" || textMatch)) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }

    function sortTable(n) {
        var table = document.getElementById("orderTable");
        var switching = true, dir = "asc", switchcount = 0;
        while (switching) {
            switching = false;
            // Target only the distinct order rows, skip modals nested inside
            var rows = Array.from(table.querySelectorAll("tbody > tr.order-row"));
            for (var i = 0; i < (rows.length - 1); i++) {
                var shouldSwitch = false;
                var x = rows[i].getElementsByTagName("TD")[n];
                var y = rows[i + 1].getElementsByTagName("TD")[n];
                var cmpX = x.innerHTML.toLowerCase();
                var cmpY = y.innerHTML.toLowerCase();

                if (dir == "asc") {
                    if (cmpX > cmpY) { shouldSwitch = true; break; }
                } else if (dir == "desc") {
                    if (cmpX < cmpY) { shouldSwitch = true; break; }
                }
            }
            if (shouldSwitch) {
                // Determine the next element after current row's modal to safely reposition both
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                // Re-insert its modal directly right after it
                var modalY = document.getElementById("viewModal" + rows[i+1].getAttribute("data-id"));
                if(modalY) rows[i+1].parentNode.insertBefore(modalY, rows[i+1].nextSibling);
                var modalX = document.getElementById("viewModal" + rows[i].getAttribute("data-id"));
                if(modalX) rows[i].parentNode.insertBefore(modalX, rows[i].nextSibling);
                
                switching = true;
                switchcount++; 
            } else {
                if (switchcount == 0 && dir == "asc") {
                    dir = "desc";
                    switching = true;
                }
            }
        }
    }
    </script>

    <?php include('includes/footer.php'); ?>
