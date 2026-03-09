<h1>Edit Customer</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 1rem;">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('customers.update', $customers->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div style="margin-bottom:0.5rem;">
        <label for="customer_code">Customer Code:</label><br>
        <input type="text" name="customer_code" id="customer_code" value="{{ old('customer_code', $customers->customer_code) }}" required style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="customer_name">Customer Name:</label><br>
        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', $customers->customer_name) }}" required style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="email">Email:</label><br>
        <input type="email" name="email" id="email" value="{{ old('email', $customers->email) }}" style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="phone">Phone:</label><br>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $customers->phone) }}" style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="address">Address:</label><br>
        <textarea name="address" id="address" style="width:400px; height:80px;">{{ old('address', $customers->address) }}</textarea>
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="city">City:</label><br>
        <input type="text" name="city" id="city" value="{{ old('city', $customers->city) }}" style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="province">Province:</label><br>
        <input type="text" name="province" id="province" value="{{ old('province', $customers->province) }}" style="width:300px;">
    </div>

    <div style="margin-bottom:0.5rem;">
        <label for="postal_code">Postal Code:</label><br>
        <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $customers->postal_code) }}" style="width:200px;">
    </div>

    <div style="margin-bottom:0.75rem;">
        <label for="status">Status:</label><br>
        <select name="status" id="status" style="width:200px;">
            <option value="1" {{ old('status', $customers->status) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $customers->status) == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <div>
        <button type="submit">Update</button>
        <a href="{{ route('customers.index') }}" style="margin-left:1rem;">Batal</a>
    </div>
</form>