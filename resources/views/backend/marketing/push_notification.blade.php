@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="fs-18 mb-0">{{translate('Push Notification')}}</h3>
            </div>
                <form class="form-horizontal" action="{{ route('push-notification.save') }}" id="push-notification-form" method="POST" enctype="multipart/form-data">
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
                                    <option value="{{ $item->id }}">
                                        {{ $item->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                            </div>
                        </div>
                    @endif
                    <div class="form-group row">
                        <label class="col-sm-2 control-label" for="name">{{translate('Title')}}</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="title" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 control-label" for="name">{{translate('Text')}}</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="text" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2 col-form-label"
                            for="signinSrEmail">{{ translate('Images') }}</label>
                        <div class="col-md-8">
                            <div class="input-group" data-toggle="aizuploader" data-type="image"
                                data-multiple="false">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">
                                        {{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="photos" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" type="submit">{{translate('Send')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
