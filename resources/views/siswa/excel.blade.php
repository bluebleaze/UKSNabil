<table>
	<thead>
		<tr>
			<td>Nama</td>
            <td>Kelas</td>
            <td>Jurusan</td>
            <td>Jenis Kelamin</td>
            <td>Nomor HP</td>
		</tr>
	</thead>
	<tbody>
		@foreach ($siswa as $s)
			<tr>
				<td>{{ $loop->iteration }}</td>
				<td>{{ $s->nama }}</td>
				<td>{{ $s->kelas }}</td>
				<td>{{ $s->jurusan }}</td>
				<td>{{ $s->jenis_kelamin }}</td>
				<td>{{ $s->no_hp }}</td>
			</tr>
		@endforeach
	</tbody>
</table>
