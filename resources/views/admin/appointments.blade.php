@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@section('content')

<div class="table-responsive admin-card" >
    <h3 class="mb-4">Appointments</h3>
    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Service</th>
                <th>Date</th>
                <th>Notes</th>
                <th>Status</th>
                <!-- <th>Action</th> -->
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $a)
            <tr>
                <td>{{ $a->name }}</td>
                <td>{{ $a->email }}</td>
                <td>{{ $a->phone }}</td>
                <td>{{ $a->service }}</td>
                <!-- <td>
                    <span class="badge bg-primary">
                        {{ $a->service }}
                    </span>
                </td> -->
                <td>{{ $a->date }}</td>
                <td style="max-width: 250px;">
                      {{ $a->notes ? Str::limit($a->notes, 50, '...') : '—' }}
                </td>
                <td>
                    <!-- STATUS DROPDOWN -->
                    <form method="POST" 
                        action="{{ route('appointments.status', $a->id) }}">
                        @csrf
                        @method('PUT')

                        <select name="status"
                            class="form-select form-select-sm"
                            onchange="this.form.submit()">

                            <option value="Pending" {{ $a->status=='Pending'?'selected':'' }}>
                              Pending 
                            </option>

                            <option value="Confirmed" {{ $a->status=='Confirmed'?'selected':'' }}>
                                Confirmed
                            </option>

                            <option value="Completed" {{ $a->status=='Completed'?'selected':'' }}>
                                Completed
                             </option>

                            <option value="Cancelled" {{ $a->status=='Cancelled'?'selected':'' }}>
                                Cancelled
                            </option>

                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection