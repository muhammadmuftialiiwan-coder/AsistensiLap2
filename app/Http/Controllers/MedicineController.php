<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index() { return response()->json(Medicine::with('supplier')->get(), 200); }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'price' => 'required|integer', 'stock' => 'required|integer', 'supplier_id' => 'required|exists:suppliers,id']);
        return response()->json(Medicine::create($request->all()), 201);
    }

    public function show(Medicine $medicine) { return response()->json($medicine->load('supplier'), 200); }

    public function update(Request $request, Medicine $medicine)
    {
        $medicine->update($request->all());
        return response()->json($medicine, 200);
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return response()->json(['message' => 'Medicine deleted'], 200);
    }
}