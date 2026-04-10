<?php 
session_start();
if(isset($_SESSION['username'])) { 
    // Admin was logged in based on original logic where 'username' was admin and user was normally 'username1'. 
    // It's a bit messy but we keep original routing logic.
    include('includes/admin.php');
    exit();
} 
?>
<?php include('includes/header.php'); ?>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Find Your New <span>Best Friend</span></h1>
    <p>Discover wide varieties of healthy, vaccinated, and loving pets waiting to find their forever homes with you.</p>
    <a href="available1.php" class="btn btn-primary btn-lg">Browse Available Pets</a>
</section>

<!-- MAIN CONTENT -->
<div class="container">
    <div class="section-title">Why Adopt From Us?</div>
    <div class="grid">
        <div class="card" style="text-align:center; padding:2rem;">
            <i class="fa-solid fa-heart fa-3x" style="color:var(--primary); margin-bottom:1rem;"></i>
            <h3>Healthy & Vaccinated</h3>
            <p>All our animals are checked by certified veterinarians and are fully vaccinated before adoption.</p>
        </div>
        <div class="card" style="text-align:center; padding:2rem;">
            <i class="fa-solid fa-home fa-3x" style="color:var(--secondary); margin-bottom:1rem;"></i>
            <h3>Loving Environment</h3>
            <p>Pets are raised and kept in friendly, homely environments to ensure they are well-socialized.</p>
        </div>
        <div class="card" style="text-align:center; padding:2rem;">
            <i class="fa-solid fa-shield-cat fa-3x" style="color:var(--dark); margin-bottom:1rem;"></i>
            <h3>Lifetime Support</h3>
            <p>We provide ongoing advice and support post-adoption to ensure you and your pet are thriving.</p>
        </div>
    </div>
</div>

<div style="background: rgba(2, 195, 154, 0.05); padding: 4rem 0;">
    <div class="container text-center">
        <h2>Our Location</h2>
        <p class="mb-2">Visit us directly to meet your future best friend!</p>
        <div style="border-radius:var(--border-radius); overflow:hidden; box-shadow:var(--shadow); display:inline-block; max-width: 100%;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1885.6724202802718!2d72.8872068638306!3d19.04857019438925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c8add67e7477%3A0xe4c193f994c7723!2sVivekanand%20Education%20Society&#39;s%20College%20of%20Arts%2C%20Science%20%26%20Commerce!5e0!3m2!1sen!2sin!4v1660711608781!5m2!1sen!2sin" width="800" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<!-- Modals -->
<?php include('partials/loginModal.php'); ?>
<?php include('partials/userlogin.php'); ?>

<?php include('includes/footer.php'); ?>
