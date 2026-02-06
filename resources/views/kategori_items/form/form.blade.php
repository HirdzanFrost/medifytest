<form method="POST">
    @csrf
    
    <div class="form-group mb-3">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required 
               value="{{ $item->kode ?? '' }}" 
               {{ $method == 'edit' ? 'readonly' : '' }}>
    </div>

    <div class="form-group mb-3">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required 
               value="{{ $item->nama ?? '' }}">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('kategori-items') }}" class="btn btn-secondary">Batal</a>
</form>