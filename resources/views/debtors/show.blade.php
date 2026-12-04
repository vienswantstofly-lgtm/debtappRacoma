<x-layouts.app title="View Debtor">
    <h1>Debtor Details</h1>

    <p>ID: {{ $debtor->id }}</p>
    <p>Name: {{ $debtor->full_name }}</p>
    <p>Address: {{ $debtor->address }}</p>
    <p>Phone: {{ $debtor->cel_no }}</p>
    <p>Email: {{ $debtor->email }}</p>
    <p>Occupation: {{ $debtor->occupation }}</p>
    <p>Reference: {{ $debtor->reference }} ({{ $debtor->reference_no }})</p>
    <p>Credit Limit: {{ number_format($debtor->credit_limit, 2) }}</p>

    <h2>Loans</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Terms</th>
            <th>Principal</th>
            <th>Status</th>
        </tr>
        @forelse ($loans as $loan)
            <tr>
                <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
                <td>{{ $loan->type }}</td>
                <td>{{ $loan->terms }}</td>
                <td>{{ number_format($loan->principal, 2) }}</td>
                <td>{{ $loan->status }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No loans.</td></tr>
        @endforelse
    </table>

    <p><a href="{{ route('debtors.index') }}">Back to debtors</a></p>
</x-layouts.app>