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
            @foreach($kurikulum as $key => $k)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $k->nama_kurikulum_angga }}</td>
                <td>{{ $k->tahun_angga }}</td>
                <td>{{ $k->status_angga }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>