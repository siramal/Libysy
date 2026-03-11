<div class="modal fade" id="createModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="title" class="form-control mb-2" placeholder="Judul Buku">
                    <input type="text" name="author" class="form-control mb-2" placeholder="Penulis">
                    <input type="number" name="year" class="form-control mb-2" placeholder="Tahun">
                    <input type="text" name="publisher" class="form-control mb-2" placeholder="Publisher">
                    <textarea name="description" class="form-control" placeholder="Deskripsi"></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>