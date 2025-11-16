<h2>Tambah Data Mahasiswa</h2>

<form action="/mahasiswa/store" method="POST" enctype="multipart/form-data">
    @csrf

    Nama :
    <input type="text" name="nama"><br><br>

    NIM :
    <input type="text" name="nim"><br><br>

    Semester :
    <input type="number" name="semester"><br><br>

    Foto :
    <input type="file" name="foto"><br><br>

    <button type="submit">Simpan</button>
</form>
