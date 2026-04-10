<?php 
session_start();
if(isset($_SESSION['username'])) { 
    include('includes/admin.php');
    exit();
} 
?>
<?php include('includes/header.php'); ?>

<section class="hero" style="min-height: 40vh; padding: 4rem 1rem;">
    <h1>Get in <span>Touch</span></h1>
    <p>We'd love to hear from you. Reach out to us for adoptions, surrenders, or any inquiries.</p>
</section>

<div class="container" style="margin-top: 2rem; margin-bottom: 2rem;">
    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 3rem;">
        
        <!-- Contact Info Card -->
        <div class="card" style="padding: 2.5rem;">
            <h2 style="color: var(--primary); margin-bottom: 1.5rem;"><i class="fa fa-map-marker-alt"></i> Pet Adoption Center</h2>
            <div style="font-size: 1.1rem; line-height: 2;">
                <p><strong>Address:</strong> Chembur, Mumbai-400010, Maharashtra.</p>
                <p><strong>Tel/Phone:</strong> 9892600158</p>
                <p><strong>Email Address:</strong> manoranajan.10514@gmail.com</p>
                <hr style="margin: 1.5rem 0; border-top: 1px solid #eee;">
                
                <h3 style="color: var(--secondary);"><i class="fa fa-hands-helping"></i> Straycare Helpline</h3>
                <p style="font-size: 1.5rem; font-weight: bold; color: var(--dark);">9892600158</p>
            </div>
            
            <div style="margin-top: 2rem; display: flex; gap: 1rem; font-size: 1.5rem;">
                <a href="#" style="color: #3b5998;"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" style="color: #bc2a8d;"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" style="color: #1da1f2;"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" style="color: #ff0000;"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <!-- Rehoming Info Card -->
        <div class="card" style="padding: 2.5rem; background: var(--dark); color: white;">
            <h2 style="color: var(--secondary); margin-bottom: 1.5rem;">Re-homing A Pet?</h2>
            <p style="font-size: 1.1rem; margin-bottom: 1rem;">If you have a pet and need to rehome it, no worries. We ensure they find a great new household.</p>
            
            <h4 style="color: white; margin-top: 1.5rem;">Requirements to rehome:</h4>
            <ul style="list-style-position: inside; margin-bottom: 1.5rem; opacity: 0.9;">
                <li>Complete medical checkup reports</li>
                <li>Birth details</li>
                <li>Recent image of your pet</li>
            </ul>
            
            <p><strong>Email us the details of your pet and address of your current residence to:</strong></p>
            <a href="mailto:manoranajan.10514@gmail.com" class="btn btn-primary mt-1" style="width: 100%;">Email Us Now</a>
        </div>
    </div>
</div>

<?php include('partials/loginModal.php'); ?>
<?php include('partials/userlogin.php'); ?>

<?php include('includes/footer.php'); ?>