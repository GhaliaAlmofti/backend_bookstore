<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Subcategory::query();

        // This is for your React frontend: /api/admin/subcategories?category_id=1
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return response()->json($query->with('category')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $subcategory = Subcategory::create($data);
        return response()->json($subcategory, 201);
    }

    public function destroy(Subcategory $subcategory)
    {
        if ($subcategory->books()->count() > 0) {
            return response()->json(['error' => 'Remove books from this subcategory first'], 422);
        }
        $subcategory->delete();
        return response()->json(['message' => 'Subcategory deleted']);
    }
}
