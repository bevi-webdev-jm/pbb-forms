@extends('layouts.app')

{{-- Customize layout sections --}}
@section('subtitle', __('adminlte::org-structures.org_structure_details'))
@section('content_header_title', __('adminlte::org-structures.org_structures'))
@section('content_header_subtitle', __('adminlte::org-structures.org_structure_details'))

{{-- Content body: main page content --}}
@section('content_body')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Organizational Chart</h3>
            </div>
            <div class="card-body">
                <div id="chart-container"></div>
            </div>
        </div>
    </div>
</div>
@stop

{{-- Push extra CSS --}}
@push('css')
    <link rel="stylesheet" href="{{asset('/vendor/orgchart/src/css/jquery.orgchart.css')}}">
    <style>
        #chart-container {
            position: relative;
            height: 420px;
            border: 1px solid #aaa;
            margin: 0.5rem;
            overflow: auto;
            text-align: center;
        }
        #chart-container .title {
            width: 100% !important;
            min-width: 160px;
        }
        #chart-container .content {
            width: 100% !important;
            min-width: 160px;
        }
    </style>
@endpush

{{-- Push extra scripts --}}
@push('js')
    <script src="{{asset('/vendor/orgchart/src/js/jquery.orgchart.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        $(function() {
            var datasource = {
                'id': 'rootNode', // It's a optional property which will be used as id attribute of node
                // and data-parent attribute, which contains the id of the parent node
                'collapsed': false, // By default, the children nodes of current node is hidden.
                'className': 'top-level', // It's a optional property which will be used as className attribute of node.
                'nodeTitlePro': 'Lao Lao',
                'nodeContentPro': 'general manager',
                'relationship': '001', // Note: when you activate ondemand loading nodes feature,
                // you should use json datsource (local or remote) and set this property.
                // This property implies that whether this node has parent node, siblings nodes or children nodes.
                // relationshipValue is a string composed of three "0/1" identifier.
                // First character stands for wether current node has parent node;
                // Scond character stands for wether current node has siblings nodes;
                // Third character stands for wether current node has children node.
                'children': [ // The property stands for nested nodes.
                    { 'nodeTitlePro': 'Bo Miao', 'nodeContentPro': 'department manager', 'relationship': '110' },
                    { 'nodeTitlePro': 'Su Miao', 'nodeContentPro': 'department manager', 'relationship': '111',
                        'children': [
                            { 'nodeTitlePro': 'Tie Hua', 'nodeContentPro': 'senior engineer', 'relationship': '110' },
                            { 'nodeTitlePro': 'Hei Hei', 'nodeContentPro': 'senior engineer', 'relationship': '110' }
                        ]
                    },
                    { 'nodeTitlePro': 'Yu Jie', 'nodeContentPro': 'department manager', 'relationship': '110' }
                ],
            };

            $('#chart-container').orgchart({
                'data' : datasource,
                'depth': 2,
                'nodeTitle': 'name',
                'nodeContent': 'title',
                'exportButton': true,
                'exportFileExtension': 'pdf',
                'exportFilename': 'OrgChart',
                'pan': true,
                'zoom': true
            });
        });
    </script>
@endpush