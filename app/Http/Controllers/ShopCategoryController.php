<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopCategory;
use Illuminate\Http\Request;

class ShopCategoryController extends Controller
{
    public function index()
    {
        $categories = ShopCategory::with('shops')->where('branch_id', auth()->user()->branch->id)->get();
        return view('backend.sellers.shop_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('backend.sellers.shop_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|image',
        ]);

        if (ShopCategory::create($request->all())) {
            flash(translate('Shop Group has been inserted successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }
        return redirect()->route('shop_categories.index');
    }

    public function show($slug)
    {
        // dd("sdf");
        $shops = Shop::where('shop_category_id', $slug)->get();
        return view('frontend.shop_listing', compact('shops'));
    }

    public function edit(ShopCategory $shopCategory)
    {
        return view('backend.sellers.shop_categories.edit', compact('shopCategory'));
    }

    public function update(Request $request, ShopCategory $shopCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|image',
        ]);

        if ($shopCategory->update($request->all())) {
            flash(translate('Shop Group has been updated successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }
        return redirect()->route('shop_categories.index');
    }

    public function destroy($id)
    {
        $category = ShopCategory::findOrFail($id);
        if ($category->delete()) {
            flash(translate('Shop Group has been deleted successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }
        return redirect()->route('shop_categories.index');
    }
}
