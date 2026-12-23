@if ($data->hasPages())
    <div class="pager">
        @if ($data->onFirstPage()) <span></span> @else <a class="tombol garis" href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
        <span class="redup">Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</span>
        @if ($data->hasMorePages()) <a class="tombol garis" href="{{ $data->nextPageUrl() }}">Berikutnya</a> @else <span></span> @endif
    </div>
@endif
