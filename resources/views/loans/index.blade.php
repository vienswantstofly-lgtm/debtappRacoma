<x-layouts.app title="Loans">
    <h1>Loans</h1>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Debtor Name</th>
            <th>Type</th>
            <th>Terms</th>
            <th>Principal</th>
        </tr>
        @forelse ($loans as $loan)
            <tr>
                <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
                <td>{{ $loan->debtor->full_name }}</td>
                <td>{{ $loan->type }}</td>
                <td>{{ $loan->terms }}</td>
                <td>{{ number_format($loan->principal, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No loans.</td></tr>
        @endforelse
    </table>

    <p>
        Page {{ $loans->currentPage() }} of {{ $loans->lastPage() }}

        @if ($loans->previousPageUrl())
            <a href="{{ $loans->previousPageUrl() }}">Previous</a>
        @endif

        @if ($loans->nextPageUrl())
            <a href="{{ $loans->nextPageUrl() }}">Next</a>
        @endif
    </p>
</x-layouts.app>