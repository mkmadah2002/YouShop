<!-- ============ SHOP LAYOUT: SIDEBAR + PRODUCT GRID ============ -->
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

  <!-- Breadcrumb + heading -->
  <div class="mb-6 lg:mb-8">
    <p class="text-xs uppercase tracking-[0.15em] text-stone-400">Home / Women</p>
    <div class="mt-2 flex items-end justify-between gap-4">
      <h1 class="font-serif text-2xl font-medium text-stone-900 sm:text-3xl">New In — Women</h1>
      <p class="hidden text-sm text-stone-500 sm:block">128 items</p>
    </div>
  </div>

  <!-- Mobile/tablet controls: Filters + Sort (hidden at lg, sidebar takes over) -->
  <div class="mb-6 flex items-center justify-between gap-3 border-y border-stone-200 py-3 lg:hidden">
    <button type="button" id="filter-open-btn" class="inline-flex cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-[13px] font-medium uppercase tracking-[0.1em] text-stone-900 transition-colors duration-200 hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-900">
      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m9 12h3.75M9 18a1.5 1.5 0 10-3 0m3 0a1.5 1.5 0 11-3 0m-3.75 0H6M4.5 12h3.75M12 12a1.5 1.5 0 10-3 0m3 0a1.5 1.5 0 11-3 0m5.25 0H19.5" />
      </svg>
      Filters
    </button>
    <select class="rounded-md border border-stone-200 bg-white py-2 pl-3 pr-8 text-[13px] font-medium uppercase tracking-[0.08em] text-stone-700 focus:border-stone-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-900">
      <option>Sort: Featured</option>
      <option>Price: Low to High</option>
      <option>Price: High to Low</option>
      <option>Newest</option>
    </select>
  </div>

  <div class="flex flex-col gap-8 lg:flex-row lg:items-start">

    <!-- ===== Desktop static sidebar (lg+) ===== -->
    <aside class="hidden lg:block lg:w-64 lg:flex-shrink-0">
      <div class="flex items-center justify-between">
        <h2 class="font-serif text-lg font-medium text-stone-900">Refine</h2>
        <button type="button" class="text-xs font-medium uppercase tracking-[0.1em] text-stone-500 underline-offset-2 hover:text-stone-900 hover:underline">Clear all</button>
      </div>

      <div class="mt-4 divide-y divide-stone-200 border-y border-stone-200">
        <details open class="group py-4">
          <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
            Category
            <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </summary>
          <ul class="mt-3 space-y-2.5">
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="checkbox" class="h-3.5 w-3.5 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Dresses</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="checkbox" class="h-3.5 w-3.5 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Outerwear</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="checkbox" class="h-3.5 w-3.5 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Knitwear</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="checkbox" class="h-3.5 w-3.5 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Footwear</label></li>
          </ul>
        </details>

        <details class="group py-4">
          <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
            Size
            <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </summary>
          <div class="mt-3 grid grid-cols-4 gap-2">
            <button type="button" class="rounded-md border border-stone-200 py-1.5 text-xs font-medium text-stone-700 transition-colors duration-150 hover:border-stone-900 hover:text-stone-900">XS</button>
            <button type="button" class="rounded-md border border-stone-900 bg-stone-900 py-1.5 text-xs font-medium text-white">S</button>
            <button type="button" class="rounded-md border border-stone-200 py-1.5 text-xs font-medium text-stone-700 transition-colors duration-150 hover:border-stone-900 hover:text-stone-900">M</button>
            <button type="button" class="rounded-md border border-stone-200 py-1.5 text-xs font-medium text-stone-700 transition-colors duration-150 hover:border-stone-900 hover:text-stone-900">L</button>
          </div>
        </details>

        <details class="group py-4">
          <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
            Color
            <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </summary>
          <div class="mt-3 flex flex-wrap gap-2.5">
            <span class="h-6 w-6 cursor-pointer rounded-full border border-stone-200 bg-stone-900 ring-2 ring-offset-2 ring-stone-900" title="Black"></span>
            <span class="h-6 w-6 cursor-pointer rounded-full border border-stone-200 bg-stone-200" title="Stone"></span>
            <span class="h-6 w-6 cursor-pointer rounded-full border border-stone-200 bg-amber-800" title="Camel"></span>
            <span class="h-6 w-6 cursor-pointer rounded-full border border-stone-200 bg-rose-100" title="Blush"></span>
            <span class="h-6 w-6 cursor-pointer rounded-full border border-stone-200 bg-emerald-900" title="Forest"></span>
          </div>
        </details>

        <details class="group py-4">
          <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
            Price
            <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </summary>
          <ul class="mt-3 space-y-2.5">
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="radio" name="price-desktop" class="h-3.5 w-3.5 border-stone-300 text-stone-900 focus:ring-stone-900" /> Under $100</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="radio" name="price-desktop" class="h-3.5 w-3.5 border-stone-300 text-stone-900 focus:ring-stone-900" /> $100 – $250</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="radio" name="price-desktop" class="h-3.5 w-3.5 border-stone-300 text-stone-900 focus:ring-stone-900" /> $250 – $500</label></li>
            <li><label class="flex items-center gap-2.5 text-sm text-stone-600 hover:text-stone-900"><input type="radio" name="price-desktop" class="h-3.5 w-3.5 border-stone-300 text-stone-900 focus:ring-stone-900" /> $500+</label></li>
          </ul>
        </details>
      </div>
    </aside>

    <!-- ===== Mobile/tablet off-canvas filter drawer (JS-driven, no checkbox hack) ===== -->
    <div id="filter-overlay" class="fixed inset-0 z-30 hidden bg-stone-900/40 backdrop-blur-sm lg:hidden"></div>

    <div id="filter-drawer" class="pointer-events-none fixed inset-y-0 left-0 z-40 flex w-full max-w-xs -translate-x-full transform flex-col bg-white shadow-2xl transition-transform duration-300 ease-out lg:hidden">
      <div class="flex h-16 flex-shrink-0 items-center justify-between border-b border-stone-200 px-5">
        <span class="text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900">Filters</span>
        <button type="button" id="filter-close-btn" class="cursor-pointer rounded-md p-2 text-stone-600 transition-colors duration-200 hover:bg-stone-100" aria-label="Close filters">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div class="min-h-0 flex-1 overflow-y-auto px-5">
        <div class="divide-y divide-stone-200">
          <details open class="group py-4">
            <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
              Category
              <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <ul class="mt-3 space-y-3">
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="checkbox" class="h-4 w-4 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Dresses</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="checkbox" class="h-4 w-4 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Outerwear</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="checkbox" class="h-4 w-4 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Knitwear</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="checkbox" class="h-4 w-4 rounded-sm border-stone-300 text-stone-900 focus:ring-stone-900" /> Footwear</label></li>
            </ul>
          </details>

          <details class="group py-4">
            <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
              Size
              <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <div class="mt-3 grid grid-cols-4 gap-2">
              <button type="button" class="rounded-md border border-stone-200 py-2 text-xs font-medium text-stone-700">XS</button>
              <button type="button" class="rounded-md border border-stone-900 bg-stone-900 py-2 text-xs font-medium text-white">S</button>
              <button type="button" class="rounded-md border border-stone-200 py-2 text-xs font-medium text-stone-700">M</button>
              <button type="button" class="rounded-md border border-stone-200 py-2 text-xs font-medium text-stone-700">L</button>
            </div>
          </details>

          <details class="group py-4">
            <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
              Color
              <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <div class="mt-3 flex flex-wrap gap-3">
              <span class="h-7 w-7 rounded-full border border-stone-200 bg-stone-900 ring-2 ring-offset-2 ring-stone-900"></span>
              <span class="h-7 w-7 rounded-full border border-stone-200 bg-stone-200"></span>
              <span class="h-7 w-7 rounded-full border border-stone-200 bg-amber-800"></span>
              <span class="h-7 w-7 rounded-full border border-stone-200 bg-rose-100"></span>
              <span class="h-7 w-7 rounded-full border border-stone-200 bg-emerald-900"></span>
            </div>
          </details>

          <details class="group py-4">
            <summary class="flex cursor-pointer list-none items-center justify-between text-[13px] font-semibold uppercase tracking-[0.1em] text-stone-900 marker:content-none">
              Price
              <svg class="h-4 w-4 text-stone-400 transition-transform duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <ul class="mt-3 space-y-3">
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="radio" name="price-mobile" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900" /> Under $100</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="radio" name="price-mobile" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900" /> $100 – $250</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="radio" name="price-mobile" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900" /> $250 – $500</label></li>
              <li><label class="flex items-center gap-2.5 text-sm text-stone-600"><input type="radio" name="price-mobile" class="h-4 w-4 border-stone-300 text-stone-900 focus:ring-stone-900" /> $500+</label></li>
            </ul>
          </details>
        </div>
      </div>

      <div class="flex flex-shrink-0 items-center gap-3 border-t border-stone-200 p-4">
        <button type="button" class="flex-1 rounded-md border border-stone-300 py-3 text-[13px] font-medium uppercase tracking-[0.1em] text-stone-700 transition-colors duration-200 hover:bg-stone-100">Clear all</button>
        <button type="button" id="filter-apply-btn" class="flex-1 cursor-pointer rounded-md bg-stone-900 py-3 text-center text-[13px] font-medium uppercase tracking-[0.1em] text-white transition-colors duration-200 hover:bg-stone-800">Apply</button>
      </div>
    </div>

    <!-- ===== Product grid ===== -->
    <div class="min-w-0 flex-1">
      <div class="mb-4 hidden items-center justify-between lg:flex">
        <p class="text-sm text-stone-500">128 items</p>
        <select class="rounded-md border border-stone-200 bg-white py-2 pl-3 pr-8 text-[13px] font-medium uppercase tracking-[0.08em] text-stone-700 focus:border-stone-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-900">
          <option>Sort: Featured</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
          <option>Newest</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-6 md:grid-cols-3 xl:grid-cols-4">
        <!-- Product card (repeated) -->
          <?php foreach ($produits as $produit) :?>
          <a href="/details?id=<?= $produit["id"] ?>" class="group block">
            <div class="relative aspect-[3/4] overflow-hidden rounded-lg bg-stone-100">
              <img src="<?= $produit["image"]  ?>" alt="Silk midi dress" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
              <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.08em] text-stone-900"><?= $produit["titre"] ?></span>
            </div>
            <p class="mt-3 text-sm text-stone-900"><?= $produit["name"] ?></p>
            <p class="text-sm text-stone-500">$<?= $produit["prix"] ?></p>
          </a>
          <?php endforeach; ?>
        
      </div>

      <div class="mt-12 flex justify-center">
        <button type="button" class="rounded-full border border-stone-300 px-8 py-3 text-[13px] font-medium uppercase tracking-[0.1em] text-stone-900 transition-colors duration-200 hover:bg-stone-100">Load More</button>
      </div>
    </div>

  </div>
</div>

