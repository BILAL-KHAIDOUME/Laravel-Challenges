<!DOCTYPE html>
<html>
<head>
    <title>Liste des contacts</title>
</head>
<body>
    <h1>Liste des contacts</h1>

    <ul>
        @foreach($contacts as $contact)
            <li>
                <strong>{{ $contact->name }}</strong><br>
                Email : {{ $contact->email }}<br>
                Téléphone : {{ $contact->phone }}
            </li>
            <hr>
        @endforeach
    </ul>
</body>
</html>