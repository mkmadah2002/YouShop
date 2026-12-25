

<main class="px-5 md:px-12 py-10 md:py-16">
  <p class="text-sm tracking-widest text-stone-400 mb-10"><?= $prodact[0]["tags"] ?></p>

  <div class="grid lg:grid-cols-[1.4fr_1fr] gap-10 lg:gap-20">
    <section class="flex flex-col-reverse sm:flex-row gap-4">
      <div id="thumbs" class="flex sm:flex-col gap-3">
        <button data-src="images/tshirt-1.jpg" class="w-20 h-24 border border-ink p-1"><img src="<?= $prodact[0]["image"] ?>" alt="Front view" class="w-full h-full object-contain"></button>
        
      </div>
      <div class="relative flex-1 aspect-[4/5]">
        <span class="absolute top-4 left-4 bg-white/90 rounded-full px-4 py-2 text-xs font-semibold tracking-widest">VÊTEMENTS</span>
        <img id="main" src="<?= $prodact[0]["image"] ?>" alt="Black Nike t-shirt" class="w-full h-full object-contain">
      </div>
    </section>

    <section class="lg:sticky lg:top-8 self-start">
      <h1 class="font-serif text-4xl md:text-5xl leading-tight"><?= $prodact[0]["name"] ?></h1>
      <p class="text-2xl mt-4">$<?= $prodact[0]["prix"] ?></p>

      <div class="flex gap-3 mt-8">
        <input id="qty" type="number" min="1" value="1" aria-label="Quantity" class="w-20 border border-stone-200 rounded-md text-center">
        <button id="add" class="flex-1 bg-black text-white rounded-md py-4 text-sm font-semibold tracking-widest hover:bg-stone-700">ADD TO CART</button>
        <button id="wish" aria-label="Add to wishlist" class="w-14 border border-stone-200 rounded-md text-2xl">♡</button>
      </div>
      <p id="msg" role="status" class="text-sm mt-3 min-h-5"></p>
    </section>
  </div>
</main>


