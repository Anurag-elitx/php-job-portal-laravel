<?php

namespace App\Http\Controllers;

use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

/**
 * Class JobCategoryController
 * Handles the management of job categories by administrators.
 */
class JobCategoryController extends Controller {
    use AuthorizesRequests;

    /**
     * Display a listing of job categories.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) {
        $search = $request->search;
        $categories = JobCategory::where('admin_id', Auth::guard('admin')->id())
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                      ->orWhere('description', 'like', "%$search%");
                });
            })->orderBy('id', 'desc')->paginate(5);
        
        return view('Admin.job_category', compact('categories'));
    }

    /**
     * Store a newly created job category in storage.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'category_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['admin_id'] = Auth::guard('admin')->id();
        
        if ($request->hasFile('category_image')) {
            $path = $request->file('category_image')->store('categories', 'public');
            $data['category_image'] = $path;
        }

        JobCategory::create($data);
        
        return redirect()->route('admin.job_category')
            ->with('success', 'Category created successfully!');
    }

    /**
     * Show the form for editing the specified job category.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id) {
        $category = JobCategory::findOrFail($id);
        $this->authorize('update', $category);
        
        return view('Admin.job_category_edit', compact('category'));
    }

    /**
     * Update the specified job category in storage.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id) {
        $category = JobCategory::findOrFail($id);
        $this->authorize('update', $category);
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'category_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('category_image')) {
            if ($category->category_image) {
                Storage::disk('public')->delete($category->category_image);
            }
            $path = $request->file('category_image')->store('categories', 'public');
            $data['category_image'] = $path;
        }

        $category->update($data);
        
        return redirect()->route('admin.job_category')
            ->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified job category from storage.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id) {
        $category = JobCategory::findOrFail($id);
        $this->authorize('delete', $category);
        
        if ($category->category_image) {
            Storage::disk('public')->delete($category->category_image);
        }
        
        $category->delete();
        
        return redirect()->route('admin.job_category')
            ->with('success', 'Category deleted successfully!');
    }
}
