@extends('layouts.app')
@section('title', 'Records | VeriFund')
@section('content')
<div class="split-container1">
    <div class="split-pane right-pane1">
        <div class="printer-container">
            <div class="printer">
                <div class="inner-printer">
                    <!-- design lang to -->
                </div>
            </div>
            <div class="show-container">
                <div class="show-paper">
                    <div class="double-dash"></div>
                    <div style="display:flex; align-items:center; margin-bottom:-12px">
                        <div class="show-photo">
                            @switch($item->category)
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
                        <div class="r-header">
                            <span>VeriFund Receipt</span>
                            <span>Record No. {{ $item->id }}<br>No. {{ $item->receipt_number }}</span>
                        </div>
                    </div>
                    <div class="double-dash"></div>
                    <div class="r-info">
                        <div>
                            <span>Type:</span>
                            <strong>{{ $item->type }}</strong>
                        </div>
                        <div>
                            <span>Title:</span>
                            <strong>{{ $item->title }}</strong>
                        </div>
                        <div>
                            <span>Category:</span>
                            <strong>{{ $item->category }}</strong>
                        </div>
                        <div class="single-dash"></div>
                        <div>
                            <span>Total:</span>
                            <strong>₱ {{ $item->amount }}</strong>
                        </div>    
                    </div>
                    <div class="double-dash"></div>
                    <div class="last-div">
                        <span>Transaction Date:</span>
                        <strong>{{ $item->transaction_date }}</strong>
                        <span>Creation Date:</span>
                        <strong>{{ $item->created_at }}</strong>
                    </div>
                </div>
                <div class="receipt-bottom"></div>
            </div>
        </div>
    </div>
    <div class="split-pane left-pane1">
        <img src="{{ asset('storage/' . $item->receipt_photo) }}" alt="broken" class="w-full max-w-md rounded-lg shadow-md">
    </div>
</div>
@endsection