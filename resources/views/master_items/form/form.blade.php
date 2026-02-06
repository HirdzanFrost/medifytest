<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama ?? ''}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="{{$item->laba ?? ''}}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <optio @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <optio @if($selected == 'Umum') selected @endif>Umum</option>
            <optio @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group mt-3">
    <label><strong>Pilih Kategori:</strong></label>
    <div class="row">
        @foreach($all_kategoris as $kat)
        <div class="col-md-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="kategori_ids[]" 
                       value="{{ $kat->id }}" id="kat_{{ $kat->id }}"
                       @if($method == 'edit' && $item->kategoris->contains($kat->id)) checked @endif>
                <label class="form-check-label" for="kat_{{ $kat->id }}">
                    {{ $kat->nama }}
                </label>
            </div>
        </div>
        @endforeach
    </div>
</div>
    <div class="form-group mt-2">
        <label>Foto Barang</label>
        <input type="file" class="form-control" name="foto" accept="image/*">
        
        {{-- Show preview if in edit mode and image exists --}}
        @if($method == 'edit' && !empty($item->foto))
            <div class="mt-2">
                <small class="text-muted">Preview Saat Ini:</small><br>
                <img src="{{ asset('storage/' . $item->foto) }}" width="100" class="img-thumbnail">
            </div>
        @endif
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>