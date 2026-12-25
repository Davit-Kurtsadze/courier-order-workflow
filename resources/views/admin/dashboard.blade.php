@extends('layouts.app')

@section('content')
<div class="container">
    <h2>ადმინისტრირების პანელი</h2>
    <div class="card p-4">
        <h4>ახალი რესტორნის დამატება</h4>
        <form action="{{ route('admin.restaurant.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>სახელი</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>მისამართი</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>წესების ფაილი (.txt)</label>
                <input type="file" name="rules_file" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">შენახვა</button>
        </form>
    </div>
</div>
@foreach($orders as $order)
    <tr>
        <td>{{ $order->id }}</td>
        <td>
            <a href="{{ route('courier.pdf', $order->id) }}" class="btn btn-danger btn-sm">
                PDF ჩამოტვირთვა
            </a>
            
            </td>
    </tr>
@endforeach
@endsection