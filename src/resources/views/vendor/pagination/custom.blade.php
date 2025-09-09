<ul class="custom-pagination">
    <li class="{{ $paginator->onFirstPage() ? 'disabled' : '' }}">
        <a href="{{ $paginator->previousPageUrl() ?? '#' }}">&lt;</a>
    </li>

    @php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();

    $start = max(1, $current - 2);
    $end = min($last, $current + 2);

    if ($end - $start < 4) {
        if ($start===1) {
        $end=min($last, $start + 4);
        } else {
        $start=max(1, $end - 4);
        }
        }
        @endphp

        @for ($i=$start; $i <=$end; $i++)
        @if ($i==$current)
        <li class="active"><a href="#">{{ $i }}</a></li>
        @else
        <li><a href="{{ $paginator->url($i) }}">{{ $i }}</a></li>
        @endif
        @endfor

        <li class="{{ $paginator->hasMorePages() ? '' : 'disabled' }}">
            <a href="{{ $paginator->nextPageUrl() ?? '#' }}">&gt;</a>
        </li>
</ul>