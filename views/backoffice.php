<main class="flex-1 min-w-0 p-5 md:p-12 min-h-screen">
  <h1 class="font-serif text-4xl">Overview</h1>
  <section id="orders" class="mt-12">
    <div class="flex flex-wrap justify-between gap-4 mb-4">
      <h2 class="font-serif text-2xl">produits</h2>
      <input id="search" placeholder="Search customer or status" aria-label="Search orders" class="bg-stone-100 rounded-full px-5 py-2 w-72 max-w-full">
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left whitespace-nowrap">
        <thead class="text-sm tracking-widest border-b border-ink">
          <tr>
            <th class="py-3">name</th>
            <th>prix</th>
            <th>categorie</th>
            <th>tags</th>
            </th>actions</tr>
        </thead>
        <tbody id="rows" class="divide-y divide-stone-200">
          <?php foreach($produits as $produit ): ?>
            <tr>
            <td><?= $produit["name"] ?></td>
            <td><?= $produit["prix"] ?></td>
            <td><?= $produit["titre"] ?></td>
            <td><?= $produit["tags"] ?></td>
            <td>
              <a href="/suppreimer?id=<?= $produit["id"] ?>">suppreimer</a>
              <a href="/modifier?id=<?= $produit["id"] ?>">modifier</a>
            </td>
          </tr>
            <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>