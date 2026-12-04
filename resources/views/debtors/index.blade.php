<x-layouts.app title="Debtors">
    <h1>Debtors</h1>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Credit Limit</th>
        </tr>
        @forelse ($debtors as $debtor)
            <tr>
                <td>{{ $debtor->id }}</td>
                <td><a href="{{ route('debtors.show', $debtor) }}">{{ $debtor->full_name }}</a></td>
                <td>{{ $debtor->address }}</td>
                <td>{{ $debtor->cel_no }}</td>
                <td>{{ number_format($debtor->credit_limit, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No debtors.</td></tr>
        @endforelse
    </table>

    <p>
        Page {{ $debtors->currentPage() }} of {{ $debtors->lastPage() }}

        @if ($debtors->previousPageUrl())
            <a href="{{ $debtors->previousPageUrl() }}">Previous</a>
        @endif

        @if ($debtors->nextPageUrl())
            <a href="{{ $debtors->nextPageUrl() }}">Next</a>
        @endif
    </p>
</x-layouts.app>