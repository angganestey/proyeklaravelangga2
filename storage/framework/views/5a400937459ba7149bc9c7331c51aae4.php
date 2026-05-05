<!DOCTYPE html>
<html>
<head>
    <title>Data Kurikulum</title>
</head>
<body>
    <h2>Data Kurikulum</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kurikulum</th>
                <th>Tahun</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $kurikulum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($k->nama_kurikulum_angga); ?></td>
                <td><?php echo e($k->tahun_angga); ?></td>
                <td><?php echo e($k->status_angga); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\proyeklaravelangga2\resources\views/kurikulum_angga.blade.php ENDPATH**/ ?>