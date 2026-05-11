<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() { return response()->json(Supplier::all(), 200); }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'address' => 'required', 'phone' => 'required']);
        return response()->json(Supplier::create($request->all()), 201);
    }

    public function show(Supplier $supplier) { return response()->json($supplier->load('medicines'), 200); }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->all());
        return response()->json($supplier, 200);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->json(['message' => 'Supplier deleted'], 200);
    }
}