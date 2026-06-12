@if ($errors->any())
    <div class="alert alert-danger">
        Periksa kembali input Anda. Ada beberapa field yang belum sesuai.
    </div>
@endif

<div class="panel form-panel">
    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
        @csrf
        @isset($method)
            @method($method)
        @endisset

        <div class="form-grid">
            <div>
                <div class="field-group">
                    <span class="section-label">Galeri Gambar Berita</span>
                    <label class="upload-card">
                        @php
                            $existingImages = isset($berita) ? $berita->semua_gambar : [];
                            $previewImage = count($existingImages) ? asset('storage/' . $existingImages[0]) : null;
                        @endphp
                        @if ($previewImage)
                            <img src="{{ $previewImage }}" alt="Preview gambar" class="upload-preview" id="image-preview">
                        @else
                            <img src="" alt="" class="upload-preview" id="image-preview" hidden>
                        @endif
                        <div class="upload-card__content" id="upload-placeholder">
                            <div>
                                <svg width="52" height="52" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 16V5M12 5l-4 4M12 5l4 4" stroke="#1737A3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5 16.5v1A1.5 1.5 0 0 0 6.5 19h11a1.5 1.5 0 0 0 1.5-1.5v-1" stroke="#1737A3" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                                <div style="font-size:16px;font-weight:800;margin-top:10px;">Unggah Satu atau Beberapa Gambar</div>
                                <div class="muted-note" style="margin-top:8px;">Gambar pertama akan menjadi gambar utama. Ukuran yang disarankan: 1200 x 675 piksel.</div>
                            </div>
                        </div>
                        <input type="file" name="gambar[]" accept=".jpg,.jpeg,.png" multiple data-image-input data-preview-target="#image-preview" data-gallery-target="#image-gallery" data-append-gallery="true">
                    </label>
                    @error('gambar')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                    @error('gambar.*')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                    <div class="muted-note" style="margin-top:10px;">Anda dapat memilih lebih dari satu gambar sekaligus.</div>
                    <div class="image-gallery" id="image-gallery">
                        @foreach ($existingImages as $image)
                            <img src="{{ asset('storage/' . $image) }}" alt="Gambar berita" class="gallery-thumb">
                        @endforeach
                    </div>
                </div>

                <div class="field-group">
                    <label for="tanggal_terbit">Tanggal Publikasi</label>
                    <div class="field-box">
                        <input id="tanggal_terbit" class="field-date" type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', isset($berita) ? $berita->tanggal_terbit : '') }}" required>
                    </div>
                    @error('tanggal_terbit')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="author">Penulis</label>
                    <div class="field-box">
                        <input id="author" class="field-input" type="text" name="author" value="{{ old('author', isset($berita) ? $berita->author : '') }}" placeholder="Nama penulis" required>
                    </div>
                    @error('author')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <div class="field-group">
                    <label for="judul">Judul Berita</label>
                    <div class="field-box">
                        <input id="judul" class="field-input" type="text" name="judul" value="{{ old('judul', isset($berita) ? $berita->judul : '') }}" placeholder="Masukkan judul berita yang menarik..." required>
                    </div>
                    @error('judul')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="kategori">Kategori Berita</label>
                    <div class="field-box">
                        <select id="kategori" name="kategori" class="field-input" required>
                            @php
                                $selectedKategori = old('kategori', isset($berita) ? $berita->kategori : '');
                            @endphp
                            <option value="" disabled {{ $selectedKategori === '' ? 'selected' : '' }}>Pilih kategori berita</option>
                            <option value="prestasi" {{ $selectedKategori === 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                            <option value="kegiatan" {{ $selectedKategori === 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="pengumuman" {{ $selectedKategori === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        </select>
                    </div>
                    @error('kategori')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label for="informasi">Konten Berita</label>
                    <div class="field-box is-textarea">
                        <div class="textarea-toolbar">
                            <span>Konten Berita</span>
                            <div class="toolbar-icons">
                                <button type="button" class="toolbar-button" data-format="bold" data-target="#informasi-editor" title="Tebalkan teks">B</button>
                                <button type="button" class="toolbar-button" data-format="italic" data-target="#informasi-editor" title="Miringkan teks"><i>I</i></button>
                                <button type="button" class="toolbar-button" data-format="bullet" data-target="#informasi-editor" title="Buat daftar poin">&#8226;</button>
                                <button type="button" class="toolbar-button" data-format="link" data-target="#informasi-editor" title="Sisipkan tautan">&#128279;</button>
                            </div>
                        </div>
                        <div
                            id="informasi-editor"
                            class="field-editor"
                            contenteditable="true"
                            data-placeholder="Tuliskan isi berita secara lengkap di sini..."
                        >{!! old('informasi', isset($berita) ? $berita->informasi : '') !!}</div>
                        <textarea id="informasi" class="field-textarea" name="informasi" hidden required>{{ old('informasi', isset($berita) ? $berita->informasi : '') }}</textarea>
                    </div>
                    @error('informasi')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('berita.index') }}" class="button-secondary">Kembali</a>
            <button type="submit" class="button-primary">{{ $submitLabel }}</button>
        </div>
    </form>
</div>

<div class="panel editor-note">
    <strong>Catatan Editor</strong>
    Setiap perubahan yang disimpan akan langsung memengaruhi tampilan berita di website. Pastikan judul, isi, tanggal, dan gambar sudah sesuai sebelum dipublikasikan.
</div>
