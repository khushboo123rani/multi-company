<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class ActiveCompanyController extends Controller
{
    public function setActive(Request $request)
    {
        $request->validate(['company_id' => 'required|integer']);

        $company = Company::where('id', $request->company_id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $request->user()->update(['active_company_id' => $company->id]);

        return response()->json(['active_company' => $company]);
    }

    public function getActive(Request $request)
    {
        return response()->json(['active_company' => $request->user()->activeCompany]);
    }
}
