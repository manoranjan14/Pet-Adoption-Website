<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(isset($_SESSION['username'])) { 
    include('includes/admin.php');
    exit();
} 

if(isset($_POST['submit_adopt'])){
    include('includes/dbconn.php');
    $cname = trim($_POST['cname']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $pet_id = intval($_POST['pet_id']);
    $otype = trim($_POST['otype']);
    $datep = isset($_POST['datep']) ? trim($_POST['datep']) : '';
    
    $stmt = $con->prepare("SELECT COUNT(*) FROM tblorders WHERE cname = ? AND ostatus != 'Completed'");
    $stmt->bind_param("s", $cname);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    
    if($count >= 5){
        $_SESSION['toast_msg'] = "You reached the maximum limit of 5 active applications.";
        $_SESSION['toast_type'] = "error";
    } else {
        $stmt2 = $con->prepare("INSERT INTO tblorders (cname, address, contact, cnpoid, oqty, ostatus, otype, datepickup) VALUES (?, ?, ?, ?, 1, 'New', ?, ?)");
        $stmt2->bind_param("sssiis", $cname, $address, $contact, $pet_id, $otype, $datep);
        if($stmt2->execute()){
            $_SESSION['toast_msg'] = "Application submitted successfully! We will contact you soon.";
            $_SESSION['toast_type'] = "success";
        } else {
            $_SESSION['toast_msg'] = "Failed to submit. Please try again.";
            $_SESSION['toast_type'] = "error";
        }
        $stmt2->close();
    }
    header("Location: available1.php");
    exit();
}
?>
<?php include('includes/header.php'); ?>

<section class="hero" style="min-height: 40vh; padding: 4rem 1rem;">
    <h1>Available <span>Pets</span></h1>
    <p>Browse our list of pets currently looking for a loving home.</p>
</section>

<div class="container" style="margin-top: 2rem; margin-bottom: 2rem;">
    <div class="grid">
        <?php 
        include('includes/dbconn.php');
        
        $sql = "SELECT id, name, description, price, image FROM tblcnp WHERE status = 'available' ORDER BY id DESC";
        $result = mysqli_query($con, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                // Ensure image paths work safely. Sometimes they are stored with backslashes or just names.
                $imgPath = htmlspecialchars($row['image']);
                if(empty($imgPath)){
                    $imgPath = 'images/logo.jpg'; // fallback image
                }
        ?>
        <div class="card">
            <div class="card-img-wrapper">
                <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" onerror="this.src='images/logo.jpg'">
            </div>
            <div class="card-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 class="card-title" style="margin-bottom:0; color: var(--dark);"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <span class="badge" style="background: rgba(2, 195, 154, 0.1); color: var(--secondary);">Available</span>
                </div>
                <p class="card-text" style="font-size: 0.95rem; line-height: 1.5; margin-bottom: 1rem; flex-grow: 1;">
                    <?php echo htmlspecialchars($row['description']); ?>
                </p>
                <div style="margin-bottom: 1.5rem;">
                    <strong>Adoption Fee/Price: </strong> <span style="color: var(--primary); font-weight: bold;"><?php echo htmlspecialchars($row['price']); ?></span>
                </div>
                <?php if (!isset($_SESSION['username1']) && !isset($_SESSION['username'])) { ?>
                    <button class="btn btn-primary w-100" onclick="openModal('userlogin')"><i class="fa fa-shopping-cart"></i> Login to Adopt</button>
                <?php } else { ?>
                    <button class="btn btn-secondary w-100" onclick="document.getElementById('adopt_pet_id').value='<?php echo $row['id']; ?>'; openModal('adoptModal')"><i class="fa fa-heart"></i> Interested! Adopt Now</button>
                <?php } ?>
            </div>
        </div>
        <?php 
            }
        } else {
        ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: rgba(0,0,0,0.02); border-radius: var(--border-radius);">
                <i class="fa fa-search fa-4x" style="color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--dark);">No pets available at the moment.</h3>
                <p>Please check back later!</p>
            </div>
        <?php
        }
        if($result) {
            mysqli_free_result($result);
        }
        ?>
    </div>
</div>

<div class="modal-overlay" id="adoptModal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('adoptModal')">&times;</span>
        <h2 style="text-align: center; color: var(--secondary); margin-bottom: 1.5rem;"><i class="fa fa-paw"></i> Adoption Application</h2>
        <form method="POST" action="">
            <input type="hidden" id="adopt_pet_id" name="pet_id" value="">
            <div class="form-group">
                <label>Your Name *</label>
                <input type="text" class="form-control" name="cname" required>
            </div>
            <div class="form-group">
                <label>Address *</label>
                <textarea class="form-control" name="address" required></textarea>
            </div>
            <div class="form-group">
                <label>Contact Number *</label>
                <input type="text" class="form-control" name="contact" pattern="[0-9]+" title="Enter valid phone number" required>
            </div>
            <div class="form-group">
                <label>Delivery Method *</label>
                <select class="form-control" name="otype" required onchange="document.getElementById('pickupDateDiv').style.display = (this.value == 'Pick-up') ? 'block' : 'none';">
                    <option value="Deliver">Deliver to me</option>
                    <option value="Pick-up">I will Pick-up</option>
                </select>
            </div>
            <div class="form-group" id="pickupDateDiv" style="display:none;">
                <label>Pick-up Date</label>
                <input type="date" class="form-control" name="datep">
            </div>
            <button type="submit" name="submit_adopt" class="btn btn-secondary w-100 mt-1">Submit Application</button>
        </form>
    </div>
</div>

<?php include('partials/loginModal.php'); ?>
<?php include('partials/userlogin.php'); ?>

<?php include('includes/footer.php'); ?>