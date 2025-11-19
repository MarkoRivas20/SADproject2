<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:authenticate.folder.index')->only('index');
        $this->middleware('can:authenticate.folder.create')->only('create');
        $this->middleware('can:authenticate.folder.store')->only('store');
        $this->middleware('can:authenticate.folder.edit')->only('edit');
        $this->middleware('can:authenticate.folder.update')->only('update');
        $this->middleware('can:authenticate.folder.disable')->only('disable');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $folders = Folder::where('user_id',auth()->id())->where('status',true)->paginate();
        return view('authenticate.folder.index', compact('folders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('authenticate.folder.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $folder = new Folder();
        $folder->name =$request->name;
        $folder->user_id = auth()->id();
        $folder->save();

        $folder->audit()->create([
            'user_id' => auth()->id(),
            'process' => "CREATE"
        ]);

        return redirect()->route('authenticate.folder.index')->with('info','La carpeta se creó con éxito');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Folder $folder)
    {
        if ($folder->user_id != auth()->id()) {
            return abort(403);
        }
        return view('authenticate.folder.edit', compact('folder'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Folder $folder)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $folder->update($request->all());

        $folder->audit()->create([
            'user_id' => auth()->id(),
            'process' => "UPDATE"
        ]);

        return redirect()->route('authenticate.folder.index')->with('info','La carpeta se actualizó con éxito');
    }

    public function disable(Folder $folder)
    {
        $folder->status = false;
        $folder->update();

        $folder->audit()->create([
            'user_id' => auth()->id(),
            'process' => "DELETE"
        ]);

        return redirect()->route('authenticate.folder.index')->with('info','La carpeta se eliminó con éxito');
    }
}
