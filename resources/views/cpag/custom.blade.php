@if ($paginator->hasPages())
    <nav>
        <div class="pagination" style="display: flex;justify-content: center">
            @if ($paginator->onFirstPage())
                <div class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1"></a>
                </div>
            @else
                <div class="page-item" style=""><a class="page-link" style="color: black ; cursor: pointer;"
 {{--                                          href="{{ $paginator->previousPageUrl() }}"--}}

                                          wire:click="previousPage"
                    >صفحه قبل</a></div>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <div class="page-item disabled" style="">{{ $element }}</div>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <div class="page-item active"
                                 style="display: inline-block;background: #1C6EA4;cursor: pointer; color: black;;margin:5px ;padding: 5px 12px;border-radius: 5px;">
                                <a class="page-link">{{ $page }}</a>
                            </div>
                        @else
                            <div class="page-item"
                                 style="background: #1C6EA4;color: #FFFFFF; cursor: pointer;margin:5px;padding: 2px 8px;border-radius: 5px;">
                                <a class="page-link" style="color: white;"
                                   wire:click="gotoPage({{$page}})"
{{--                                   href="{{ $url }}"--}}
                                >
                                    {{ $page }}</a>
                            </div>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <div class="page-item">
                    <a class="page-link" style="color: black ;cursor: pointer;"
                       wire:click="nextPage"

{{--                       href="{{ $paginator->nextPageUrl() }}"--}}
                       rel="next">صفحه بعد</a>
                </div>
            @else
                <div class="page-item disabled">
                    <a class="page-link" href="#"></a>
                </div>
            @endif
        </div>
@endif
