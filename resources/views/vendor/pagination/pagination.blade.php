{{-- PARTIAL: partials/pagination.html --}}
{{-- Laravel: resources/views/partials/pagination.blade.php --}}
{{-- Pakai: {{ $vehicles->withQueryString()->links('partials.pagination') }} --}}
{{-- Tombol nonaktif = <span aria-disabled="true">, bukan <a> tanpa href --}}
<nav class="pagination" aria-label="Halaman hasil">
  <ul class="pagination__list" role="list">
    <li>
      {{-- @if ($paginator->onFirstPage()) span, @else a href="{{ $paginator->previousPageUrl() }}" rel="prev" --}}
      <span class="pagination__link pagination__link--step" aria-disabled="true">
        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        <span class="pagination__label">Sebelumnya</span>
      </span>
    </li>
    {{-- LOOP: $elements as $element --}}
    {{-- Halaman aktif: aria-current="page" --}}
    <li><a class="pagination__link num" href="katalog.html?page=1" aria-current="page"><span class="visually-hidden">Halaman </span>1</a></li>
    <li><a class="pagination__link num" href="katalog.html?page=2"><span class="visually-hidden">Halaman </span>2</a></li>
    {{-- Pemisah "..." dari Laravel ($element berupa string) --}}
    <li><span class="pagination__gap" aria-hidden="true">…</span></li>
    <li><a class="pagination__link num" href="katalog.html?page=8"><span class="visually-hidden">Halaman </span>8</a></li>
    {{-- /LOOP --}}
    <li>
      {{-- @if ($paginator->hasMorePages()) a href="{{ $paginator->nextPageUrl() }}", @else span aria-disabled --}}
      <a class="pagination__link pagination__link--step" href="katalog.html?page=2" rel="next">
        <span class="pagination__label">Berikutnya</span>
        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </li>
  </ul>
</nav>
{{-- /PARTIAL --}}
