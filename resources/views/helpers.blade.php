<div class="form-group row" id="bazar">
    <label class="col-sm-3 col-from-label" for="Zone">{{ translate('Bazar') }}</label>
    <div class="col-sm-9">
        <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="bazar_id" required>
            <option value="">{{ translate('Select Bazar') }}</option> <!-- Default option -->
            @foreach ($zones as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>
    </div>
</div>
