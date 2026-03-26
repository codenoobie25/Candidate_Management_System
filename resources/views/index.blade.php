<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Management System</title>
</head>

<body>
    <h1>Candidate Management System</h1>
    <form method="POST" action="/candidate/save">
        @csrf
        <label>First Name</label>
        <input type="text" name="first_name" placeholder="Enter First Name" required>
        <label>Middle Name</label>
        <input type="text" name="middle_name" placeholder="Enter Middle Name">
        <label>Last Name</label>
        <input type="text" name="last_name" placeholder="Enter Last Name" required>
        <label>Gender</label>
        <select name="gender" id="" required>
            <option value="">--Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
        <label>Address</label>
        <input type="text" name="address" placeholder="Enter Address" required>
        <label>Position</label>
        <select name="position" required>
            <option value="">--Select Position</option>
            <option value="president">President</option>
            <option value="vice_president">Vice President</option>
            <option value="secretary">Secretary</option>
            <option value="treasurer">Treasurer</option>
            <option value="auditor">Auditor</option>
            <option value="public_relations_officer">Public Relations Officer</option>
        </select>
        <label>Party List</label>
        <input type="text" name="party_list" placeholder="Enter Party List">
        <button type="submit">Add Candidate</button>
    </form>
    <hr>
    <h2>Candidate List</h2>
    <form method="GET" action="/candidate/search">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search....">
        <button type="submit">Search</button>
        @if (!empty($search))
        <a href="/candidate">Clear</a>
        @endif
    </form>
    <table border="1" cellpadding="10">
        <tr>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Position</th>
            <th>Party List</th>
            <th>Actions</th>
        </tr>
        @foreach ($candidates as $candidate)
        <tr>
            <td>{{ $candidate->First_name }}</td>
            <td>{{ $candidate->Middle_name }}</td>
            <td>{{ $candidate->Last_name }}</td>
            <td>{{ $candidate->Gender }}</td>
            <td>{{ $candidate->Position }}</td>
            <td>{{ $candidate->Party_list }}</td>
            <td>
                <a href="/candidate/edit/{{ $candidate->id }}">Edit</a>
                |
                <a href="/candidate/delete/{{ $candidate->id }}" onclick="return confirm('Are you sure you want to delete this candidate?')">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>

    @if ($candidates->isEmpty())
    <p>No candidates found.</p>
    @endif

</body>

</html>