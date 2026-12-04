<x-layouts.app title="View Loan">
    <h1>Loan #{{ $loan->id }}</h1>

    <p>Debtor: <a href="{{ route('debtors.show', $loan->debtor) }}">{{ $loan->debtor->full_name }}</a></p>
    <p>Type: {{ $loan->type }}</p>
    <p>Principal: {{ number_format($loan->principal, 2) }}</p>
    <p>Terms: {{ $loan->terms }}</p>
    <p>Interest Rate: {{ $loan->interest_rate }}%</p>
    <p>Release Date: {{ $loan->release_date?->format('M d, Y') }}</p>
    <p>Start Date: {{ $loan->start_date?->format('M d, Y') }}</p>
    <p>End Date: {{ $loan->end_date?->format('M d, Y') }}</p>
    <p>Status: {{ $loan->status }}</p>
    <p>Remarks: {{ $loan->remarks }}</p>

    <h2>Payments</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Date</th>
            <th>OR No</th>
            <th>Payee</th>
            <th>Amount</th>
        </tr>
        @forelse ($payments as $payment)
            <tr>
                <td>{{ $payment->paid_at?->format('M d, Y') }}</td>
                <td>{{ $payment->receipt_no }}</td>
                <td>{{ $payment->payer }}</td>
                <td>{{ number_format($payment->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No payments recorded.</td></tr>
        @endforelse
    </table>

    <p><a href="{{ route('loans.index') }}">Back to loans</a></p>
</x-layouts.app>