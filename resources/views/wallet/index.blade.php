@extends('layouts.app')

@section('title', 'My Wallet')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Balance Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center p-5">
                    <h5 class="text-muted text-uppercase small ls-1">Current Balance</h5>
                    <h1 class="display-4 fw-bold text-success">${{ number_format($wallet->balance, 2) }}</h1>
                    <p class="text-muted mb-0">Available for withdrawal</p>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Transaction History</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Note</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($wallet->ledgers as $ledger)
                                <tr>
                                    <td>{{ $ledger->created_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ str_replace('_', ' ', strtoupper($ledger->type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($ledger->meta && isset($ledger->meta['note']))
                                            {{ $ledger->meta['note'] }}
                                        @elseif($ledger->meta && isset($ledger->meta['total']))
                                            Fee: ${{ number_format($ledger->meta['fee'], 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold {{ $ledger->amount >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $ledger->amount >= 0 ? '+' : '' }}{{ number_format($ledger->amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No transactions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
