<?php
try {
    $db_path = __DIR__ . '/backend/db.sqlite';
    $db = new SQLite3($db_path);
    if (!$db) throw new Exception("Failed to connect to database");

    $available_query = "SELECT id, name, stock FROM Products";
    $available_result = $db->query($available_query);

    $sold_query = "SELECT p.id, p.name, SUM(s.quantity) as total_sold
                   FROM Sales s
                   JOIN Products p ON s.product_id = p.id
                   GROUP BY p.id, p.name";
    $sold_result = $db->query($sold_query);

    $sold_data = [];
    $total_stock = 0;
    $low_stock_count = 0;
    $products = [];
    while ($row = $sold_result->fetchArray(SQLITE3_ASSOC)) {
        $sold_data[$row['id']] = $row['total_sold'];
    }
    while ($product = $available_result->fetchArray(SQLITE3_ASSOC)) {
        $products[] = $product;
        $total_stock += (int) $product['stock'];
        if ((int) $product['stock'] <= 10) $low_stock_count++;
    }
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BuzzCut Barber Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <nav class="sticky top-0 z-40 border-b border-zinc-800 bg-zinc-950/95 backdrop-blur">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="index.php" class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl border border-amber-500/30 bg-amber-500/10 text-lg text-amber-400">B</span>
                <div><p class="text-sm font-semibold text-white">BuzzCut</p><p class="text-xs text-zinc-500">Barber POS</p></div>
            </a>
            <div class="flex items-center gap-1 rounded-xl border border-zinc-800 bg-zinc-900 p-1">
                <a href="index.php" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-zinc-800 hover:text-white sm:px-4">POS</a>
                <a href="stock.php" class="rounded-lg bg-amber-500 px-3 py-2 text-xs font-semibold text-zinc-950 sm:px-4">Stock</a>
                <a href="Realisation.php" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-zinc-800 hover:text-white sm:px-4">Sales</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-500">Inventory</p>
                <h1 class="mt-1 text-2xl font-semibold text-white">Informacionet e Invertarit</h1>
            </div>
            <a href="index.php" class="back-btn rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-2 text-sm text-zinc-300 hover:border-amber-500/50 hover:text-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500">Kthehu Mbrapa</a>
        </div>

        <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Products</p>
                <p class="mt-2 text-3xl font-semibold text-white"><?php echo count($products); ?></p>
            </div>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Total Active Stock</p>
                <p class="mt-2 text-3xl font-semibold text-amber-400"><?php echo $total_stock; ?></p>
            </div>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 sm:col-span-2 lg:col-span-1">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Low Stock</p>
                <p class="mt-2 text-3xl font-semibold text-red-400"><?php echo $low_stock_count; ?></p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left">
                    <thead class="border-b border-zinc-800 bg-zinc-950 text-xs uppercase tracking-wider text-zinc-500">
                        <tr><th class="px-5 py-4">Emri Produktit</th><th class="px-5 py-4">Inventari Aktiv</th><th class="px-5 py-4">Shitjet Totale</th><th class="px-5 py-4">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                    <?php if (empty($products)) { ?>
                        <tr><td colspan="4" class="px-5 py-10 text-center text-zinc-500">Nuk ka produkte ne inventar.</td></tr>
                    <?php } else { foreach ($products as $product) { ?>
                        <tr class="transition hover:bg-zinc-800/50">
                            <td class="px-5 py-4 font-medium text-white"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td class="px-5 py-4 text-zinc-300"><?php echo (int) $product['stock']; ?></td>
                            <td class="px-5 py-4 text-zinc-300"><?php echo isset($sold_data[$product['id']]) ? (int) $sold_data[$product['id']] : 0; ?></td>
                            <td class="px-5 py-4">
                                <?php if ((int) $product['stock'] <= 10) { ?>
                                    <span class="rounded-full border border-red-500/30 bg-red-500/10 px-2.5 py-1 text-xs font-semibold text-red-400">Low Stock</span>
                                <?php } else { ?>
                                    <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-400">In Stock</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
<?php $db->close(); ?>
