<!DOCTYPE html>
<html>
<head>
    <title>Data Rekam Medis</title>
</head>
<body>
    <h1>Data Rekam Medis</h1>

    @if(count($rekamMedis) > 0)
        <table border="1" cellpadding="6">
            <tr>
                <th>ID</th>
                <th>Nama Hewan</th>
                <th>Pemilik</th>
                <th>Dokter</th>
                <th>Diagnosa</th>
                <th>Tanggal</th>
            </tr>
            @foreach ($rekamMedis as $r)
                <tr>
                    <td>{{ $r->idrekam_medis }}</td>
                    <td>{{ $r->nama_hewan }}</td>
                    <td>{{ $r->nama_pemilik }}</td>
                    <td>{{ $r->dokter_pemeriksa }}</td>
                    <td>{{ $r->diagnosa }}</td>
                    <td>{{ $r->created_at }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>Tidak ada data rekam medis.</p>
    @endif

</body>
</html>
