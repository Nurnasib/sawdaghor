@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="fs-18 mb-0">{{translate('Customer App Text')}}</h3>
            </div>
            @if($branch)
                <form class="form-horizontal" action="{{ route('business-text.save') }}" id="business-text-form" method="POST" enctype="multipart/form-data">
                @else
                <form class="form-horizontal" action="{{ route('business-text') }}" id="business-text-form" method="GET">
            @endif 
            	@csrf
                <div class="card-body">
                    @if(auth()->user()->user_type == 'admin')
                        <div class="form-group row">
                            <label class="col-md-2 col-from-label">{{translate('Branch')}} <span class="text-danger">*</span></label>
                            <div class="col-md-10">
                            @php
                                $branches = \App\Models\Branch::whereHas('user', function($query){ 
                                    $query->where('banned', 0);
                                })->get();
                            @endphp
                            <select class="form-control aiz-selectpicker" data-live-search="true" id="branch_id" name="branch_id"
                                onchange="changeBranch(this.value);">
                                <option value="">{{ translate('Select Branch') }}</option>
                                @foreach ($branches as $item)
                                    @if($branch)
                                        <option value="{{ $item->id }}" {{($branch->id === $item->id) ? 'selected' : ''}}>
                                    @else
                                        <option value="{{ $item->id }}">
                                    @endif 
                                    
                                
                                        {{ $item->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                            </div>
                        </div>
                    @endif
                    <div class="form-group row">
                        <label class="col-sm-2 control-label" for="name">{{translate('Text')}}</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="content" required>{{$branch->business_text ?? ''}}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" type="submit">{{translate('Save')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')

<script type="text/javascript">
    function changeBranch(branch_id) {
        if(branch_id){
            $('#business-text-form').attr('action',"{{ route('business-text') }}").attr('method',"GET")
            $('#business-text-form').submit();
        }
    }
</script>

@endsection
