    @extends('layouts.app')
    @section('title', 'Records | VeriFund')
    @section('content')
    <div class="page-heading">
        <div>
            <h1>Transaction Records</h1>
            <p>View and manage all recorded financial transactions.</p>
        </div>
    </div>
    <div class="records-toolbar">
        <div class="search-box">
            <span class="search-icon">⌕</span>
            <input type="text" id="searchInput" placeholder="Search transactions...">
        </div>
        <div class="filter-buttons">
            <button type="button" class="btn btn-secondary active" data-filter="all">All</button>
            <button type="button" class="btn btn-secondary" data-filter="income">Income</button>
            <button type="button" class="btn btn-secondary" data-filter="expense">Expenses</button>
        </div>
    </div>

    <div>
        <div class="transaction-list" id="transaction-list">
            @forelse($groupedTransactions as $dateLabel => $transactions)
                <div class="date-group" data-date="{{ $dateLabel }}">
                    <h3 class="date-header">{{ $dateLabel }}</h3>

                    @foreach($transactions as $tx)
                        <div class="transaction-card" 
                            data-type="{{ $tx->type }}" 
                            data-title="{{ strtolower($tx->title) }}" 
                            data-category="{{ strtolower($tx->category) }}">
                            
                            <div class="transaction-card-container">
                                <div class="transaction-box">
                                    @switch($tx->category)
                                        @case('Food')
                                            <i class="fi fi-sr-hamburger-soda"></i>
                                            @break
                                        @case('Events')
                                            <i class="fi fi-sr-calendar-star"></i>
                                            @break
                                        @case('Supplies')
                                            <i class="fi fi-sr-box-open-full"></i>
                                            @break
                                        @case('Transportation')
                                            <i class="fi fi-sr-bus-alt"></i>
                                            @break
                                        @case('Membership Fee')
                                            <i class="fi fi-sr-coins"></i>
                                            @break
                                        @case('Event Profit')
                                            <i class="fi fi-sr-piggy-bank"></i>
                                            @break
                                        @case('Donation')
                                            <i class="fi fi-sr-hand-holding-heart"></i>
                                            @break
                                        @default
                                            <i class="fi fi-sr-circle-ellipsis"></i>
                                    @endswitch
                                </div>
                                
                                <div class="tx-info">
                                    <div class="first">
                                        <h3 class="tx-title">{{ $tx->title }}</h3>
                                        <span class="tx-category">{{ $tx->category }}</span>
                                    </div>
                                    <span class="tx-time"><strong>Transaction Date:</strong> {{ \Carbon\Carbon::parse($tx->transaction_date)->format('F j, Y') }}</span>
                                    <div class="tx-amount {{ strtolower($tx->type) === 'balance' ? 'balance' : 'expense' }}">
                                        {{ strtolower($tx->type) === 'balance' ? '+ ₱' : '- ₱' }}{{ number_format($tx->amount, 2) }}
                                    </div>
                                    <div style="display:flex; justify-content: end; gap:10px;">
                                        <a href="{{ route('records.show', $tx->id) }}" class="btn btn-primary">view</a>
                                        <a href="{{ $tx->type === 'expense' ? route('expenses.edit', $tx->id) : route('balances.edit', $tx->id) }}" class="btn btn-primary">edit</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <p>No transactions found.</p>
            @endforelse
        </div>
    </div>

    </div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const filterBtns = document.querySelectorAll('.btn-secondary');
        const dateGroups = document.querySelectorAll('.date-group');

        let currentFilter = 'all';
        let searchQuery = '';

        function filterTransactions() {
            dateGroups.forEach(group => {
                let visibleCardsCount = 0;
                const cards = group.querySelectorAll('.transaction-card');

                cards.forEach(card => {
                    const type = card.getAttribute('data-type');
                    const title = card.getAttribute('data-title');
                    const category = card.getAttribute('data-category');

                    let matchesFilter = false;
                    if (currentFilter === 'all') {
                        matchesFilter = true;
                    } else if (currentFilter === 'income') {
                        matchesFilter = (type === 'balance');
                    } else if (currentFilter === 'expense') {
                        matchesFilter = (type === 'expense');
                    }

                    const matchesSearch = title.includes(searchQuery) || category.includes(searchQuery);

                    if (matchesFilter && matchesSearch) {
                        card.classList.remove('hidden');
                        visibleCardsCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                // Automatically hide date headers if all nested cards are filtered out
                if (visibleCardsCount === 0) {
                    group.classList.add('hidden');
                } else {
                    group.classList.remove('hidden');
                }
            });
        }

        // Live search event listener
        searchInput.addEventListener('input', function (e) {
            searchQuery = e.target.value.toLowerCase().trim();
            filterTransactions();
        });

        // Filter button click event listeners
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentFilter = this.getAttribute('data-filter');
                filterTransactions();
            });
        });
    });
</script>
@endsection