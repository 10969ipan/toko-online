@extends('backend.v_layouts.app')
@section('content')
<!-- contentAwal -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $judul }}</h4>
                    <div class="row">
                        <!-- Kolom Kiri: Form Detail -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori_id" class="form-control" disabled>
                                    <option value="" selected> - Pilih Kategori - </option>
                                    @foreach ($kategori as $row)
                                    <option value="{{ $row->id }}" {{ old('kategori_id', $show->kategori_id) == $row->id ? 'selected' : '' }}>
                                        {{ $row->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Nama Produk</label>
                                <input type="text" name="nama_produk" value="{{ old('nama_produk', $show->nama_produk) }}" class="form-control" placeholder="Masukkan Nama Produk" disabled>
                            </div>
                            
                            <div class="form-group">
                                <label>Detail</label>
                                <textarea name="detail" class="form-control" id="ckeditor" disabled>{{ old('detail', $show->detail) }}</textarea>
                            </div>
                        </div>
                        
                        <!-- Kolom Kanan: Foto Utama dan Foto Tambahan -->
                        <div class="col-md-6">
                            <!-- Foto Utama -->
                            <div class="form-group">
                                <label>Foto Utama</label>
                                <img src="{{ asset('storage/img-produk/' . $show->foto) }}" class="foto-preview" width="100%">
                            </div>
                            
                            <!-- Foto Tambahan -->
                            <div class="form-group">
                                <label>Foto Tambahan</label>
                                <div id="foto-container">
                                    @foreach($show->fotoProduk as $gambar)
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-8">
                                            <img src="{{ asset('storage/img-produk/' . $gambar->foto) }}" class="img-fluid" width="100%">
                                        </div>
                                        <div class="col-md-4">
                                            <form action="{{ route('backend.foto_produk.destroy', $gambar->id) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-danger btn-sm btn-block">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- Tombol Tambah Foto -->
                                <button type="button" class="btn btn-primary add-foto">Tambah Foto</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer dengan Tombol Kembali -->
                <div class="border-top">
                    <div class="card-body">
                        <a href="{{ route('backend.produk.index') }}">
                            <button type="button" class="btn btn-secondary">Kembali</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contentAkhir -->
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fotoContainer = document.getElementById('foto-container');
        const addFotoButton = document.querySelector('.add-foto');
        
        addFotoButton.addEventListener('click', function() {
            const fotoRow = document.createElement('div');
            fotoRow.classList.add('mb-3');
            fotoRow.id = 'form-upload-foto';
            fotoRow.innerHTML = `
                <form action="{{ route('backend.foto_produk.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $show->id }}">
                    
                    <!-- Preview Image Container -->
                    <div id="preview-container" style="display: none;" class="row mb-2 align-items-center">
                        <div class="col-md-8">
                            <img id="preview-image" src="" class="img-fluid" width="100%" style="max-height: 250px; object-fit: cover;">
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-danger btn-sm btn-block hapus-preview">Hapus</button>
                        </div>
                    </div>
                    
                    <!-- File Input Container -->
                    <div id="file-input-container" class="mb-2">
                        <input type="file" name="foto_produk[]" class="form-control" id="foto-input" accept="image/*" required>
                    </div>
                    
                    <!-- Tombol Simpan -->
                    <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                </form>
            `;
            fotoContainer.appendChild(fotoRow);
            
            // Event untuk preview foto
            const fotoInput = fotoRow.querySelector('#foto-input');
            const previewContainer = fotoRow.querySelector('#preview-container');
            const previewImage = fotoRow.querySelector('#preview-image');
            const fileInputContainer = fotoRow.querySelector('#file-input-container');
            
            fotoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.style.display = 'flex';
                        fileInputContainer.style.display = 'none';
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            // Event untuk tombol Hapus (hapus preview dan reset form)
            fotoRow.querySelector('.hapus-preview').addEventListener('click', function() {
                previewImage.src = '';
                previewContainer.style.display = 'none';
                fileInputContainer.style.display = 'block';
                fotoInput.value = '';
            });
        });
    });
</script>