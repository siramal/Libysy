<form method="GET" action="{{ route('books.index') }}" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Cari buku..."
                value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="year" class="form-control">
                <option value="">Semua Tahun</option>
                @foreach ($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-control">
                <option value="">Urutkan</option>
                <option value="title_asc">Judul A-Z</option>
                <option value="title_desc">Judul Z-A</option>
                <option value="year_desc">Tahun Terbaru</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary">
                Filter
            </button>
            <a href="/books" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </div>
</form>
