@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('backend.produk.update', $edit->id) }}" enctype="multipart/form-data" method="post">
                    @method('put')
                    @csrf
                    <div class="card-body">
                        <h4 class="card-title">{{ $judul }}</h4>
                        <div class="row">

                            {{-- Kolom Kiri: Foto --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto</label>
                                    {{-- view image --}}
                                    @if ($edit->foto)
                                        <p>
                                            <img src="{{ asset('storage/img-produk/' . $edit->foto) }}" class="foto-preview" width="100%">
                                        </p>
                                    @else
                                        <p>
                                            <img src="{{ asset('storage/img-produk/img-default.jpg') }}" class="foto-preview" width="100%">
                                        </p>
                                    @endif
                                    {{-- file foto --}}
                                    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()">
                                    @error('foto')
                                        <div class="invalid-feedback alert-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom Kanan: Status, Kategori, Nama Produk, Detail --}}
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                        {{-- Pilihan Status --}}
                                        <option value="" @if (old('status', $edit->status) == '') selected @endif>Pilih Status</option>
                                        <option value="1" @if (old('status', $edit->status) == '1') selected @endif>Publik</option>
                                        <option value="0" @if (old('status', $edit->status) == '0') selected @endif>Blok</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                        {{-- Pilihan Kategori --}}
                                        <option value="" @if (old('kategori_id', $edit->kategori_id) == '') selected @endif> - Pilih Kategori - </option>
                                        @foreach ($kategori as $row)
                                            <option value="{{ $row->id }}"
                                                @if (old('kategori_id', $edit->kategori_id) == $row->id) selected @endif>
                                                {{ $row->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Nama Produk</label>
                                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $edit->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" placeholder="Masukkan Nama Produk">
                                    @error('nama_produk')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Detail</label><br>
                                    <textarea name="detail" class="form-control @error('detail') is-invalid @enderror" id="ckeditor">{{ old('detail', $edit->detail) }}</textarea>
                                    @error('detail')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Harga, Berat, Stok --}}
                                <div class="form-group">
                                    <label>Harga</label>
                                    <input type="text" name="harga" value="{{ old('harga', $edit->harga) }}" onkeypress="return hanyaAngka(event)" class="form-control @error('harga') is-invalid @enderror" placeholder="Masukkan Harga Produk">
                                    @error('harga')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Berat</label>
                                    <input type="text" name="berat" value="{{ old('berat', $edit->berat) }}" onkeypress="return hanyaAngka(event)" class="form-control @error('berat') is-invalid @enderror" placeholder="Masukkan Berat Produk">
                                    @error('berat')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Stok</label>
                                    <input type="text" name="stok" value="{{ old('stok', $edit->stok) }}" onkeypress="return hanyaAngka(event)" class="form-control @error('stok') is-invalid @enderror" placeholder="Masukkan Stok Produk">
                                    @error('stok')
                                        <span class="invalid-feedback alert-danger" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>
                            {{-- Akhir Kolom Kanan --}}

                        </div> {{-- row --}}
                    </div> {{-- card-body --}}

                    <div class="card-body border-top">
                        <button type="submit" class="btn btn-primary">Perbaharui</button>
                        <a href="{{ route('backend.produk.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div> {{-- card --}}
        </div> {{-- col-12 --}}
    </div> {{-- row --}}
</div> {{-- container-fluid --}}
@endsection