<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="editTitle" name="title" class="form-control mb-2">
                    <input type="text" id="editAuthor" name="author" class="form-control mb-2">
                    <input type="number" id="editYear" name="year" class="form-control mb-2">
                    <input type="text" id="editPublisher" name="publisher" class="form-control mb-2">
                    <textarea id="editDescription" name="description" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>