@extends('adminlte::page')

@section('title', 'SAD - Créditos')

@section('content_header')
    <h1>Editar carpeta</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">
        {!! Form::model($folder, ['route' => ['authenticate.folder.update', $folder], 'method' => 'put']) !!}

        <div class="form-group">
            {!! Form::label('name', 'Nombre') !!}
            {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el nombre de la carpeta']) !!}
            @error('name')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

            @can('authenticate.folder.update')
                
            {!! Form::submit('Actualizar carpeta', ['class' => 'btn btn-primary mt-4']) !!}
            @endcan

        {!! Form::close() !!}
    </div>
</div>
    
@stop