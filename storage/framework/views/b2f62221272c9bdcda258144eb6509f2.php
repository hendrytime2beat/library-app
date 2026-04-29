<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-8">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden min-h-[620px] bg-slate-950 px-10 py-12 text-white lg:block">
            <div class="absolute inset-0 opacity-90">
                <div class="h-full w-full bg-[radial-gradient(circle_at_20%_20%,rgba(234,179,8,0.35),transparent_28%),radial-gradient(circle_at_82%_76%,rgba(20,184,166,0.28),transparent_30%),linear-gradient(135deg,#111827_0%,#0f172a_52%,#1f2937_100%)]"></div>
            </div>

            <div class="relative flex h-full flex-col justify-between">
                <div>
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-400 text-slate-950 shadow-lg shadow-yellow-500/20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="mt-10 max-w-md">
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-yellow-300">Library System</p>
                        <h1 class="mt-4 text-4xl font-bold leading-tight">Manage book borrowing quickly and clearly.</h1>
                        <p class="mt-4 text-base leading-7 text-slate-300">Sign in to monitor book stock, member records, borrowing activity, and returns from one dashboard.</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-bold">01</div>
                        <div class="mt-1 text-xs text-slate-300">Catalog</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-bold">02</div>
                        <div class="mt-1 text-xs text-slate-300">Borrow</div>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <div class="text-2xl font-bold">03</div>
                        <div class="mt-1 text-xs text-slate-300">Return</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-6 py-10 sm:px-10 lg:px-12">
            <div class="mx-auto flex min-h-[540px] max-w-md flex-col justify-center">
                <div class="mb-8 lg:hidden">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-500 text-white shadow-lg shadow-yellow-500/25">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-700">Welcome back</p>
                    <h2 class="mt-3 text-3xl font-bold text-slate-950">Sign in to your account</h2>
                    <p class="mt-2 text-sm text-slate-500">Use an admin or staff account to continue.</p>
                </div>

                <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-8">
                    <?php echo csrf_field(); ?>
                    <div class="space-y-5">
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 0-4 4m4-4-4-4M4 6h16v12H4z"/>
                                    </svg>
                                </span>
                                <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="email"
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-yellow-500 focus:bg-white focus:ring-4 focus:ring-yellow-500/15"
                                    placeholder="admin@library.com">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6-6V9a6 6 0 1112 0v2m-1 0H7a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2z"/>
                                    </svg>
                                </span>
                                <input type="password" name="password" id="password" required autocomplete="current-password"
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-yellow-500 focus:bg-white focus:ring-4 focus:ring-yellow-500/15"
                                    placeholder="Enter password">
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label for="remember" class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-yellow-600 focus:ring-yellow-500">
                                Remember me
                            </label>
                            <span class="text-sm font-medium text-slate-400">Secure access</span>
                        </div>
                    </div>

                    <button type="submit" class="mt-7 inline-flex w-full items-center justify-center rounded-xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-950/20 transition hover:bg-yellow-600 focus:outline-none focus:ring-4 focus:ring-yellow-500/25">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9.75 0-3-3m3 3-3 3"/>
                        </svg>
                        Sign In
                    </button>
                </form>

                <div class="mt-6 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-900">
                    Default credentials: <span class="font-semibold">admin@library.com</span> / <span class="font-semibold">password</span>
                </div>
            </div>
        </section>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/prepz/Documents/Project/library-app/resources/views/auth/login.blade.php ENDPATH**/ ?>