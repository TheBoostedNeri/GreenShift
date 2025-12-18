<?php if (isset($_SESSION['Error'])): ?>
    <div class="alertError">
        <?php echo $_SESSION['Error']; ?>
        <button type="button" class="btn-close" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['Error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['Success'])): ?>
    <div class="alertSuccess">
        <?php echo $_SESSION['Success']; ?>
        <button type="button" class="btn-close"  aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['Success']); ?>
<?php endif; ?>
