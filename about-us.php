<?php 
session_start();
if(isset($_SESSION['username'])) { 
    include('includes/admin.php');
    exit();
} 
?>
<?php include('includes/header.php'); ?>

<section class="hero" style="min-height: 40vh; padding: 4rem 1rem;">
    <h1>About <span>Our Mission</span></h1>
    <p>Dedicated to rescuing, caring for, and rehoming innocent animals.</p>
</section>

<div class="container" style="margin-top: 2rem; margin-bottom: 2rem;">
    <div class="grid" style="grid-template-columns: 1fr 1fr; align-items: center;">
        <div class="card" style="padding: 2.5rem; text-align: left;">
            <h2 style="color: var(--primary);">Straycare Initiative</h2>
            <br>
            <p><strong>Stray care is an important aspect of our day-to-day life.</strong></p>
            <p>Many animals lose their life due to accidents or disasters. Rescuing such animals is our responsibility. There's nothing much to do, just use our animal helpline number and provide your location so we can rescue the animal.</p>
            <p>The caretaker with this initiative can give a safe shelter to that animal & help the innocent get back to life.</p>
            
            <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(255,126,103,0.1); border-radius: var(--border-radius); border-left: 4px solid var(--primary);">
                <h3 style="color: var(--primary); margin: 0;">Straycare Helpline</h3>
                <p style="font-size: 1.5rem; font-weight: bold; color: var(--dark); margin: 0;">9892600158</p>
            </div>
        </div>
        
        <div style="border-radius: var(--border-radius); overflow: hidden; box-shadow: var(--shadow); height: 100%;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1885.6724202802718!2d72.8872068638306!3d19.04857019438925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c8add67e7477%3A0xe4c193f994c7723!2sVivekanand%20Education%20Society&#39;s%20College%20of%20Arts%2C%20Science%20%26%20Commerce!5e0!3m2!1sen!2sin!4v1660711608781!5m2!1sen!2sin" width="100%" height="100%" style="border:0; min-height:400px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<?php include('partials/loginModal.php'); ?>
<?php include('partials/userlogin.php'); ?>

<?php include('includes/footer.php'); ?>