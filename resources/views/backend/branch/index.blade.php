@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="row align-items-center">
		<div class="col-md-6">
			<h1 class="h3">{{translate('All Merchant')}}</h1>
		</div>
        @can('add_branch')
            <div class="col-md-6 text-md-right">
                <a href="{{ route('branches.create') }}" class="btn btn-circle btn-info">
                    <span>{{translate('Add New Merchant')}}</span>
                </a>
            </div>
        @endcan
	</div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{translate('Merchant')}}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th data-breakpoints="lg" width="10%">#</th>
                    <th>{{translate('Merchant Name')}}</th>
                    <th>{{translate('Name (Entrepreneur)')}}</th>
                    <th data-breakpoints="lg">{{translate('Email')}}</th>
                    <th data-breakpoints="lg">{{translate('Phone')}}</th>
                    <th data-breakpoints="lg">{{translate('Profit')}}</th>
                    <th data-breakpoints="lg">{{translate('Commission')}}</th>
                    <th data-breakpoints="lg">{{translate('Due To Admin')}}</th>
                    {{-- <th data-breakpoints="lg">{{translate('Role')}}</th> --}}
                    <th width="10%">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branches as $key => $branch)
                    @if($branch->user != null)
                        <tr>
                            <td>{{ ($key+1) + ($branches->currentPage() - 1)*$branches->perPage() }}</td>
                            <td>{{$branch->branch_name}}</td>
                            <td>{{$branch->user->name}}</td>
                            <td>{{$branch->user->email}}</td>
                            <td>{{$branch->user->phone}}</td>
                            <td>{{single_price($branch->profit)}}</td>
                            <td>{{single_price($branch->commission)}} %</td>
                            <td>{{single_price($branch->du_to_admin)}}</td>
                            {{-- <td>
								@if ($branch->role != null)
									{{ $branch->role->getTranslation('name') }}
								@endif
							</td> --}}
                            <td class="text-right">
                            <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-circle btn-soft-primary btn-icon dropdown-toggle no-arrow" data-toggle="dropdown" href="javascript:void(0);" role="button" aria-haspopup="false" aria-expanded="false">
                              <i class="las la-ellipsis-v"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-xs">
                                @can('edit_branch')
                                    <a href="{{route('branches.edit', encrypt($branch->id))}}" class="dropdown-item">
                                    {{translate('Edit')}}
                                    </a>
                                @endcan
                                    <a href="#" onclick="show_collection_modal('{{$branch->id}}');" class="dropdown-item">
                                        {{translate('Go to Collection')}}
                                    </a>
                                @can('delete_branch')
                                    <!-- <a href="#" data-href="{{route('branches.destroy', $branch->id)}}"class="dropdown-item confirm-delete">
                                        {{translate('Delete')}}
                                    </a> -->
                                @endcan
                            </div>
                        </div>


                                @can('edit_branch')
                                    <!-- <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('branches.edit', encrypt($branch->id))}}" title="{{ translate('Edit') }}">
                                        <i class="las la-edit"></i>
                                    </a> -->
                                @endcan
                                @can('delete_branch')
                                    <!-- <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('branches.destroy', $branch->id)}}" title="{{ translate('Delete') }}">
                                        <i class="las la-trash"></i>
                                    </a> -->
                                @endcan
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $branches->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')


	<!-- Seller Profile Modal -->
	<div class="modal fade" id="collection_modal">
		<div class="modal-dialog">
			<div class="modal-content" id="collection-modal-content">

			</div>
		</div>
	</div>

@endsection

@section('script')
    <script type="text/javascript">

        (function($) {
			"use strict";

        })(jQuery);

		function show_collection_modal(id){
            $.post('{{ route('branches.collection.form.modal') }}',{
                _token  :'{{ @csrf_token() }}',
                id      :id
            }, function(data){
                $('#collection_modal #collection-modal-content').html(data);
                $('#collection_modal').modal('show', {backdrop: 'static'});
            });
        }
</script>
@endsection
