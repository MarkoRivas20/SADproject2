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
                    <th>Usuario</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($documents as $document)
                    <tr>
                        <td>
                            <div class="flex items-center gap-4">
                                @if (str_contains($document->file->name, '.pdf'))
                                    <i class="fas fa-file-pdf text-danger"></i>
                                @else
                                    @if (str_contains($document->file->name, '.jpg') || str_contains($document->file->name, '.png') || str_contains($document->file->name, '.jpeg'))
                                        <i class="far fa-file-image "></i>
                                    @else
                                        @if (str_contains($document->file->name, '.doc') || str_contains($document->file->name, '.docx'))
                                            <i class="fas fa-file-word text-primary"></i>
                                        @else
                                            @if (str_contains($document->file->name, '.xls') || str_contains($document->file->name, '.xlsx'))
                                                <i class="fas fa-file-excel text-success"></i>
                                            @else
                                                <i class="fas fa-file-archive text-secondary"></i>
                                            @endif
                                        @endif
                                    @endif 
                                @endif

                                @if (str_contains($document->file->name, '.pdf'))
                                    

                                    @if ($document->downloadable)
                                        <a href="{{url('/storage/'.$document->file->url)}}" target="_blank">
                                            {{$document->name}}
                                        </a>
                                    @else
                                        @php
                                            $file_name = explode("/", $document->file->url);
                                        @endphp
                                        <a style="cursor:pointer" class="btn-ver-pdf" 
                                            data-pdf="{{url('/storage/'.$document->file->url)}}"
                                            data-id="{{ $document->id }}"
                                            data-toggle="modal"
                                            data-target="#pdfModal">{{$document->name}}</a>
                                    @endif
                                    
                                @else
                                    <a href="{{url('/storage/'.$document->file->url)}}" target="_blank">
                                        {{$document->name}}
                                    </a>
                                @endif

                            </div>
                        </td>
                        <td>{{$document->created_at}}</td>
                        <td>{{$document->user->name}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document"> 
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Vista del PDF</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span>&times;</span>
                </button>
            </div>

            <div id="pdf-container" style="width: 100%; overflow: auto;display: flex;
    justify-content: center;flex-direction: column;   
    align-items: center;  background-color:rgb(61, 61, 61) !important; padding-top:1rem; padding-bottom:1rem">
    
</div>


            </div>
        </div>
        </div>
    </div>
</div>

