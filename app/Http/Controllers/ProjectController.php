<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories=\App\Models\Category::all();
        return view('projects.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required',
            'link'=>'nullable|url',
            'category_id'=>'required|exists:categories,id'
        ]);
        $request->user()->projects()->create([
            'title'=>$request->title,
            'description'=>$request->description,
            'link'=>$request->link,
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('dashboard')->with('status','Projet ajoute avec succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $categories=\App\Models\Category::all();
        return view('projects.edit',compact('project','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'link'=>'nullable|url',
            'category_id'=>'required|exists:categories,id'
        ]);
        $project->update([
            'title'=>$request->title,
            'description'=>$request->description,
            'link'=>$request->link,
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('dashboard')->with('status','Projet mis a jour!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if($project->user_id!==auth()->id()){
            abort(403);
        }
        $project->delete();
        return redirect()->route('dashboard')->with('status','Project supprime');
    }
}
