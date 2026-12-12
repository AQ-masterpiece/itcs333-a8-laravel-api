<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Validation rules shared by store() and update().
    private const RULES = [
        'name'  => ['required', 'string', 'max:255'],
        'price' => ['required', 'numeric', 'min:0'],
        'stock' => ['sometimes', 'integer', 'min:0'],
    ];

    // GET /api/items → 200 {"data": [...]}
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::all()], 200);
    }

    // POST /api/items → 201 created, or 422 if validation fails
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(self::RULES);   // throws → 422 JSON automatically
        $item = Item::create($validated);

        return response()->json(['data' => $item], 201);
    }

    // GET /api/items/{id} → 200, or 404
    public function show(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);                   // throws → 404 JSON automatically

        return response()->json(['data' => $item], 200);
    }

    // PUT /api/items/{id} → 200, or 404 / 422
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);                   // check it exists first (404 before 422)
        $validated = $request->validate(self::RULES);
        $item->update($validated);

        return response()->json(['data' => $item], 200);
    }

    // DELETE /api/items/{id} → 200, or 404
    public function destroy(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted'], 200);
    }
}