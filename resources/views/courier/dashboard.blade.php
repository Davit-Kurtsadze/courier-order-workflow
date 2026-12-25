@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">კურიერის პანელი</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>რესტორანი</th>
                <th>მისამართი</th>
                <th>სტატუსი</th>
                <th>მოქმედება</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order) 
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->restaurant->name ?? 'უცნობია' }}</td>
                <td>{{ $order->restaurant->address ?? 'მისამართი არ არის' }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $order->status_id == 1 ? 'მიმდინარე' : 'დასრულებული' }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('courier.pdf', $order->id) }}" class="btn btn-danger btn-sm">
                            PDF ინვოისი
                        </a>

                        <form action="{{ route('courier.upload', $order->id) }}" method="POST" enctype="multipart/form-data" class="d-inline">
                            @csrf
                            <input type="file" name="report_file" class="form-control form-control-sm d-inline w-auto" required>
                            <button type="submit" class="btn btn-success btn-sm">ატვირთვა</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection