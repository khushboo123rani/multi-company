<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['companies' => $request->user()->companies]);
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = $request->user()->companies()->create($request->validated());

        if (!$request->user()->active_company_id) {
            $request->user()->update(['active_company_id' => $company->id]);
        }

        return response()->json(['company' => $company], 201);
    }

    public function show(Request $request, Company $company)
    {
        $this->authorizeCompany($request->user(), $company);
        return response()->json(['company' => $company]);
    }
   
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $this->authorizeCompany($request->user(), $company);

        $company->update($request->validated());

        return response()->json([
            'message' => 'Company updated successfully',
            'company' => $company
        ]);
    }


    public function destroy(Request $request, Company $company)
    {
        $this->authorizeCompany($request->user(), $company);
        $company->delete();

        if ($request->user()->active_company_id === $company->id) {
            $request->user()->update(['active_company_id' => null]);
        }

        return response()->json(['message' => 'Company deleted']);
    }

//     public function destroy(Request $request, Company $company)
// {
//     $this->authorizeCompany($request->user(), $company);

//     $company->forceDelete();
//     if ($request->user()->active_company_id === $company->id) {
//         $request->user()->update(['active_company_id' => null]);
//     }

//     return response()->json(['message' => 'Company deleted successfully']);
// }


   private function authorizeCompany($user, Company $company)
{
    if ($company->user_id !== $user->id) {
        abort(403, 'Unauthorized');
    }
}


  

}
