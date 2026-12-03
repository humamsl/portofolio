{{-- Konfirmasi hapus --}}
<dialog class="modal modal-sm" data-confirm-modal aria-labelledby="confirm-title">
    <form method="POST" class="modal-body">
        @csrf
        @method('DELETE')
        <div class="modal-icon"><i class="ri-delete-bin-line"></i></div>
        <h2 id="confirm-title" class="text-lg font-semibold">Hapus data ini?</h2>
        <p class="text-sm text-slate-500"><strong data-confirm-name></strong> akan dihapus permanen dan tidak dapat dikembalikan.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
            <button type="submit" class="btn btn-danger">Ya, hapus</button>
        </div>
    </form>
</dialog>

{{-- Pemilih media --}}
<dialog class="modal modal-lg" data-media-modal aria-labelledby="media-title" data-index="{{ route('admin.media.index') }}" data-store="{{ route('admin.media.store') }}">
    <div class="modal-header">
        <h2 id="media-title" class="text-lg font-semibold">Pilih media</h2>
        <button type="button" class="icon-btn" data-modal-close aria-label="Tutup"><i class="ri-close-line"></i></button>
    </div>
    <div class="modal-toolbar">
        <input type="search" class="input" placeholder="Cari nama berkas atau alt text…" data-media-search aria-label="Cari media">
        <label class="btn btn-primary shrink-0 cursor-pointer"><i class="ri-upload-2-line"></i>Unggah<input type="file" class="sr-only" multiple data-media-upload accept=".jpg,.jpeg,.png,.webp,.gif,.ico,.pdf"></label>
    </div>
    <div class="upload-preview" data-media-preview hidden></div>
    <p class="px-5 text-sm text-red-600" data-media-error role="alert" hidden></p>
    <div class="media-grid modal-scroll" data-media-grid></div>
    <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-media-more hidden>Muat lagi</button>
        <span class="flex-1"></span>
        <button type="button" class="btn btn-ghost" data-modal-close>Batal</button>
        <button type="button" class="btn btn-primary" data-media-apply hidden>Tambahkan terpilih</button>
    </div>
</dialog>
