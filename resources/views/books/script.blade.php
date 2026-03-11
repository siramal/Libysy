<script>
    function showBook(id) {
        fetch('/books/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('detailTitle').innerText = data.title
                document.getElementById('detailAuthor').innerText = data.author
                document.getElementById('detailYear').innerText = data.year
                document.getElementById('detailPublisher').innerText = data.publisher
                document.getElementById('detailDescription').innerText = data.description
            })
    }

    function editBook(book) {
        document.getElementById('editTitle').value = book.title
        document.getElementById('editAuthor').value = book.author
        document.getElementById('editYear').value = book.year
        document.getElementById('editPublisher').value = book.publisher
        document.getElementById('editDescription').value = book.description
        document.getElementById('editForm').action = '/books/' + book.id
    }

    function deleteBook(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data buku tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit()
            }
        })
    }
</script>
