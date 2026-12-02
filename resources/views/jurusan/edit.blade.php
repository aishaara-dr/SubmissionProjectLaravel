<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
    
    <style>
        body {
            margin: 30px;
        }
        h1 {
            margin-bottom: 25px;
        }
        .form-group {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        label {
            width: 130px;
            padding-top: 7px;
        }
        input, select, textarea {
            padding: 7px;
            width: 250px;
            box-sizing: border-box;
        }
        textarea {
            height: 80px;
            resize: vertical;
        }
        .tombol {
            margin-left: 130px;
        }
        button {
            padding: 7px 15px;
            cursor: pointer;
        }
        a {
            margin-left: 10px;
        }
        .error {
            color: red;
            margin-left: 130px;
        }
    </style>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>
    <form action="{{ route('jurusan.update',
        $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Kode Jurusan</label>
            <input type="text" name="kode"
                value="{{ old('kode',
                $jurusan->kode) }}">
        </div>
        @error('kode')
            <p class="error">{{ $message }}</p>
        @enderror
        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama"
                value="{{ old('nama',
                $jurusan->nama) }}">
        </div>
        @error('nama')
            <p class="error">{{ $message }}</p>
        @enderror
        <div class="form-group">
            <label>Jenjang</label>
            <select name="jenjang">
                <option value="">Pilih Jenjang</option>
                <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
            </select>
        </div>
        @error('jenjang')
            <p class="error">{{ $message }}</p>
        @enderror
        <div class="form-group">
            <label>Akreditasi</label>
            <select name="akreditasi">
                <option value="">Pilih Akreditasi</option>
                <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
            </select>
        </div>
        @error('akreditasi')
            <p class="error">{{ $message }}</p>
        @enderror
        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
        </div>
        @error('keterangan')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="tombol">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('jurusan.index') }}">Batal</a>
        </div>
    </form>
</body>
</html>
