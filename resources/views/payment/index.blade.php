<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History - Rice Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-900">

    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center font-bold text-indigo-600">
                        RICE SYSTEM
                    </div>
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <a href="/dashboard" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Dashboard</a>
                        <a href="<?php echo route('rice.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Rice Inventory</a>
                        <a href="<?php echo route('order.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Orders</a>
                        <a href="<?php echo route('payment.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium text-gray-900 transition">Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Payment History
            </h2>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white">
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 border-b">
                                    <th class="px-6 py-3">Transaction Date</th>
                                    <th class="px-6 py-3">Order ID</th>
                                    <th class="px-6 py-3">Rice Variety</th>
                                    <th class="px-6 py-3">Amount Paid</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if(count($payments) > 0): ?>
                                    <?php foreach($payments as $payment): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                <?php echo $payment->created_at->format('M d, Y h:i A'); ?>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                #ORD-<?php echo $payment->order_id; ?>
                                            </td>
                                            <td class="px-6 py-4 text-sm font-bold text-gray-900">
                                                <?php echo $payment->order->riceMenu->name ?? 'N/A'; ?>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-green-600 font-bold">
                                                ₱<?php echo number_format($payment->amount_paid, 2); ?>
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase">
                                                    <?php echo $payment->status; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                            No payment records found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </main>

</body>
</html>