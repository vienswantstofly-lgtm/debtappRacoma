@props(['title'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
</head>
<body>
    <p>
        <a href="{{ route('debtors.index') }}">Debtors</a> |
        <a href="{{ route('loans.index') }}">Loans</a>
    </p>
    <hr>

    {{ $slot }}
</body>
</html>