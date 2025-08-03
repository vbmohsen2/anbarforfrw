@if ($paginator->hasPages())
    <nav>
        <div class="pagination" style="display: flex; justify-content: center">
            @if ($paginator->onFirstPage())
                <div class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1"></a>
                </div>
            @else
                <div class="page-item" style="">
                    <a class="page-link" style="color: black; cursor: pointer;"
                       href="{{ $paginator->previousPageUrl() }}">صفحه قبل</a>
                </div>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <div class="page-item disabled" style="">{{ $element }}</div>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <div class="page-item" style="display: inline-block; margin: 5px;">
                            @if ($page == $paginator->currentPage())
                                <a class="page-link current-page" style="background: #1C6EA4; color: black; cursor: pointer; padding: 5px 12px; border-radius: 5px;"
                                   href="{{ $url }}">
                                    {{ $page }}
                                </a>
                            @else
                                <a class="page-link" style="background: #1C6EA4; color: white; cursor: pointer; padding: 5px 12px; border-radius: 5px;"
                                   href="{{ $url }}">
                                    {{ $page }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <div class="page-item">
                    <a class="page-link" style="color: black; cursor: pointer;"
                       href="{{ $paginator->nextPageUrl() }}" rel="next">صفحه بعد</a>
                </div>
            @else
                <div class="page-item disabled">
                    <a class="page-link" href="#"></a>
                </div>
            @endif
        </div>
    </nav>
@endif
