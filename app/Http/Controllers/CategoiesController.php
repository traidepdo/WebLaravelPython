<?php

namespace App\Http\Controllers;
use App\Http\Requests\Categoies;
use Illuminate\Http\Request;
use App\Models\Categories;
use GrahamCampbell\ResultType\Success;
use Illuminate\Support\Str;
use PHPUnit\Runner\Baseline\Issue;
use Illuminate\Support\Facades\Storage;

class CategoiesController extends Controller
{
    public function index(Request $request){
        $categories = Categories::all();
        return response([
            "categories"=> $categories,
            "success" => 'Lấy thành công', 
        ]);
    }
    public function post(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'parent_id' => 'nullable|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);

        $data['slug'] = !empty($data['slug'])
            ? Str::slug($data['slug'])
            : Str::slug($data['name']);

        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category = Categories::create($data);

        return response()->json([
            'success' => true,
            'data'    => $category,
        ], 201);
    }


    public function put(Request $request, string$id)
    {
        $category = Categories::findOrFail($id);

        $data =$request->validate([
            'name'      => 'required|string|max:255',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $id,
            'is_active' => 'nullable|boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] =$request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] =$request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật danh mục thành công',
                'data'    => $category,
            ]);
        }

        return redirect()->back()->with('success', 'Cập nhật danh mục thành công');
    }



    public function delete(string $id){
        Categories::findOrFail($id)->delete();
        return response([
            "success"=> true,
        ]);
    }
}