<form method="POST" action="{{ route('petugas.buku.update', $buku->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="judul" value="{{ $buku->judul }}">
    <input type="text" name="kode_buku" value="{{ $buku->kode_buku }}">
    <input type="text" name="penulis" value="{{ $buku->penulis }}">
    <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}">
    <input type="number" name="stok" value="{{ $buku->stok }}">

    <button type="submit">Update</button>
</form>