@if ($paginator->hasPages())
  <nav class="pagination" aria-label="Halaman hasil">
    <ul class="pagination__list" role="list">
      {{-- Tombol Sebelumnya --}}
      <li>
        @if ($paginator->onFirstPage())
          <span class="pagination__link pagination__link--step" aria-disabled="true">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            <span class="pagination__label">Sebelumnya</span>
          </span>
        @else
          <a class="pagination__link pagination__link--step" href="{{ $paginator->previousPageUrl() }}" rel="prev">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            <span class="pagination__label">Sebelumnya</span>
          </a>
        @endif
      </li>

      {{-- Nomor Halaman --}}
      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="pagination__gap" aria-hidden="true">{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            <li>
              @if ($page == $paginator->currentPage())
                <span class="pagination__link num" aria-current="page">
                  <span class="visually-hidden">Halaman </span>{{ $page }}
                </span>
              @else
                <a class="pagination__link num" href="{{ $url }}">
                  <span class="visually-hidden">Halaman </span>{{ $page }}
                </a>
              @endif
            </li>
          @endforeach
        @endif
      @endforeach

      {{-- Tombol Berikutnya --}}
      <li>
        @if ($paginator->hasMorePages())
          <a class="pagination__link pagination__link--step" href="{{ $paginator->nextPageUrl() }}" rel="next">
            <span class="pagination__label">Berikutnya</span>
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        @else
          <span class="pagination__link pagination__link--step" aria-disabled="true">
            <span class="pagination__label">Berikutnya</span>
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        @endif
      </li>
    </ul>
  </nav>
@endif