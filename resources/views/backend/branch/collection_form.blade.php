
<div class="modal-header">
    <h5 class="mb-0 h6">{{translate('Collection From Branch')}}</h5>
    <button type="button" class="close" data-dismiss="modal">
    </button>
</div>

<form class="form-horizontal" action="{{ route('branches.collection.form') }}" method="POST" enctype="multipart/form-data">

    <div class="modal-body">
        @csrf
        <div class="form-group row">
            <label class="col-md-4 col-from-label">
                {{translate('Branch')}}
            </label>
            <div class="col-md-8">
                <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                <input type="text" class="form-control" value="{{ $branch->branch_name }}" readonly="">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-4 col-from-label">
                {{translate('Collection From Branch')}}
            </label>
            <div class="col-md-8">
                <input type="text" class="form-control" value="{{ $branch->du_to_admin }}" readonly="">
            </div>
        </div>

        <div class="form-group row">
            <label class="col-md-4 col-from-label">
                {{translate('Amount')}}
            </label>
            <div class="col-md-8">
                <input type="number" class="form-control" id="payout_amount" name="payout_amount">
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="submit" id="payout_btn" class="btn btn-primary">{{ translate('Collection') }}</button>
        <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
    </div>
</form>


@section('script')
    <script type="text/javascript">

    (function($) {
    "use strict";

    })(jQuery);

    </script>
@endsection
