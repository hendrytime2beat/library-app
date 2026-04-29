<?php $__env->startSection('title', 'Borrowing Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="<?php echo e(route('borrowings.index')); ?>" class="mr-4 text-yellow-600 hover:text-yellow-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-6 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Borrowing Details</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Borrow Number</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->borrow_number); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Member</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->member->name); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Book</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->book->sku); ?> - <?php echo e($borrowing->book->title); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Return Number</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->return_number ?? '-'); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Borrow Date</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->borrow_date->format('Y-m-d')); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Return Date</dt>
                <dd class="mt-1 text-lg text-gray-900"><?php echo e($borrowing->return_date ? $borrowing->return_date->format('Y-m-d') : 'Not returned yet'); ?></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        <?php echo e($borrowing->status === 'returned' ? 'bg-green-100 text-green-800' : ($borrowing->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                        <?php echo e(ucfirst($borrowing->status)); ?>

                    </span>
                </dd>
            </div>
        </dl>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/borrowings/show.blade.php ENDPATH**/ ?>