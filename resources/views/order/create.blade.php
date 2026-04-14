<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order - Rice Management</title>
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
                        <a href="<?php echo route('order.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium text-gray-900 transition">Orders</a>
                        <a href="<?php echo route('payment.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create New Order
            </h2>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <?php if ($errors->any()): ?>
                        <div class="mb-4 p-4 bg-red-50 text-red-600 rounded-md text-sm">
                            <ul class="list-disc pl-5">
                                <?php foreach ($errors->all() as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo route('order.store'); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        
                        <div class="mb-4">
                            <label for="rice_menu_id" class="block font-medium text-sm text-gray-700">Select Rice Variety</label>
                            <select name="rice_menu_id" id="rice_menu_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                                <?php foreach($riceItems as $rice): ?>
                                    <option value="<?php echo $rice->id; ?>">
                                        <?php echo $rice->name; ?> (₱<?php echo number_format($rice->price, 2); ?>/kg) - Stock: <?php echo $rice->stock; ?>kg
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="quantity" class="block font-medium text-sm text-gray-700">Quantity (kg)</label>
                            <input type="number" step="0.1" name="quantity" id="quantity" required 
                                   class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"
                                   placeholder="0.0">
                        </div>

                        <div class="flex items-center justify-end mt-6 border-t pt-4">
                            <a href="<?php echo route('order.index'); ?>" class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                                Place Order
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>

</body>
</html>