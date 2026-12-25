<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | TailwindFlex</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { ink: '#1c1917' },
  fontFamily: { serif: ['Georgia', 'serif'], sans: ['"Segoe UI"', 'system-ui', 'sans-serif'] }
}}}
</script>
</head>
<body class="bg-white text-ink font-sans md:flex ">
   <aside class="bg-ink text-stone-300 md:w-60 p-6 ">
  <p class="font-serif text-2xl tracking-wider text-white">youshoup</p>
  <nav class="flex md:flex-col gap-5 mt-6 md:mt-12 text-sm font-semibold tracking-widest overflow-x-auto">
    <a href="/admin" class="">PRODUCTS</a>
    <a href="/addproduits">ADD PRODUCT</a>
    <a href="/">STORE</a>
  </nav>
</aside>

    {{contant}}
</script>
</body>
</html>