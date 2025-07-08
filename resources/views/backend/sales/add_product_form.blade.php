
<div class="modal-header">
    <h5 class="mb-0 h6">{{translate('Add Product')}}</h5>
    <button type="button" class="close" data-dismiss="modal">
    </button>
</div>

<form class="form-horizontal" action="{{ route('orders.add-product-save') }}" method="POST" enctype="multipart/form-data">
    <div class="modal-body">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order_id }}">
        <div class="form-group row">
            <label class="col-md-4 col-from-label">
                {{translate('Product')}}
            </label>
            @php
                $products = \App\Models\Product::query();
                if(auth()->user()->user_type == 'branch'){
                    $products = $products->where('branch_id',auth()->user()->branch->id);
                }
                $products  = $products->orderBy('id','desc')->get();
            @endphp
            <div class="col-md-8">
                <select class="select2 form-control aiz-selectpicker" name="product_id"
                    data-toggle="select2" data-placeholder="Choose ..." data-live-search="true" required onchange="get_shop_info(this.value);">
                    <option value="">
                        Select Product
                    </option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} ({{ $product->weight }} {{ $product->unit }}: {{ $product->unit_price }}TK)
                        </option>
                    @endforeach
                </select>
            </div>
            
        </div>

        <div class="form-group row">
            <label class="col-md-4 col-from-label">
                {{translate('Quantity')}}
            </label>
            <div class="col-md-8">
                <input type="number" class="form-control" id="quantity" name="quantity">
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="submit" id="payout_btn" class="btn btn-primary">{{ translate('Submit') }}</button>
        <button type="button" class="btn btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
    </div>
</form>

<style>
    .modal-body {
        height: 280px;
    }
</style>

@section('script')
    <script type="text/javascript">
    (function($) {
    "use strict";

    })(jQuery);

    </script>
@endsection
