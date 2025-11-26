<table border="1" cellpadding="8">
    <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>NISN</th>
        <th>Waktu</th>
    </tr>

    @foreach ($history as $h)
        <tr>
            <td>{{ $h->siswa->nama_siswa }}</td>
            <td>{{ $h->siswa->kelas }}</td>
            <td>{{ $h->nisn }}</td>
            <td>{{ $h->created_at }}</td>
        </tr>
    @endforeach
</table>
