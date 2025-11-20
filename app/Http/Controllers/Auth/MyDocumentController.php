<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Folder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MyDocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:authenticate.mydocument.index')->only('index');
        $this->middleware('can:authenticate.mydocument.create')->only('create');
        $this->middleware('can:authenticate.mydocument.store')->only('store');
        $this->middleware('can:authenticate.mydocument.disable')->only('disable');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Folder $folder)
    {
        if ($folder->user_id != auth()->id()) {
            return abort(403);
        }
        return view('authenticate.mydocument.index', compact('folder'));
    }

    public function create(Folder $folder)
    {
        $users = User::all();
        return view('authenticate.mydocument.create', compact('users', 'folder'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document'=>"required|file|mimes:jpeg,png,jpg,pdf,doc,docx,xls,xlsx|max:12288",
            'document.*'=>"required|file|mimes:jpeg,png,jpg,pdf,doc,docx,xls,xlsx|max:12288",
            'name' => "required"
        ],[
            'required' => 'El campo es obligatorio.',
            'mimes' => 'Deben ser solo archivos con formato: jpeg, png, jpg, pdf, doc, docx, xls, xlsx.',
            'max' => 'El archivo debe pesar 12MB como máximo.'
	]);

        if ($request->hasFile('document')) {
            //$document = Document::create($request->all());

            $document = new Document();
            $document->name =$request->name;
            $document->user_id = auth()->id();
            $document->folder_id = $request->folder_id;

            if ($request->downloadable) {
                $document->downloadable = true;
            }else{
                $document->downloadable = false;
            }

            $document->save();

            $url = Storage::put('/documents', $request->file('document'));

            $file = $document->file()->create([
                'name' => $request->file('document')->getClientOriginalName(),
                'url' => $url
            ]);

            $document->audit()->create([
                'user_id' => auth()->id(),
                'process' => "CREATE"
            ]);

            $document->users()->sync($request->users);

        }

        
        return redirect()->route('authenticate.mydocument.index', $request->folder_id)->with('info','el documento se agregó con éxito');
    }

    public function edit(Folder $folder, Document $mydocument)
    {
        if ($folder->user_id != auth()->id()) {
            return abort(403);
        }else if($mydocument->user_id != auth()->id()){
            return abort(403);
        }else if($mydocument->folder_id != $folder->id){
            return abort(403);
        }

        $users = User::all();
        $folders = Folder::where('status', true)->where('user_id',auth()->id())->pluck('name', 'id');
        return view('authenticate.mydocument.edit', compact('mydocument','users','folder','folders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $mydocument)
    {
        $request->validate([
            'folder_id' => "required"
        ],[
            'required' => 'El campo es obligatorio.',
	    ]);
        $mydocument->folder_id = $request->folder_id;

        if ($request->downloadable!=null) {
            $mydocument->downloadable = true;
        }else{
            $mydocument->downloadable = false;
        }

        $mydocument->update();

        $mydocument->users()->sync($request->users);
        
        return redirect()->route('authenticate.mydocument.index', $request->folder_id)->with('info','El documento se actualizó con éxito');
    }


    public function disable(Folder $folder, Document $mydocument)
    {
        $mydocument->status = false;
        $mydocument->update();

        $mydocument->audit()->create([
            'user_id' => auth()->id(),
            'process' => "DELETE"
        ]);

        return redirect()->route('authenticate.mydocument.index', $folder)->with('info','El Documento se eliminó con éxito');
    }
}
