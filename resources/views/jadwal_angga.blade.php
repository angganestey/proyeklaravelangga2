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
            @foreach($jadwal as $key => $j)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $j->hari_angga }}</td>
                <td>{{ $j->mata_pelajaran_angga }}</td>
                <td>{{ $j->jam_mulai_angga }}</td>
                <td>{{ $j->jam_selesai_angga }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>