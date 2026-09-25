@extends('layouts.app')

@section('title', 'Records | VeriFund')

@section('content')


<div class="page-heading">

    <div>

        <h1>
            Transaction Records
        </h1>

        <p>
            View and manage all recorded financial transactions.
        </p>

    </div>


    <div class="heading-actions">


        <a
            href="{{ route('add-balance') }}"
            class="btn btn-primary"
        >
            + Add Balance
        </a>


        <a
            href="{{ route('add-expense') }}"
            class="btn btn-secondary"
        >
            − Add Expense
        </a>


    </div>

</div>



<div class="records-toolbar">


    <div class="search-box">

        <span class="search-icon">
            ⌕
        </span>


        <input
            type="text"
            id="searchInput"
            placeholder="Search transactions..."
        >

    </div>



    <div class="filter-buttons">


        <button
            type="button"
            class="filter-btn active"
            data-filter="all"
        >
            All
        </button>


        <button
            type="button"
            class="filter-btn"
            data-filter="income"
        >
            Income
        </button>


        <button
            type="button"
            class="filter-btn"
            data-filter="expense"
        >
            Expenses
        </button>


    </div>


</div>



<div class="card table-card">


    <div class="table-wrapper">


        <table
            class="transactions-table"
            id="recordsTable"
        >


            <thead>

                <tr>

                    <th>
                        Transaction
                    </th>

                    <th>
                        Date
                    </th>

                    <th>
                        Category
                    </th>

                    <th>
                        Payment Method
                    </th>

                    <th>
                        Type
                    </th>

                    <th>
                        Amount
                    </th>

                </tr>

            </thead>



            <tbody>



                <tr
                    data-type="income"
                    data-search="membership payment john dela cruz membership cash income"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon income">
                                +
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Membership Payment
                                </strong>

                                <span>
                                    John Dela Cruz
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 20, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Membership
                        </span>

                    </td>


                    <td>
                        Cash
                    </td>


                    <td class="type-income">
                        Income
                    </td>


                    <td class="amount-income">
                        +₱2,000.00
                    </td>


                </tr>



                <tr
                    data-type="expense"
                    data-search="event supplies office event supplies cash expense"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon expense">
                                −
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Event Supplies
                                </strong>

                                <span>
                                    Organization event
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 20, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Supplies
                        </span>

                    </td>


                    <td>
                        Cash
                    </td>


                    <td class="type-expense">
                        Expense
                    </td>


                    <td class="amount-expense">
                        -₱850.00
                    </td>


                </tr>




                <tr
                    data-type="income"
                    data-search="student payment maria santos membership gcash income"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon income">
                                +
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Student Payment
                                </strong>

                                <span>
                                    Maria Santos
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 19, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Membership
                        </span>

                    </td>


                    <td>
                        GCash
                    </td>


                    <td class="type-income">
                        Income
                    </td>


                    <td class="amount-income">
                        +₱1,500.00
                    </td>


                </tr>




                <tr
                    data-type="expense"
                    data-search="food refreshments meeting food cash expense"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon expense">
                                −
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Food & Refreshments
                                </strong>

                                <span>
                                    General meeting
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 19, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Food
                        </span>

                    </td>


                    <td>
                        Cash
                    </td>


                    <td class="type-expense">
                        Expense
                    </td>


                    <td class="amount-expense">
                        -₱620.00
                    </td>


                </tr>


                <tr
                    data-type="income"
                    data-search="registration payment carlo reyes registration bank transfer income"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon income">
                                +
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Registration Payment
                                </strong>

                                <span>
                                    Carlo Reyes
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 18, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Registration
                        </span>

                    </td>


                    <td>
                        Bank Transfer
                    </td>


                    <td class="type-income">
                        Income
                    </td>


                    <td class="amount-income">
                        +₱2,500.00
                    </td>


                </tr>


                <tr
                    data-type="expense"
                    data-search="transportation delivery fare transportation cash expense"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon expense">
                                −
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Transportation
                                </strong>

                                <span>
                                    Delivery and travel
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 18, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Transportation
                        </span>

                    </td>


                    <td>
                        Cash
                    </td>


                    <td class="type-expense">
                        Expense
                    </td>


                    <td class="amount-expense">
                        -₱450.00
                    </td>


                </tr>



                <tr
                    data-type="expense"
                    data-search="printing materials supplies printing cash expense"
                >

                    <td>

                        <div class="transaction-description">


                            <div class="transaction-icon expense">
                                −
                            </div>


                            <div class="transaction-name">

                                <strong>
                                    Printing Materials
                                </strong>

                                <span>
                                    Organization documents
                                </span>

                            </div>


                        </div>

                    </td>


                    <td>
                        September 18, 2025
                    </td>


                    <td>

                        <span class="category-badge">
                            Supplies
                        </span>

                    </td>


                    <td>
                        Cash
                    </td>


                    <td class="type-expense">
                        Expense
                    </td>


                    <td class="amount-expense">
                        -₱350.00
                    </td>


                </tr>


            </tbody>


        </table>


    </div>


</div>



<script>


const searchInput =
    document.getElementById('searchInput');


const filterButtons =
    document.querySelectorAll('.filter-btn');


const rows =
    document.querySelectorAll(
        '#recordsTable tbody tr'
    );


let currentFilter =
    'all';



function filterRecords() {

    const search =
        searchInput.value
            .toLowerCase()
            .trim();


    rows.forEach(function(row) {


        const type =
            row.dataset.type;


        const searchableText =
            row.dataset.search.toLowerCase();


        const matchesFilter =
            currentFilter === 'all' ||
            type === currentFilter;


        const matchesSearch =
            searchableText.includes(search);


        row.style.display =
            matchesFilter && matchesSearch
                ? ''
                : 'none';


    });

}




searchInput.addEventListener(
    'input',
    filterRecords
);

filterButtons.forEach(function(button) {


    button.addEventListener(
        'click',
        function () {


            filterButtons.forEach(
                function(btn) {

                    btn.classList.remove(
                        'active'
                    );

                }
            );


            this.classList.add(
                'active'
            );


            currentFilter =
                this.dataset.filter;


            filterRecords();


        }
    );


});

</script>


@endsection