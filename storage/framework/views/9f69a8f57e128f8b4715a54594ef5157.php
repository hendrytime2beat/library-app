<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Library App'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #FFF8E1;
        }
        .nav-link {
            transition: all 0.2s;
        }
        .nav-link:hover {
            background-color: #F57F17;
        }
        .nav-link.active {
            background-color: #F57F17;
            color: white;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen">
    <?php if(auth()->guard()->check()): ?>
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 border-r border-slate-200 bg-slate-950 text-white lg:flex lg:flex-col">
        <div class="flex h-20 items-center gap-3 px-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-yellow-400 text-slate-950">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <div class="text-base font-bold leading-tight">Library App</div>
                <div class="text-xs text-slate-400">Admin Panel</div>
            </div>
        </div>

        <nav class="flex-1 space-y-5 px-4 py-4">
            <div class="space-y-1">
                <p class="px-4 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Main</p>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                Dashboard
            </a>
            </div>

            <div class="space-y-1">
                <p class="px-4 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Master Data</p>
            <a href="<?php echo e(route('members.index')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('members.*') ? 'active' : ''); ?>">
                Members
            </a>
            <a href="<?php echo e(route('books.index')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('books.*') ? 'active' : ''); ?>">
                Books
            </a>
            </div>

            <div class="space-y-1">
                <p class="px-4 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Transactions</p>
            <a href="<?php echo e(route('borrowings.index')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('borrowings.*') ? 'active' : ''); ?>">
                Borrowings
            </a>
            <a href="<?php echo e(route('returns.index')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('returns.*') ? 'active' : ''); ?>">
                Returns
            </a>
            </div>

            <div class="space-y-1">
                <p class="px-4 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Reports</p>
            <a href="<?php echo e(route('reports.index')); ?>" class="nav-link ml-3 flex items-center rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                Reports
            </a>
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="mb-3 rounded-xl bg-white/5 px-4 py-3">
                <div class="text-sm font-semibold"><?php echo e(Auth::user()->name); ?></div>
                <div class="text-xs text-slate-400">Signed in</div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-yellow-400 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-yellow-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9.75 0-3-3m3 3-3 3"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="border-b border-slate-200 bg-slate-950 px-4 py-3 text-white shadow-lg lg:hidden">
        <div class="mb-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-400 text-slate-950">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-bold">Library App</div>
                    <div class="text-xs text-slate-400"><?php echo e(Auth::user()->name); ?></div>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-yellow-400 px-3 py-2 text-sm font-semibold text-slate-950">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9.75 0-3-3m3 3-3 3"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
        <nav class="flex gap-2 overflow-x-auto pb-1">
            <span class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Main</span>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a>
            <span class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Master Data</span>
            <a href="<?php echo e(route('members.index')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('members.*') ? 'active' : ''); ?>">Members</a>
            <a href="<?php echo e(route('books.index')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('books.*') ? 'active' : ''); ?>">Books</a>
            <span class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Transactions</span>
            <a href="<?php echo e(route('borrowings.index')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('borrowings.*') ? 'active' : ''); ?>">Borrowings</a>
            <a href="<?php echo e(route('returns.index')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('returns.*') ? 'active' : ''); ?>">Returns</a>
            <span class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Reports</span>
            <a href="<?php echo e(route('reports.index')); ?>" class="nav-link whitespace-nowrap rounded-lg px-3 py-2 text-sm font-semibold text-slate-300 <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">Reports</a>
        </nav>
    </div>
    <?php endif; ?>

    <div class="<?php if(auth()->guard()->check()): ?> lg:pl-64 <?php endif; ?>">
        <?php if(auth()->guard()->check()): ?>
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-yellow-700">Library Admin</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-950"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <div class="text-sm font-semibold text-slate-800"><?php echo e(Auth::user()->name); ?></div>
                        <div class="text-xs text-slate-500"><?php echo e(now()->format('F j, Y')); ?></div>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-950 text-sm font-bold text-white">
                        <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                    </div>
                </div>
            </div>
        </header>
        <?php endif; ?>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/layouts/app.blade.php ENDPATH**/ ?>