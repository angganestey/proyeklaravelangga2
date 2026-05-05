<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
</head>
<body>
    <h2>Data Kelas</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Wali Kelas</th>
                <th>Ruangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $kls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($kls->nama_kelas_angga); ?></td>
                <td><?php echo e($kls->wali_kelas_angga); ?></td>
                <td><?php echo e($kls->ruangan_angga); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\proyeklaravelangga2\resources\views/kelas_angga.blade.php ENDPATH**/ ?>