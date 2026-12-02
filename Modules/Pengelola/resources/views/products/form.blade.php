@extends('layouts.pengelola')
@section('page-title',($product->exists ? 'Edit ' : 'Tambah ').($kind==='destinations' ? 'destinasi' : 'paket wisata'))
@section('manager-content')
<div class="card p-4 p-lg-5">
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('pengelola.'.$kind.'.update',$product) : route('pengelola.'.$kind.'.store') }}">
        @csrf @if($product->exists) @method('PUT') @endif
        <div class="row g-4">
            @foreach(['name'=>'Nama produk','price'=>'Harga per orang (Rp)']+($kind==='destinations' ? ['location'=>'Lokasi'] : ['duration'=>'Durasi','guide_name'=>'Nama pemandu']) as $field=>$label)
                <div class="col-md-6"><label for="{{ $field }}" class="form-label">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" type="{{ $field==='price' ? 'number' : 'text' }}" @if($field==='price') min="0.01" max="10000000" step="0.01" @else maxlength="255" @endif class="form-control" value="{{ old($field,$product->$field) }}" required></div>
            @endforeach
            @if($kind==='destinations')
                <div class="col-md-6"><label for="category" class="form-label">Kategori destinasi</label><select class="form-select" id="category" name="category" required><option value="">Pilih kategori</option>@foreach(['Pantai','Alam','Petualangan','Budaya','Sejarah'] as $category)<option value="{{ $category }}" @selected(old('category',$product->category)===$category)>{{ $category }}</option>@endforeach</select><small class="text-secondary">Kategori digunakan sebagai salah satu ciri rekomendasi.</small></div>
                <div class="col-md-6"><label for="features" class="form-label">Aktivitas / fasilitas</label><input class="form-control" id="features" name="features" maxlength="2000" value="{{ old('features',$product->features) }}" placeholder="Contoh: snorkeling, keluarga, berenang"><small class="text-secondary">Pisahkan aktivitas atau fasilitas dengan koma.</small></div>
            @endif
            <div class="col-12"><label for="description" class="form-label">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="5" maxlength="10000" required>{{ old('description',$product->description) }}</textarea></div>
            @if($kind==='tours')<div class="col-12"><label for="itinerary" class="form-label">Rencana perjalanan</label><textarea class="form-control" id="itinerary" name="itinerary" rows="6" maxlength="20000" required>{{ old('itinerary',$product->itinerary) }}</textarea></div>@endif
            <div class="col-md-8"><label for="image" class="form-label">Foto produk (opsional)</label><input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><small class="text-secondary">JPG, PNG, atau WebP. Maksimum 4 MB. Foto lama tetap digunakan jika tidak diganti.</small>@if($product->exists)<img src="{{ $product->image_url }}" alt="Foto saat ini" class="d-block rounded mt-3" width="180">@endif</div>
            <div class="col-md-4"><label for="is_active" class="form-label">Status</label><select class="form-select" id="is_active" name="is_active"><option value="1" @selected(old('is_active',$product->is_active ?? true)==1)>Aktif</option><option value="0" @selected(old('is_active',$product->is_active ?? true)==0)>Nonaktif</option></select></div>
        </div>
        <div class="mt-4 d-flex gap-3"><button class="btn btn-primary px-4">Simpan produk</button><a class="btn btn-light" href="{{ route('pengelola.'.$kind.'.index') }}">Batal</a></div>
    </form>
</div>
@endsection
