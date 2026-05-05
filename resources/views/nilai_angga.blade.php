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
            @foreach($nilai as $key => $n)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $n->nama_siswa_angga }}</td>
                <td>{{ $n->uts_angga }}</td>
                <td>{{ $n->uas_angga }}</td>
                <td>{{ $n->grade_angga }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>