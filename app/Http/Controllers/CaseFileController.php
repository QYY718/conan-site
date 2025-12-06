<?php
namespace App\Http\Controllers;

use App\Models\CaseFile;

class CaseFileController extends Controller
{
    public function index()
    {
        $cases = CaseFile::all();
        return view('cases.index', compact('cases'));
    }

    public function show(CaseFile $caseFile)
    {
        return view('cases.show', compact('caseFile'));
    }
}