<h1>Customer</h1>

<a href="/customers/create">Add Customer</a>

{{-- Search --}}
<form action="{{ route('customers.index') }}" method="GET" style="margin-top: 10px">
    <input type="text" style="width: 200px;" name="customer_name" placeholder="Search name..." value="{{ request('customer_name') }}">
    <input type="text" style="width: 150px;" name="customer_code" placeholder="Search code..." value="{{ request('customer_code') }}">
    <button type="submit">Search</button>
</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Customer Code</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>City</th>
        <th>Province</th>
        <th>Postal Code</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    @foreach($customers as $customer)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $customer->customer_code }}</td>
        <td>{{ $customer->customer_name }}</td>
        <td>{{ $customer->email }}</td>
        <td>{{ $customer->phone }}</td>
        <td>{{ $customer->address }}</td>
        <td>{{ $customer->city }}</td>
        <td>{{ $customer->province }}</td>
        <td>{{ $customer->postal_code }}</td>
        <td>{{ $customer->status == 1 ? 'Active' : 'Inactive' }}</td>
        <td>
            <a href="{{ route('customers.edit', $customer->id) }}">Edit</a>
            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>