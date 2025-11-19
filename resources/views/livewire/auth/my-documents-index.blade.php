<div class="card">
    
    <div class="card-header">
        <input wire:model.live="search" class="form-control" placeholder="Ingrese el nombre del documento">
    </div>
    <div class="card-body">
        <table class="table table-stripped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Fecha</th>
                    <th colspan="2"></th>
                </tr>
            </thead>

            <tbody>
                @foreach ($documents as $mydocument)
                    <tr>
                        <td>
                            <div class="flex items-center gap-4">
                                @if (str_contains($mydocument->file->name, '.pdf'))
                                    <i class="fas fa-file-pdf text-danger"></i>
                                @else
                                    @if (str_contains($mydocument->file->name, '.jpg') || str_contains($mydocument->file->name, '.png') || str_contains($mydocument->file->name, '.jpeg'))
                                        <i class="far fa-file-image "></i>
                                    @else
                                        @if (str_contains($mydocument->file->name, '.doc') || str_contains($mydocument->file->name, '.docx'))
                                            <i class="fas fa-file-word text-primary"></i>
                                        @else
                                            @if (str_contains($mydocument->file->name, '.xls') || str_contains($mydocument->file->name, '.xlsx'))
                                                <i class="fas fa-file-excel text-success"></i>
                                            @else
                                                <i class="fas fa-file-archive text-secondary"></i>
                                            @endif
                                        @endif
                                    @endif 
                                @endif
                                <a href="{{url('/storage/'.$mydocument->file->url)}}" target="_blank">
                                    {{$mydocument->name}}
                                </a>
                            </div>
                        </td>
                        <td>{{$mydocument->created_at}}</td>
                        <td width="10px">
                            @can('authenticate.mydocument.edit')
                                <a class="btn btn-warning btn-sm" href="{{route('authenticate.mydocument.edit', [$folder,$mydocument])}}">Editar</a>
                            @endcan
                        </td>
                        <td width="10px">
                            @can('authenticate.mydocument.disable')
                                <a class="btn btn-danger btn-sm" href="{{route('authenticate.mydocument.disable', [$folder,$mydocument])}}">Eliminar</a>
                            @endcan
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
