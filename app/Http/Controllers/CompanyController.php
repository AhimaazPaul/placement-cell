<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    // VIEW ALL COMPANIES
    public function index()
    {
        $companies = Company::latest()->paginate(10);

        return view('admin.companies.index', compact('companies'));
    }

    // SHOW CREATE PAGE
    public function create()
    {
        return view('admin.companies.create');
    }

    // STORE COMPANY
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
        ]);

        Company::create([
            'name' => $request->name,
            'location' => $request->location,
            'website' => $request->website,
        ]);

        return redirect('/admin/companies')
            ->with('success', 'Company added successfully!');
    }

    // SHOW EDIT PAGE
    public function edit($id)
    {
        $company = Company::findOrFail($id);

        return view('admin.companies.edit', compact('company'));
    }

    // UPDATE COMPANY
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
        ]);

        $company = Company::findOrFail($id);

        $company->update([
            'name' => $request->name,
            'location' => $request->location,
            'website' => $request->website,
        ]);

        return redirect('/admin/companies')
            ->with('success', 'Company updated successfully!');
    }

    // DELETE COMPANY
    public function destroy($id)
    {
        $company = Company::findOrFail($id);

        $company->delete();

        return redirect('/admin/companies')
            ->with('success', 'Company deleted successfully!');
    }
}