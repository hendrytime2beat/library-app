<?php $__env->startSection('title', 'Returns'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Returns</h1>
</div>

<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
    <p class="text-yellow-800">Process book returns for active borrowings below.</p>
</div>

<form method="GET" action="<?php echo e(route('returns.index')); ?>" class="mb-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-slate-700">Search</label>
            <input type="search" name="search" id="search" value="<?php echo e($search); ?>" placeholder="Search borrow #, member, SKU, book, date, or status"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
        </div>
        <div>
            <label for="per_page" class="block text-sm font-medium text-slate-700">Rows</label>
            <select name="per_page" id="per_page" class="mt-1 block rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
                <?php $__currentLoopData = [5, 10, 25, 50]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($size); ?>" <?php echo e($perPage === $size ? 'selected' : ''); ?>><?php echo e($size); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-yellow-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14z"/>
                </svg>
                Apply
            </button>
            <a href="<?php echo e(route('returns.index')); ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5 19A9 9 0 0 0 19 5M19 5h-5"/>
                </svg>
                Reset
            </a>
        </div>
    </div>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-yellow-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($borrowing->borrow_number); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo e($borrowing->return_number ?? '-'); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo e($borrowing->member->name); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo e($borrowing->book->sku); ?> - <?php echo e($borrowing->book->title); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700"><?php echo e($borrowing->borrow_date->format('Y-m-d')); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button onclick="showReturnModal(<?php echo e($borrowing->id); ?>, <?php echo \Illuminate\Support\Js::from($borrowing->borrow_number)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($borrowing->book->title)->toHtml() ?>)" 
                        class="inline-flex items-center gap-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-1 px-3 rounded transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6m10 10v-6h-6M5 19A9 9 0 0 0 19 5"/>
                        </svg>
                        Process Return
                    </button>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No active borrowings to return.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4">
    <?php echo e($borrowings->links()); ?>

</div>

<!-- Return Modal -->
<div id="returnModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Process Return</h3>
        <p id="modalBorrowNumber" class="text-sm text-gray-600 mb-1"></p>
        <p id="modalBookTitle" class="text-sm text-gray-600 mb-4"></p>
        <form id="returnForm" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label for="returnDate" class="block text-sm font-medium text-gray-700">Return Date</label>
                <input type="date" name="return_date" id="returnDate" value="<?php echo e(date('Y-m-d')); ?>" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hideReturnModal()" class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="inline-flex items-center gap-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 px-4 rounded-md transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
                    </svg>
                    Confirm Return
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function showReturnModal(borrowingId, borrowNumber, bookTitle) {
    document.getElementById('modalBorrowNumber').textContent = 'Borrow #: ' + borrowNumber;
    document.getElementById('modalBookTitle').textContent = 'Book: ' + bookTitle;
    document.getElementById('returnForm').action = '/returns/' + borrowingId;
    document.getElementById('returnModal').classList.remove('hidden');
}

function hideReturnModal() {
    document.getElementById('returnModal').classList.add('hidden');
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/returns/index.blade.php ENDPATH**/ ?>