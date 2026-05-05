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
            @foreach($kelas as $key => $kls)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $kls->nama_kelas_angga }}</td>
                <td>{{ $kls->wali_kelas_angga }}</td>
                <td>{{ $kls->ruangan_angga }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>