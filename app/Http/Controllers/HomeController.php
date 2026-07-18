<?php

namespace App\Http\Controllers;

use App\Models\Experiment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query = Experiment::orderBy('category')->orderBy('name');

        if ($category) {
            $query->where('category', $category);
        }

        $experiments = $query->get();
        $categories = Experiment::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('home', compact('experiments', 'categories', 'category'));
    }
}
