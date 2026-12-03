@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4" aria-label="Navigasi halaman">
        <span class="small text-muted-pk">Halaman {{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</span>
        <ul class="pagination mb-0">
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}">Sebelumnya</a>
            </li>
            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $halaman => $url)
                <li class="page-item {{ $halaman == $paginator->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $halaman }}</a>
                </li>
            @endforeach
            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}">Lanjut</a>
            </li>
        </ul>
    </nav>
@endif
