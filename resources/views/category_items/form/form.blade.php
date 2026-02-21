<form method="POST">
    @csrf
    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required value="{{$category->kode ?? ''}}">
    </div>

    <div class="form-group mt-2">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required value="{{$category->nama ?? ''}}">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
