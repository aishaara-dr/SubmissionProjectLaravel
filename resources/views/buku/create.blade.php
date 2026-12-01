<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>

    <style>
        input, select {
            width: 250px;
            height: 30px;
            box-sizing: border-box;
        }
        
        button, a {
            display: inline-block;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h1>Tambah Data Buku</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/buku" method="POST">
        @csrf

        <label>Kode Buku</label><br>
        <input type="text" name="kode_buku"
               value="{{ old('kode_buku') }}">
        <br><br>

        <label>Judul Buku</label><br>
        <input type="text" name="judul_buku"
               value="{{ old('judul_buku') }}">
        <br><br>

        <label>Kategori</label><br>
        <select name="kategori">
            <option value=""> Pilih Kategori </option>
            <option value="Fiksi">Fiksi</option>
            <option value="Non Fiksi">Non Fiksi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Sejarah">Sejarah</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="/buku">Kembali</a>
    </form>
</body>
</html>
