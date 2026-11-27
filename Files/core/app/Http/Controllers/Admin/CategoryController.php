<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\RequiredConfig;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function checkSlug(Request $request, $id)
    {
        $exists = Category::where('id', '!=', $id)->where('slug', $request->slug)->exists();
        return response([
            'status' => $exists,
        ]);
    }

    public function index()
    {
        $pageTitle  = "All Categories";
        $categories = $this->categoryTree();
        return view('admin.category.form', compact('pageTitle', 'categories'));
    }

    public function store(Request $request, $id = null)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
            'description' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return responseError('validation_error', $validator->errors());
            }

            throw ValidationException::withMessages(['error' => $validator->errors()->all()]);
        }

        $category = $id
            ? Category::find($id)
            : new Category();

        if (!$category) {
            if ($request->ajax()) {
                $notify[] = ['Category not found or has been trashed'];
                return responseError('validation_error', $notify);
            }

            $notify[] = ['error', 'Category not found or has been trashed.'];
            return back()->withNotify($notify);
        }

        if ($request->hasFile('image')) {
            try {
                $category->image = fileUploader(
                    $request->image,
                    getFilePath('category'),
                    getFileSize('category'),
                    $id ? $category->image : null,
                );
            } catch (\Exception $e) {
                $notify[] = ['Something went wrong'];
                return responseError('file_upload', $notify);
            }
        }

        if ($request->hasFile('thumb')) {
            try {
                $category->icon = fileUploader(
                    $request->thumb,
                    getFilePath('categoryThumb'),
                    getFileSize('categoryThumb'),
                    $id ? $category->icon : null,
                );
            } catch (\Exception $e) {
                $notify[] = ['Something went wrong'];
                return responseError('file_upload', $notify);
            }
        }

        $category->parent_id        = $request->parent_id;
        $category->name             = $request->name;
        $category->slug             = str()->slug($request->slug);
        $category->description      = $request->description;
        $category->meta_title       = $request->meta_title;
        $category->meta_description = $request->meta_description;
        $category->meta_keywords    = $request->meta_keywords;
        $category->show_in_navbar   = $request->boolean('show_in_navbar');
        $category->is_top           = $request->boolean('is_top');
        $category->is_popular       = $request->boolean('is_popular');
        $category->save();

        $message = $id ? 'Category updated successfully.' : 'Category created successfully.';

        RequiredConfig::configured('category');

        if ($request->ajax()) {
            $notify[] = [$message];
            $action   = $id ? 'updated' : 'added';
            $data     = [
                'action'     => $action,
                'categoryId' => $category->id,
                'name'       => $category->name,
                'parentId'   => $category->parent_id ?? '#',
            ];
            return responseSuccess('category_saved', $notify, $data);
        }

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function delete(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        if ($request->delete_child) {
            $categories = Category::where('parent_id', $category->id)->get();
            $categories->each(function ($cat) {
                $cat->delete();
            });
        }

        $category->delete();

        $notify[] = ['success', 'Category deleted successfully'];
        return back()->withNotify($notify);
    }

    protected function categoryTree()
    {
        return Category::isParent()
            ->with([
                'allSubcategories' => function ($q) {
                    $q->orderBy('position')->orderBy('name');
                },
            ])
            ->orderBy('position')
            ->orderBy('name')
            ->get();
    }

    public function categoryById($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->image_path = $category->categoryImage();
            $category->thumb_path  = $category->categoryThumb();
            return response()->json(['category' => $category]);
        }
        return response('Category not found', '404');
    }
}
