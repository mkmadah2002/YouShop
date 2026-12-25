<main class="max-w-4xl mx-auto p-5 md:py-12 min-h-screen">
  <h1 class="font-serif text-4xl mb-6">Add to catalogue</h1>

  <div class="grid sm:grid-cols-2 gap-8 border-y border-stone-200 py-8">
    <form method="post">
      <label class="block text-sm font-semibold tracking-widest mb-2" for="category">NEW CATEGORY</label>
      <div class="flex gap-2">
        <input id="category" name="titre" maxlength="255" required class="w-full border border-stone-200 rounded-md px-4 py-3">
        <button class="bg-ink text-white rounded-md px-8 py-3 text-sm font-semibold tracking-widest hover:bg-stone-700">ADD</button>
      </div>
    </form>
    <form method="post">
      <label class="block text-sm font-semibold tracking-widest mb-2" for="tag">NEW TAG</label>
      <div class="flex gap-2">
        <input id="tag" name="titre" maxlength="255" required class="w-full border border-stone-200 rounded-md px-4 py-3">
        <button class="bg-ink text-white rounded-md px-8 py-3 text-sm font-semibold tracking-widest hover:bg-stone-700">ADD</button>
      </div>
    </form>
  </div>

  <form method="post" action="/create" enctype="multipart/form-data" class="space-y-6 mt-10">
    <h2 class="font-serif text-2xl">New product</h2>

    <div><label class="block text-sm font-semibold tracking-widest mb-2" for="name">NAME</label>
      <input id="name" name="name" maxlength="255" required class="w-full border border-stone-200 rounded-md px-4 py-3"></div>

    <div class="grid sm:grid-cols-2 gap-6">
      <div><label class="block text-sm font-semibold tracking-widest mb-2" for="prix">PRICE ($)</label>
        <input id="prix" name="prix" type="number" min="0" step="0.01" required class="w-full border border-stone-200 rounded-md px-4 py-3"></div>
      <div><label class="block text-sm font-semibold tracking-widest mb-2" for="cat">CATEGORY</label>
        <select id="cat" name="categorie_id" required class="w-full border border-stone-200 rounded-md px-4 py-3 bg-white">
          <option value="">Choose a category</option>
          <?php foreach($categories as $categorie): ?>
            <option value="<?= $categorie["id"] ?>"> <?= $categorie["titre"]; ?> </option>
          <?php endforeach;  ?>
        </select></div>
    </div>

    <div><label class="block text-sm font-semibold tracking-widest mb-2" for="image">IMAGE</label>
      <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full border border-stone-200 rounded-md px-4 py-3"></div>

    <fieldset><legend class="block text-sm font-semibold tracking-widest mb-2">TAGS</legend>
      <div class="flex flex-wrap gap-4">
        <?php foreach($tags as $tag): ?>
          <label class="flex items-center gap-2"><input type="checkbox" name="tags[]" value="<?= $tag["id"] ?>" class="accent-ink"> <?= $tag["titre"] ?></label>
        <?php endforeach; ?>

      </div>
    </fieldset>

    <button class="bg-ink text-white rounded-md px-8 py-3 text-sm font-semibold tracking-widest hover:bg-stone-700 w-full">SAVE PRODUCT</button>
  </form>
</main>
