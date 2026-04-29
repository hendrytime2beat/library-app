@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Reports</h1>
        <p class="mt-1 text-sm text-slate-500">Borrowing and return activity report.</p>
    </div>
</div>

<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total Transactions</p>
        <p class="mt-3 text-3xl font-bold text-slate-950">{{ number_format($summary['total']) }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Borrowed</p>
        <p class="mt-3 text-3xl font-bold text-amber-700">{{ number_format($summary['borrowed']) }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Returned</p>
        <p class="mt-3 text-3xl font-bold text-emerald-700">{{ number_format($summary['returned']) }}</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Overdue</p>
        <p class="mt-3 text-3xl font-bold text-red-700">{{ number_format($summary['overdue']) }}</p>
    </div>
</div>

<form method="GET" action="{{ route('reports.index') }}" class="mb-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid gap-3 lg:grid-cols-[1fr_160px_160px_150px_120px_auto] lg:items-end">
        <div>
            <label for="search" class="block text-sm font-medium text-slate-700">Search</label>
            <input type="search" name="search" id="search" value="{{ $search }}" placeholder="Search borrow #, return #, member, SKU, book, date, or status"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
        </div>
        <div>
            <label for="start_date" class="block text-sm font-medium text-slate-700">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
        </div>
        <div>
            <label for="end_date" class="block text-sm font-medium text-slate-700">End Date</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
            <select name="status" id="status" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
                <option value="">All</option>
                <option value="borrowed" {{ $status === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Returned</option>
                <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>
        <div>
            <label for="per_page" class="block text-sm font-medium text-slate-700">Rows</label>
            <select name="per_page" id="per_page" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/15">
                @foreach([5, 10, 25, 50] as $size)
                    <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-yellow-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14z"/>
                </svg>
                Apply
            </button>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5 19A9 9 0 0 0 19 5M19 5h-5"/>
                </svg>
                Reset
            </a>
        </div>
    </div>
</form>

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-yellow-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Borrow #</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Return #</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Member</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Book</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Borrow Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Return Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($borrowings as $borrowing)
            <tr>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->borrow_number }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->return_number ?? '-' }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->member->name }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->book->sku }} - {{ $borrowing->book->title }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->borrow_date->format('Y-m-d') }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $borrowing->return_date ? $borrowing->return_date->format('Y-m-d') : '-' }}</td>
                <td class="whitespace-nowrap px-6 py-4 text-sm">
                    <span class="rounded-full px-2 py-1 text-xs font-medium
                        {{ $borrowing->status === 'returned' ? 'bg-green-100 text-green-800' : ($borrowing->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ ucfirst($borrowing->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No report data found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $borrowings->links() }}
</div>
@endsection
