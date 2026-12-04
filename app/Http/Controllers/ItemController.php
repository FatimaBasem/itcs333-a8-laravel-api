<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
   
    public function index(): JsonResponse
    {
        return response()->json(["data" => Item::all()], 200);
    }

    
    public function store(Request $request): JsonResponse
    {
      
        $data = $request->validate([
            "name"  => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "stock" => "nullable|integer|min:0",
        ]);

        $data["stock"] = $data["stock"] ?? 0;

        $item = Item::create($data);

        return response()->json(["data" => $item], 201);
    }


    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(["message" => "Item not found"], 404);
        }

        return response()->json(["data" => $item], 200);
    }

    
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(["message" => "Item not found"], 404);
        }

        $data = $request->validate([
            "name"  => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "stock" => "nullable|integer|min:0",
        ]);

        $item->update($data);

        return response()->json(["data" => $item->fresh()], 200);
    }


    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json(["message" => "Item not found"], 404);
        }

        $item->delete();

        return response()->json(["message" => "Item deleted"], 200);
    }
}