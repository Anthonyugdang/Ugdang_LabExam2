<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Rice - Rice Management</title>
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
                        <a href="<?php echo route('rice.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium text-gray-900 transition">Rice Inventory</a>
                        <a href="<?php echo route('order.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Orders</a>
                        <a href="<?php echo route('payment.index'); ?>" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition">Payments</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Add New Rice Variety
            </h2>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto bg-white overflow-hidden shadow-sm sm:rounded-lg">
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

                    <form method="POST" action="<?php echo route('rice.store'); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="mb-4">
                            <label for="name" class="block font-medium text-sm text-gray-700">Rice Name</label>
                            <input type="text" id="name" name="name" value="<?php echo old('name'); ?>" required autofocus 
                                   class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="price" class="block font-medium text-sm text-gray-700">Price per KG (₱)</label>
                                <input type="number" step="0.01" id="price" name="price" value="<?php echo old('price'); ?>" required 
                                       class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                            </div>

                            <div>
                                <label for="stock" class="block font-medium text-sm text-gray-700">Initial Stock (KG)</label>
                                <input type="number" id="stock" name="stock" value="<?php echo old('stock'); ?>" required 
                                       class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="details" class="block font-medium text-sm text-gray-700">Additional Details</label>
                            <textarea id="details" name="details" rows="3" 
                                      class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"><?php echo old('details'); ?></textarea>
                        </div>

                        <div class="flex items-center justify-end mt-4 pt-4 border-t">
                            <a href="<?php echo route('rice.index'); ?>" class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                                Save to Inventory
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>

</body>
</html>