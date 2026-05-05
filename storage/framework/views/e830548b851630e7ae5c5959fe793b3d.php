<!DOCTYPE html>
<html>
<head>
    <title>Data Jadwal</title>
</head>
<body>
    <h2>Data Jadwal</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Mata Pelajaran</th>
                <th>Mulai</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($j->hari_angga); ?></td>
                <td><?php echo e($j->mata_pelajaran_angga); ?></td>
                <td><?php echo e($j->jam_mulai_angga); ?></td>
                <td><?php echo e($j->jam_selesai_angga); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\proyeklaravelangga2\resources\views/jadwal_angga.blade.php ENDPATH**/ ?>