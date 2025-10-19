<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'App'); ?></title>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body>
    <header>
        <!-- Your header content -->
    </header>

    <main>
        <?php echo e($slot); ?> <!-- Livewire will inject the component content here -->
    </main>

    <footer>
        <!-- Your footer content -->
    </footer>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>

        
    

            <!-- Page Content -->
            
            
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\components\layouts\app.blade.php ENDPATH**/ ?>