<?php

namespace App\Http\Controllers;

use App\Models\JobRole;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Class JobRoleController
 * Manages job roles associated with job categories.
 */
class JobRoleController extends Controller {
    use AuthorizesRequests;
    
    /**
     * Display a paginated list of job roles.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) {
        $adminId = Auth::guard('admin')->id();
        $search = $request->search;
        $roles = JobRole::with('jobcategory')
            ->where('admin_id', $adminId)
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                      ->orWhere('description', 'like', "%$search%");
                });
            })->orderBy('id', 'desc')->paginate(5);
            
        return view('Admin.job_role', compact('roles'));
    }

    /**
     * Show the form for creating a new job role.
     * 
     * @return \Illuminate\View\View
     */
    public function create() {
        $adminId = Auth::guard('admin')->id();
        $categories = JobCategory::where('admin_id', $adminId)->get();
        return view('Admin.job_role_add', compact('categories'));
    }

    /**
     * Store a newly created job role in storage.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request) {
        $adminId = Auth::guard('admin')->id();
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('job_categories', 'id')->where(function ($query) use ($adminId) {
                    $query->where('admin_id', $adminId);
                }),
            ],
        ]);

        $data['admin_id'] = $adminId;
        JobRole::create($data);
        
        return redirect()->route('admin.job_role')
            ->with('success', 'Role created successfully!');
    }

    /**
     * Show the form for editing the specified job role.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id) {
        $role = JobRole::findOrFail($id);
        $this->authorize('update', $role);
        
        $adminId = Auth::guard('admin')->id();
        $categories = JobCategory::where('admin_id', $adminId)->get();
        
        return view('Admin.job_role_edit', compact('role', 'categories'));
    }

    /**
     * Update the specified job role in storage.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id) {
        $role = JobRole::findOrFail($id);
        $this->authorize('update', $role);
        
        $adminId = Auth::guard('admin')->id();
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'category_id' => [
                'required', 
                'integer',
                Rule::exists('job_categories', 'id')->where(function ($query) use ($adminId) {
                    $query->where('admin_id', $adminId);
                }),
            ],
        ]);

        $role->update($data);
        
        return redirect()->route('admin.job_role')
            ->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified job role from storage.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id) {
        $role = JobRole::findOrFail($id);
        $this->authorize('delete', $role);
        $role->delete();
        
        return redirect()->route('admin.job_role')
            ->with('success', 'Role deleted successfully!');
    }
}
