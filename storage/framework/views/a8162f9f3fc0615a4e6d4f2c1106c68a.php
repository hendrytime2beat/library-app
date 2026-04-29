<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="overflow-hidden rounded-2xl bg-slate-950 text-white shadow-xl shadow-slate-950/10">
        <div class="grid gap-8 px-6 py-8 lg:grid-cols-[1fr_auto] lg:items-center lg:px-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-yellow-300">Library Overview</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Dashboard</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">
                    Monitor collection activity, member growth, and active borrowing operations from one place.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:min-w-[320px]">
                <a href="<?php echo e(route('borrowings.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-yellow-400 px-4 py-3 text-center text-sm font-semibold text-slate-950 transition hover:bg-yellow-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5"/>
                    </svg>
                    New Borrowing
                </a>
                <a href="<?php echo e(route('returns.index')); ?>" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-white/15">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6m10 10v-6h-6M5 19A9 9 0 0 0 19 5"/>
                    </svg>
                    Process Return
                </a>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Members</p>
                    <p class="mt-3 text-3xl font-bold text-slate-950"><?php echo e(number_format($totalMembers)); ?></p>
                    <p class="mt-2 text-xs font-medium text-emerald-700">Registered patrons</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Books</p>
                    <p class="mt-3 text-3xl font-bold text-slate-950"><?php echo e(number_format($totalBooks)); ?></p>
                    <p class="mt-2 text-xs font-medium text-sky-700">Catalog records</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Borrowings</p>
                    <p class="mt-3 text-3xl font-bold text-slate-950"><?php echo e(number_format($totalBorrowings)); ?></p>
                    <p class="mt-2 text-xs font-medium text-violet-700">All-time transactions</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-slate-500">Active Borrowings</p>
                    <p class="mt-3 text-3xl font-bold text-slate-950"><?php echo e(number_format($activeBorrowings)); ?></p>
                    <p class="mt-2 text-xs font-medium text-amber-700">Currently checked out</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Activity Trend</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-950">Weekly Borrowings</h2>
                </div>
                <p class="text-sm text-slate-500">Last 8 weeks</p>
            </div>
            <div class="h-[320px]">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <aside class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Operations</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-950">Quick Links</h2>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                <a href="<?php echo e(route('members.create')); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800">
                    Add Member
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5"/>
                    </svg>
                </a>
                <a href="<?php echo e(route('books.create')); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800">
                    Add Book
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5"/>
                    </svg>
                </a>
                <a href="<?php echo e(route('borrowings.index')); ?>" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-800">
                    View Borrowings
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h4m0 0v4m0-4-8 8"/>
                    </svg>
                </a>
            </div>
        </aside>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
        datasets: [{
            label: 'Borrowings',
            data: <?php echo json_encode($chartData, 15, 512) ?>,
            backgroundColor: 'rgba(15, 23, 42, 0.88)',
            borderColor: 'rgba(234, 179, 8, 1)',
            borderWidth: 2,
            borderRadius: 10,
            borderSkipped: false,
            maxBarThickness: 44
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a',
                padding: 12,
                titleColor: '#f8fafc',
                bodyColor: '#e2e8f0',
                displayColors: false
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: '#64748b' }
            },
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(148, 163, 184, 0.18)' },
                ticks: {
                    stepSize: 1,
                    color: '#64748b',
                    precision: 0
                }
            }
        }
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/dashboard/index.blade.php ENDPATH**/ ?>