@extends('layouts.apply')

@section('content')
<style>
    .app-container {
        width: 85%;
        max-width: 1100px;
        margin: 40px auto;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    h2 {
        color: #880e4f;
        font-weight: 600;
    }

    .btn {
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #c2185b;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #ad1457;
    }

    .btn-success {
        background-color: #388e3c;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #2e7d32;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background-color: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #c2185b;
        color: #fff;
        font-weight: 600;
    }

    td.status-draft {
        color: #ff9800;
        font-weight: 600;
    }

    td.status-submitted {
        color: #388e3c;
        font-weight: 600;
    }

    .no-applications {
        text-align: center;
        margin-top: 40px;
    }

</style>

<div class="app-container">
    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px 15px; border-radius: 8px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif
    <h2>My Applications</h2>

    @if($applications->count() > 0)
    <a href="{{ route('application.form') }}" 
    style="display:inline-block; background-color:#880e4f; color:#fff; padding:12px 25px; border-radius:6px; text-decoration:none; font-weight:600; font-size:16px; text-align:center; cursor:pointer;"
    >
        Start New Application
    </a>

        <table>
            <thead>
                <tr>
                    <th>Last Updated</th>
                    <th>Programme</th>
                    <th>First Choice</th>
                    <th>Second Choice</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>{{ $app->updated_at }}</td>
                    <td>{{ $app->degree ?? '-' }}</td>
                    <td>{{ $app->first_choice ?? '-' }}</td>
                    <td>{{ $app->second_choice ?? '-' }}</td>
                    <td class="status-{{ $app->status }}">{{ ucfirst($app->status) }}</td>
                    <td>
                        @if($app->status == 'draft')
                            <a href="{{ route('application.prevform', $app->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('application.delete', $app->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        @else
                            <a href="{{ route('application.view', $app->id) }}" class="btn btn-success">View</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-applications">
            <p>You have no applications yet.</p>
            <a href="{{ route('application.form') }}" class="btn btn-primary">Start Application</a>
        </div>
    @endif
</div>
@endsection
