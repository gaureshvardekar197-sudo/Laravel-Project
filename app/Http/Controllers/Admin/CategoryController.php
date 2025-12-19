<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category as ModelsCategory;
use App\Models\Category;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;

class CategoryController extends Controller
{
    public function app()
    {
        return view('admin.category.app');
    }
    public function index()
    {
        $category = Category::all();
        return view('admin.category.index', compact('category'));
    }

    public function add()
    {
        return view('admin.category.add');
    }
    //  public function edit($id)
    // {
    //     $category = category::find($id);
    //     return view('admin.category.edit', compact('category'));
    // }
    public function edit($id)
{
    $category = Category::find($id);

    if (!$category) {
        return redirect()->back()->with('error', 'Category not found');
    }

    return view('Admin.category.edit', compact('category'));
}
public function destroy($id)
{
    $category = Category::findOrFail($id);

    $path = 'assets/uploads/category/' . $category->image;
    if (File::exists($path)) {
        File::delete($path);
    }

    $category->delete();

    return redirect()->back()->with('status', 'Category deleted successfully');
}

    public function insert(Request $request)
    {
        $category = new Category();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('assets/uploads/category/', $filename);
            $category->image = $filename;
        }

        $category->name = $request->input('name');
        $category->slug = $request->input('slug');
        $category->description = $request->input('description');
        $category->status = $request->input('status') == TRUE ? '1' : '0';
        $category->popular = $request->input('popular') == TRUE ? '1' : '0';
        $category->meta_title = $request->input('meta_title');
        $category->meta_keywords = $request->input('meta_keywords');
        $category->meta_descrip = $request->input('meta_descrip');
        // $category->image = $request->input('image');
        $category->save();

        return redirect('/categories')->with('status', "Category Added successfully");
    }
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if($request->hasFile('image'))
        {
            $path = 'assets/uploads/category/'.$category->image;
            if(File::exists($path))
            {
                File::delete($path);
            }
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move('assets/uploads/category/', $filename);
            $category->image = $filename;
        }
        $category->name = $request->input('name');
        $category->slug = $request->input('slug');
        $category->description = $request->input('description');
        $category->status = $request->input('status') == TRUE ? '1' : '0';
        $category->popular = $request->input('popular') == TRUE ? '1' : '0';
        $category->meta_title = $request->input('meta_title');
        $category->meta_keywords = $request->input('meta_keywords');
        $category->meta_descrip = $request->input('meta_descrip');
        $category->update();
        return redirect('categories')->with('status',"Category Updated Successfully");
    }
}
