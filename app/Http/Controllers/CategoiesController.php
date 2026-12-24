<?php

namespace App\Http\Controllers;
use App\Http\Requests\Categoies;
use Illuminate\Http\Request;
use App\Models\Categories;
use GrahamCampbell\ResultType\Success;
use Illuminate\Support\Str;
use PHPUnit\Runner\Baseline\Issue;

class CategoiesController extends Controller
{
    public function index(Request $request){
        $categories = Categories::all();
        return response([
            "categories"=> $categories,
            "success" => 'Lấy thành công', 
        ]);
    }
    public function post(Request $request){
        $data = $request->validate([
            "name"=>"required|string|max:255",
            "image"=> "nullable|string",
            "parent_id"=> "nullable|exists:categories,id",
            "is_active"=> "boolean",
        ]);
       $data["slug"] =  $data["slug"] ?? Str::slug($data["name"]);
       $data["is_activate"] = $data["is_activate"] ?? true;
       Categories::create($data);
       return response([
            "success"=> true,
       ]);
    }
    public function put(Request $request, string $id){
        $data = $request->validate([
            "name"=> "required|string|max:255",
            "image"=> "nullable|string",
            "patent_id"=> "nullable|exists:categories,id",
            "is_active"=> "nullable|boolean",
            ]);
        $data["slug"] = Str::slug($data["name"]); 
        $data["is_active"] = $request-> boolean('is_active', true); 
        $category = Categories::findOrFail($id);
        $category->update($data);
        return redirect()->back()->with("success","Cập nhật danh mục thành công");

    }
    public function delete(string $id){
        Categories::findOrFail($id)->delete();
        return response([
            "success"=> true,
        ]);
    }
}