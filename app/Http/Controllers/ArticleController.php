<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticlePaginationRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    //
    public function index(ArticlePaginationRequest  $request)
    {
        $perPage = $request->input('per_page', 10);
        $articles = Article::latest('date_publication')->paginate($perPage);

        return response()->json($articles);
    }
}
