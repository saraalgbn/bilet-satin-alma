</main>
    <?php global $auth; ?>
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-bus me-2"></i>Bus Tickets</h5>
                    <p class="mb-0"><?php echo __('trusted_partner'); ?></p>
                </div>
                <div class="col-md-6">
                    <h6><?php echo __('quick_links'); ?></h6>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo route('home'); ?>" class="text-light text-decoration-none"><?php echo __('home'); ?></a></li>
                        <li><a href="<?php echo route('search'); ?>" class="text-light text-decoration-none"><?php echo __('search_trips'); ?></a></li>
                        <?php if (!$auth->isLoggedIn()): ?>
                            <li><a href="<?php echo route('login'); ?>" class="text-light text-decoration-none"><?php echo __('login'); ?></a></li>
                            <li><a href="<?php echo route('register'); ?>" class="text-light text-decoration-none"><?php echo __('register'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <hr class="mt-4">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Bus Tickets. <?php echo __('all_rights_reserved'); ?></p>
            </div>
        </div>
    </footer>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="/bilet-satin-alma/assets/js/main.js"></script>
</body>
</html>