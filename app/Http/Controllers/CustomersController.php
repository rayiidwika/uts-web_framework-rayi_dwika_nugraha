<?php

namespace App\Http\Controllers;
use App\Models\customers;
use Illuminate\Http\Request;


class CustomersController extends Controller
{
    public function index()
    {
       // allow searching via query params: customer_name and customer_code
       $query = customers::query();

       if (request()->filled('customer_name')) {
           $query->where('customer_name', 'like', '%' . request('customer_name') . '%');
       }

       if (request()->filled('customer_code')) {
           $query->where('customer_code', 'like', '%' . request('customer_code') . '%');
       }

       $customers = $query->get();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'required|unique:customers,customer_code',
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'postal_code' => 'required',
            'status' => 'in:0,1',
        ]);
        
         $customers = customers::create($validated);

         if ($customers) {
             return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
         }

         return back()->withInput()->with('error', 'Failed to create customer.');
    }

    public function edit(customers $customers)
    {
        // $customer is already injected by route-model binding
        return view('customers.edit', compact('customers'));
    }

        public function update(Request $request, customers $customers)
        {
            $validated = $request->validate([
                'customer_code' => 'required|unique:customers,customer_code,' . $customers->id,
                'customer_name' => 'required',
                'email' => 'required|email',
                'phone' => 'required|numeric',
                'address' => 'required',
                'city' => 'required',
                'province' => 'required',
                'postal_code' => 'required|numeric',
                'status' => 'in:0,1',
            ]);
    
            if ($customers->update($validated)) {
                return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
            }
    
            return back()->withInput()->with('error', 'Failed to update customer.');
        }

        public function destroy(customers $customers)
        {
            if ($customers->delete()) {
                return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
            }

            return back()->with('error', 'Failed to delete customer.');
        }
}
