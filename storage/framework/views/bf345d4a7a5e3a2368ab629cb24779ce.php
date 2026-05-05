<!DOCTYPE html>
<html>
<head>
    <title>Data Nilai</title>
</head>
<body>
    <h2>Data Nilai</h2>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $nilai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($n->nama_siswa_angga); ?></td>
                <td><?php echo e($n->uts_angga); ?></td>
                <td><?php echo e($n->uas_angga); ?></td>
                <td><?php echo e($n->grade_angga); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\laragon\www\proyeklaravelangga2\resources\views/nilai_angga.blade.php ENDPATH**/ ?>