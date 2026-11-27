<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\RequiredConfig;
use App\Models\Brand;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class BrandController extends Controller {
    public function index() {
        $pageTitle = 'All Brands';
        $brands = Brand::searchable(['name'])->withCount('products as total_product')->orderBy('id', 'desc')->paginate();
        return view('admin.brand.index', compact('pageTitle','brands'));
    }

    public function add($id = 0) {
        if ($id) {
            $brand = Brand::findOrFail($id);
            $pageTitle = 'Update Brand';
        } else {
            $brand = null;
            $pageTitle = 'Add Brand';
        }

        return view('admin.brand.create', compact('pageTitle', 'brand'));
    }

    public function store(Request $request, $id = 0) {
        $imgValidation = $id ? 'nullable' : 'required';
        $request->validate([
            'name' => 'required|string',
            'slug' => 'required|string|unique:brands,slug,' . $id,
            'description' => 'nullable|string',
            'social_title' => 'nullable|string|max:255',
            'social_description' => 'nullable|string|max:255',
            'keywords' => 'nullable|array',
            'keywords.*' => 'string',
            'meta_robots' => 'nullable|string',
            'logo' => [$imgValidation, new FileTypeValidate(['png', 'jpg', 'jpeg'])],
        ]);

        if ($id) {
            $brand = Brand::findOrFail($id);
            $message = 'Brand updated successfully';
        } else {
            $brand = new Brand();

            $message = 'Brand added successfully';
        }

        $brand->slug = $request->slug;
        $brand->name = $request->name;

        if ($request->hasFile('logo')) {
            try {
                $old = $brand->logo ?? null;
                $brand->logo = fileUploader($request->logo, getFilePath('brand'), getFileSize('brand'), $old);
            } catch (\Exception $e) {
                $notify[] = ['error', 'The logo couldn\'t uploaded'];
                return back()->withNotify($notify)->withInput();
            }
        }

        $brand->seo_content = [
            'description' => $request->description,
            'social_title' => $request->social_title,
            'social_description' => $request->social_description,
            'keywords' => $request->keywords,
            'meta_robots' => $request->meta_robots,
        ];

        $brand->save();

        RequiredConfig::configured('brand');

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function changeStatus($id) {
        return Brand::changeStatus($id);
    }

    public function popularSatus($id) {
        return Brand::changeStatus($id, 'is_popular');
    }

    public function checkSlug(Request $request, $id) {
        $exists = Brand::where('id', '!=', $id)->where('slug', $request->slug)->exists();
        return response([
            'status' => $exists,
        ]);
    }
}
