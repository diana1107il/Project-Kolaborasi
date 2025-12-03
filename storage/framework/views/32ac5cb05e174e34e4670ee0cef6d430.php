

<?php $__env->startSection('content'); ?>
<style>
    .home-card {
        background: linear-gradient(135deg, #c9b3ffff, #6e4dffff);
        border-radius: 22px;
        padding: 40px;
        box-shadow: 0 6px 20px rgba(81, 50, 255, 0.35);
        border: none;
    }

    .home-title {
        text-align: center;
        font-weight: 800;
        color: #2100a3ff;
        font-size: 30px;
        margin-bottom: 10px;
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.4);
    }

    .home-text {
        text-align: center;
        color: #03004dff;
        font-size: 18px;
        margin-bottom: 30px;
        font-weight: 500;
    }

    .btn-custom {
        background: #3a00ccff;
        color: white;
        font-weight: 700;
        padding: 12px 30px;
        border-radius: 30px;
        transition: 0.25s;
        font-size: 16px;
        border: none;
        box-shadow: 0 3px 10px rgba(45, 0, 180, 0.4);
    }

    .btn-custom:hover {
        background: #140099ff;
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 5px 14px rgba(36, 0, 120, 0.5);
    }
</style>

<div class="container mt-5">
    <div class="home-card">
        <h2 class="home-title">Selamat Datang </h2>

        <p class="home-text">
            <?php echo e(Auth::check() ? Auth::user()->name : 'Pengguna'); ?> <br>
            Temukan berbagai buku menarik yang anda cari di sini!
        </p>

        <div class="text-center">
            <a href="<?php echo e(route('produk.index')); ?>" class="btn btn-custom">
                Lihat Produk Buku
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kecantikan\kolaborasi\resources\views/home.blade.php ENDPATH**/ ?>