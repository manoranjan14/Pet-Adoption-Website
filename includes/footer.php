    <footer class="main-footer">
        <div class="container footer-content">
            <h3 style="color: white; margin-bottom: 1rem; font-size: 1.8rem;"><i class="fa-solid fa-paw"></i> Pet Adoption</h3>
            <p style="color: rgba(255,255,255,0.7); max-width: 400px; margin: 0 auto; line-height: 1.6;">Bringing joy to families and homes to pets. Adopt a pet today and save a life.</p>
            <div class="footer-links">
                <a href="index.php"><i class="fa fa-home"></i> Home</a>
                <a href="contacts.php"><i class="fa fa-envelope"></i> Contact</a>
            </div>
            <p class="copyright">&copy; <?php echo date('Y'); ?> Pet Adoption Platform. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- JS Scripts for modal and interactive logic -->
    <script>
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.classList.remove('active');
            }
        }
        
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if(!container) return;
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            const color = type === 'success' ? 'var(--secondary)' : 'var(--primary)';
            
            toast.innerHTML = `<i class="fa ${icon}" style="color: ${color}; font-size: 1.5rem;"></i> <div>${message}</div>`;
            
            container.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => toast.classList.add('show'), 10);
            
            // Remove after 3s
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400); // wait for transition
            }, 3000);
        }
    </script>
    
    <?php if (isset($_SESSION['toast_msg'])) { 
        $t_msg = addslashes($_SESSION['toast_msg']);
        $t_type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : 'success';
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            showToast("<?php echo $t_msg; ?>", "<?php echo $t_type; ?>");
        });
    </script>
    <?php 
        unset($_SESSION['toast_msg']);
        unset($_SESSION['toast_type']);
    } ?>
</body>
</html>