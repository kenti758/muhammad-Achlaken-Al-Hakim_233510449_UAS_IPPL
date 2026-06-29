<h1>Dashboard Admin KostHub</h1>

<a href="/kost/create">+ Tambah Kos</a>

<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

@foreach($kosts as $k)
<tr>
    <td>{{ $k->nama }}</td>
    <td>{{ $k->harga }}</td>
    <td>
        <a href="/kost/{{ $k->id }}/edit">Edit</a>
        <a href="/kost/{{ $k->id }}/delete">Delete</a>
    </td>
</tr>
@endforeach

</table>