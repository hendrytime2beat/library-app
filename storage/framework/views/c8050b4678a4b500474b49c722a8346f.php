<?php $__env->startSection('title', 'Book Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <a href="<?php echo e(route('books.index')); ?>" class="mr-4 text-yellow-600 hover:text-yellow-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-6 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Book Details</h1>
                <p class="text-sm text-slate-500"><?php echo e($book->sku); ?></p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo e(route('books.edit', $book)); ?>" class="inline-flex items-center gap-2 rounded-xl bg-yellow-600 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 1.651-1.651a2.121 2.121 0 0 1 3 3L7.5 19.85 3 21l1.15-4.5L16.862 4.487z"/>
                </svg>
                Edit
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">SKU</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->sku); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Title</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->title); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Stock</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->stock); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Publisher</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->publisher); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Dimensions</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->dimensions); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Borrowings</p>
            <p class="mt-2 text-lg font-semibold text-slate-950"><?php echo e($book->borrowings_count); ?></p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Borrowings</p>
            <p class="mt-2 text-3xl font-bold text-slate-950"><?php echo e($book->borrowings_count); ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Active Borrowings</p>
            <p class="mt-2 text-3xl font-bold text-slate-950"><?php echo e($book->active_borrowings_count); ?></p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-slate-950">Recent Borrowings</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-yellow-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Borrow #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Borrow Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Return Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($borrowing->borrow_number); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($borrowing->member->member_number); ?> - <?php echo e($borrowing->member->name); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($borrowing->borrow_date->format('Y-m-d')); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo e($borrowing->return_date ? $borrowing->return_date->format('Y-m-d') : '-'); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-700"><?php echo e(ucfirst($borrowing->status)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No borrowings found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/books/show.blade.php ENDPATH**/ ?>