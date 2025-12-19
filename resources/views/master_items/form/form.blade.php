<form method="POST"
      action="{{ url('master-items/form/'.$method.($method=='edit' ? '/'.$item->id : '')) }}"
      enctype="multipart/form-data">
    @csrf

    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{ $item->kode ?? '' }}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{ $item->nama ?? '' }}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required value="{{ $item->harga_beli ?? '' }}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required value="{{ $item->laba ?? '' }}">
    </div>

    <div class="form-group">
        <label>Gambar Barang</label>
        <input type="file" name="image" class="form-control">
    </div>

    {{-- SUPPLIER --}}
    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="">--Pilih--</option>
            <option {{ $selected=='Tokopaedi' ? 'selected' : '' }}>Tokopaedi</option>
            <option {{ $selected=='Bukulapuk' ? 'selected' : '' }}>Bukulapuk</option>
            <option {{ $selected=='TokoBagas' ? 'selected' : '' }}>TokoBagas</option>
            <option {{ $selected=='E Commurz' ? 'selected' : '' }}>E Commurz</option>
            <option {{ $selected=='Blublu' ? 'selected' : '' }}>Blublu</option>
        </select>
    </div>

    {{-- JENIS --}}
    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="">--Pilih--</option>
            <option {{ $selected=='Obat' ? 'selected' : '' }}>Obat</option>
            <option {{ $selected=='Alkes' ? 'selected' : '' }}>Alkes</option>
            <option {{ $selected=='Matkes' ? 'selected' : '' }}>Matkes</option>
            <option {{ $selected=='Umum' ? 'selected' : '' }}>Umum</option>
            <option {{ $selected=='ATK' ? 'selected' : '' }}>ATK</option>
        </select>
    </div>

    {{-- 🔗 KATEGORI (INTEGRASI MANY TO MANY) --}}
    <div class="form-group">
        <label>Kategori</label>
        <div>
            @foreach($categories as $cat)
                <label class="me-3">
                    <input type="checkbox"
                           name="categories[]"
                           value="{{ $cat->id }}"
                           {{ $method == 'edit' && $item->categories->contains($cat->id) ? 'checked' : '' }}>
                    {{ $cat->nama }}
                </label>
            @endforeach
        </div>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
