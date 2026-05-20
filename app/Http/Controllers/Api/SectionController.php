<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\SectionTranslation;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::with(['patients', 'doctors'])->get();
        return response($sections);

    }
    public function show()
    {
        return "show vue of section";
    }
}
