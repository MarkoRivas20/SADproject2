@extends('adminlte::page')

@section('title', 'SAD - Créditos')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Documentos</h1>
        @can('authenticate.document.create')
            
        <a class="btn btn-secondary btn-sm mr-4" href="{{route('authenticate.document.create')}}">Añadir documento</a>
        @endcan
        
    </div>
@stop

@section('content')
    @if (session('info'))
        <div class="alert alert-success">
            <strong>{{session('info')}}</strong>
        </div>
    @endif
    @livewire('auth.documents-index')

@stop


@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
    // PDF.js worker desde CDN
    pdfjsLib.GlobalWorkerOptions.workerSrc = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

    // URL DEL PDF (NO USAR DOWNLOAD()

    $('#pdfModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var filename = button.data('pdf');
        var documentId = button.data('id');
        var pdfUrl = filename+"#toolbar=0"; 

        $("#pdf-container").html("");
        
        $.ajax({
        url: "{{ route('authenticate.document.createAudit') }}",
        type: "POST",
        data: {
            id: documentId,
            _token: "{{ csrf_token() }}"
        },
        success: function (response) {
            const loadingTask = pdfjsLib.getDocument(pdfUrl);
            loadingTask.promise.then(function(pdf) {
        
                const totalPages = pdf.numPages;

                for (let pageNum = 1; pageNum <= totalPages; pageNum++){

                    pdf.getPage(pageNum).then(function(page) {
            
                        const scale = 1.3;
                        const viewport = page.getViewport({ scale: scale });
            
                        const canvas = document.createElement('canvas');
                        canvas.classList.add("pdf-page-canvas");
                        const context = canvas.getContext('2d');
            
                        canvas.width = viewport.width;
                        canvas.height = viewport.height;

                        document.getElementById("pdf-container").appendChild(canvas);
            
                        const renderContext = {
                            canvasContext: context,
                            viewport: viewport
                        };
            
                        page.render(renderContext);
                    });
                }
                
            });
            
        },
        error: function (xhr) {
            alert("Error al cargar el documento");
            console.log(xhr.responseText);
        }
        });

    });

    document.addEventListener("DOMContentLoaded", function () {
        const canvas = document.getElementById("pdf-container");
        canvas.addEventListener("contextmenu", function (e) {
            e.preventDefault();
        });
    });
    
</script>
@stop
