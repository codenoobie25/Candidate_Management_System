<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Candidate</title>
</head>

<body>
    <h1>Edit Candidate</h1>
    <form action="/candidate/update/{{ $candidate->id }}" method="POST">
        @csrf
        <label>First Name</label>
        <input type="text" name="first_name" value="{{ $candidate->First_name }}" required>
        <label>Middle Name</label>
        <input type="text" name="middle_name" value="{{ $candidate->Middle_name }}">
        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ $candidate->Last_name }}" required>
        <label>Gender</label>
        <select name="gender" id="" required>
            <option value="">--Select Gender</option>
            <option value="male" {{ $candidate->Gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $candidate->Gender == 'female' ? 'selected' : '' }}>Female</option>
        </select>
        <label>Position</label>
        <select name="position" id="" required>
            <option value="">--Select Position</option>
            <option value="president" {{ $candidate->Position == 'president' ? 'selected' : '' }}>President</option>
            <option value="vice_president" {{ $candidate->Position == 'vice_president' ? 'selected' : '' }}>Vice President</option>
            <option value="secretary" {{ $candidate->Position == 'secretary' ? 'selected' : '' }}>Secretary</option>
            <option value="treasurer" {{ $candidate->Position == 'treasurer' ? 'selected' : '' }}>Treasurer</option>
            <option value="auditor" {{ $candidate->Position == 'auditor' ? 'selected' : '' }}>Auditor</option>
            <option value="public_relations_officer" {{ $candidate->Position == 'public_relations_officer' ? 'selected' : '' }}>Public Relations Officer</option>
        </select>
        <label>Party List</label>
        <input type="text" name="party_list" value="{{ $candidate->Party_list }}">
        <br>
        <button type="submit">Update Candidate</button>
    </form>
</body>

</html>