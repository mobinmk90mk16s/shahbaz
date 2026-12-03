
@once

<style>
/* SHAHBAZ inline styles: shared result pagination. */
@layer components {
.pagination-wrap {
display:flex; justify-content:center; margin-top:34px;
}
.pagination-wrap nav {
display:flex; gap:6px; align-items:center;
}
.pagination-wrap a,
.pagination-wrap span {
display:grid; min-width:36px; height:36px; place-items:center; padding:0 10px; border:1px solid var(--line); color:var(--espresso); font-size:11px; text-decoration:none;
}
.pagination-wrap [aria-current="page"] span {
border-color:var(--espresso); background:var(--espresso); color:#fff;
}
.pagination-wrap [aria-disabled="true"] span {
opacity:.45;
}
.shahbaz-pagination {
display:flex; align-items:center; justify-content:center; gap:10px; margin:34px 0 8px; direction:rtl;
}
.pagination-pages {
display:flex; align-items:center; gap:7px;
}
.pagination-link {
display:inline-flex; align-items:center; justify-content:center; min-width:40px; min-height:40px; padding:0 12px; border:1px solid var(--line, #e8e8e2); border-radius:12px; background:var(--surface, #fff); color:var(--ink, #242820); text-decoration:none; font:inherit; font-size:13px; transition:background .2s ease, color .2s ease, border-color .2s ease;
}
.pagination-link:hover {
border-color:var(--ink, #242820);
}
.pagination-link.is-current {
background:var(--ink, #242820); border-color:var(--ink, #242820); color:#fff;
}
.pagination-link.is-disabled {
opacity:.42; cursor:not-allowed;
}
@media (max-width:480px) {
.shahbaz-pagination {
gap:6px;
}
.pagination-link {
min-width:34px; min-height:36px; padding:0 9px; font-size:12px;
}
.pagination-pages {
gap:4px;
}
}
}
</style>
@endonce
@if ($paginator->hasPages())
    @php
        $rangeStart = max($paginator->currentPage() - 2, 1);
        $rangeEnd = min($rangeStart + 4, $paginator->lastPage());
        $rangeStart = max($rangeEnd - 4, 1);
    @endphp
    <nav class="shahbaz-pagination" role="navigation" aria-label="صفحه‌بندی نتایج">
        @if ($paginator->onFirstPage())
            <span class="pagination-link is-disabled" aria-disabled="true">قبلی</span>
        @else
            <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">قبلی</a>
        @endif

        <div class="pagination-pages">
            @for ($page = $rangeStart; $page <= $rangeEnd; $page++)
                @if ($page === $paginator->currentPage())
                    <span class="pagination-link is-current" aria-current="page">{{ $page }}</span>
                @else
                    <a class="pagination-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor
        </div>

        @if ($paginator->hasMorePages())
            <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">بعدی</a>
        @else
            <span class="pagination-link is-disabled" aria-disabled="true">بعدی</span>
        @endif
    </nav>
@endif
