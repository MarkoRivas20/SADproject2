@extends('adminlte::page')

@section('title', 'SAD - Créditos')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Mis Carpetas</h1>
        @can('authenticate.mydocument.create')
            
        <a class="btn btn-secondary btn-sm mr-4" href="{{route('authenticate.folder.create')}}">Añadir Carpeta</a>
        @endcan
        
    </div>
@stop

@section('content')
    @if (session('info'))
        <div class="alert alert-success">
            <strong>{{session('info')}}</strong>
        </div>
    @endif
    <div class="card">
    
        <div class="card-body">
            <table class="table table-stripped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th colspan="3"></th>
                    </tr>
                </thead>
    
                <tbody>
                    @foreach ($folders as $folder)
                        <tr>
                            <td>
                                {{$folder->name}}
                            </td>
                            <td width="10px">
                                @can('authenticate.mydocument.index')
                                    <a class="btn btn-primary btn-sm" href="{{route('authenticate.mydocument.index', $folder)}}">Documentos</a>
                                @endcan
                            </td>
                            <td width="10px">
                                @can('authenticate.folder.edit')
                                    <a class="btn btn-warning btn-sm" href="{{route('authenticate.folder.edit', $folder)}}">Editar</a>
                                @endcan
                            </td>
                            <td width="10px">
                                @can('authenticate.folder.disable')
                                    <a class="btn btn-danger btn-sm" href="{{route('authenticate.folder.disable', $folder)}}">Eliminar</a>
                                @endcan
                            </td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@stop
