<h1>Detail Jurusan</h1>

<p>ID: {{ $jurusan->id }}</p>
<p>Kode: {{ $jurusan->kode }}</p>
<p>Nama Jurusan: {{ $jurusan->nama }}</p>
<p>Jenjang: {{ $jurusan->jenjang }}</p>
<p>Akreditasi: {{ $jurusan->akreditasi ?? '_' }}</p>
<p>Keterangan: {{ $jurusan->keterangan ?? '_' }}</p>
<p>Dibuat: {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>