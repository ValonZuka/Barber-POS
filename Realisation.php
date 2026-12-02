<?php
try {
    $db_path = __DIR__ . '/backend/db.sqlite';
    $db = new SQLite3($db_path);
    if (!$db) throw new Exception("Failed to connect to database");

    $query = "SELECT DATE(s.date) as sale_date, p.id, p.name, SUM(s.quantity) as total_quantity, SUM(s.total) as total_price
              FROM Sales s
              JOIN Products p ON s.product_id = p.id
              WHERE s.product_id IS NOT NULL
              GROUP BY DATE(s.date), p.id, p.name
              ORDER BY sale_date DESC";
    $result = $db->query($query);

    $sales_by_date = [];
    $total_revenue = 0;
    $total_quantity = 0;
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $date = $row['sale_date'];
        if (!isset($sales_by_date[$date])) $sales_by_date[$date] = [];
        $sales_by_date[$date][] = [
            'name' => $row['name'],
            'quantity' => $row['total_quantity'],
            'total_price' => $row['total_price']
        ];
        $total_revenue += (float) $row['total_price'];
        $total_quantity += (int) $row['total_quantity'];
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
    <title>BuzzCut Barber Sales</title>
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
                <a href="stock.php" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-400 hover:bg-zinc-800 hover:text-white sm:px-4">Stock</a>
                <a href="Realisation.php" class="rounded-lg bg-amber-500 px-3 py-2 text-xs font-semibold text-zinc-950 sm:px-4">Sales</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-500">Reporting</p>
                <h1 class="mt-1 text-2xl font-semibold text-white">Realizimi Shitjeve</h1>
            </div>
            <a href="index.php" class="rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-2 text-sm text-zinc-300 hover:border-amber-500/50 hover:text-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500">Kthehu Mbrapa</a>
        </div>

        <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Total Revenue</p>
                <p class="mt-2 text-3xl font-semibold text-amber-400">$<?php echo number_format($total_revenue, 2); ?></p>
            </div>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Items Sold</p>
                <p class="mt-2 text-3xl font-semibold text-white"><?php echo $total_quantity; ?></p>
            </div>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 sm:col-span-2 lg:col-span-1">
                <p class="text-xs uppercase tracking-wider text-zinc-500">Sales Days</p>
                <p class="mt-2 text-3xl font-semibold text-white"><?php echo count($sales_by_date); ?></p>
            </div>
        </div>

        <?php if (empty($sales_by_date)) { ?>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 px-5 py-16 text-center text-zinc-500">Nuk ka shitje te realizuara!</div>
        <?php } else { foreach ($sales_by_date as $date => $products) { ?>
            <section class="mb-5 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
                <div class="flex items-center justify-between border-b border-zinc-800 px-5 py-4">
                    <h2 class="font-semibold text-white"><?php echo date('F j, Y', strtotime($date)); ?></h2>
                    <?php
                    $daily_total = 0;
                    foreach ($products as $product) $daily_total += $product['total_price'];
                    ?>
                    <span class="text-sm font-semibold text-amber-400">$<?php echo number_format($daily_total, 2); ?></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left">
                        <thead class="border-b border-zinc-800 bg-zinc-950 text-xs uppercase tracking-wider text-zinc-500">
                            <tr><th class="px-5 py-3">Emri Produktit</th><th class="px-5 py-3">Shuma Shitjeve</th><th class="px-5 py-3">Qmimi Total</th></tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800">
                        <?php foreach ($products as $product) { ?>
                            <tr class="transition hover:bg-zinc-800/50">
                                <td class="px-5 py-4 font-medium text-white"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="px-5 py-4 text-zinc-300"><?php echo (int) $product['quantity']; ?></td>
                                <td class="px-5 py-4 font-medium text-amber-400">$<?php echo number_format($product['total_price'], 2); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-zinc-800 px-5 py-3 text-right text-sm text-zinc-400">Totali Ditor: <strong class="text-amber-400">$<?php echo number_format($daily_total, 2); ?></strong></div>
            </section>
        <?php } } ?>
    </main>
</body>
</html>
<?php $db->close(); ?>
