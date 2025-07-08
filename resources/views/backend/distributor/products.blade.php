@extends('backend.Distributor.layouts.app')

@section('content')
<section class="row">
    <!-- Categories Section -->
    <div class="col-md-12">
        <div class="card card-default h-100">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <!-- Categories Buttons -->
                        @foreach ($categories as $category)
                        <a href="javascript:void(0)" class="btn btn-sm btn-secondary rounded-pill mb-1 category-btn"
                            data-category-id="{{ $category->id }}">
                            <span style="font-size: 0.8rem;">{{ $category->name }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- Products Grid -->
                    @foreach ($products as $product)
                    <div class="col-md-3 col-lg-2 mb-3 product-item" data-category-id="{{ $product->category_id }}">
                        <a href="javascript:void(0)" title="{{ $product->name }}" class="product"
                            data-category-id="{{ $product->category_id }}" data-name="{{ $product->name }}"
                            data-product-id="{{ $product->id }}"
                            data-unit="{{ getUniteBasedOnUserType($product) ?? '' }}"
                            data-category="{{ $product->category_id ?? null }}"
                            data-thumbnail="{{ uploaded_asset($product->photos) }}"
                            data-price="
                                @if(auth()->check())
                                    {{ auth()->user()->distributor_type == 'Super_Distributor' ? $product->super_distributor_price : $product->distributor_price }}
                                @elseif(auth('employee')->check())
                                    {{ getUniteBasedOnUserType($product) }}
                                @else
                                    {{ $product->unite }}
                                @endif
                            ">
                            <div class="card card-outline card-primary">
                                <img src="{{ $product->photos ? uploaded_asset($product->photos) : 'https://via.placeholder.com/150x150' }}"
                                    class="card-img-top" height="120px" alt="{{ $product->name }}" />
                                <div class="card-body px-2 py-1">
                                    <h5 class="card-title text-truncate" style="font-size: 11px;">
                                        {{ $product->name }}
                                    </h5>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
                <div class="pagination justify-content-center mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>


    <!-- Custom Order Form Section -->
    <div class="col-md-12 mt-5">
        <form action="{{ route('Distributor.orders') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card card-default h-100">
                <!-- Card Header -->
                <div class="card-header">
                    <button type="button" class="btn btn-sm btn-secondary mb-2" data-toggle="modal"
                        data-target="#staticBackdrop">
                        {{ __('Custom Order') }}
                    </button>
                </div>

                <!-- Table -->
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-secondary">
                            <tr>
                                <th>{{ __('Product') }}</th>
                                <th width="120px">{{ __('Size') }}</th>
                                <th width="100px">{{ __('Color') }}</th>
                                <th width="100px">{{ __('Unit') }}</th>
                                <th width="150px">{{ __('Quantity') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- You can dynamically add rows here using JavaScript if needed -->
                        </tbody>
                    </table>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <div class="row">
                        <!-- Order Note -->
                        <div class="col-md-12 mb-3">
                            <label for="note">{{ __('Order Note :') }}</label>
                            <textarea name="note" class="form-control form-control-sm" id="note" rows="6"></textarea>
                        </div>
                    </div>

                    <!-- Select Agent -->

                    <div class="row">
                        <!-- Attachments -->
                        <div class="col-md-4 mb-3">
                            <label for="attachments">{{ __('Attachments :') }}</label>
                            <div class="input-group input-group-sm">
                                <div class="custom-file">
                                    <input type="file" name="attachments[]" class="custom-file-input"
                                        id="attachments"
                                        accept=".jpg, .jpeg, .png, .gif, .webp, .pdf, .doc, .docx, .rtf, .xls, .xlsx, .csv, .txt"
                                        multiple />
                                    <label class="custom-file-label" for="attachments">{{ __('Choose file') }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- Agent Selection -->
                        {{-- @php
                                $agents = App\Models\User::where('user_type', 'Distributor')->get();
                            @endphp
                            <div class="col-md-4 mb-3">
                                <label for="agent">{{ __('Select Distributor :') }}</label>
                        <select name="distributor_id" id="agent" class="form-control form-control-sm">
                            <option value="">{{ __('Select Distributor') }}</option>
                            @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <!-- Selected Files Container -->
                </div>
                <div id="selected-files-container" class="row"></div>


                <!-- Card Footer -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">{{ __('Place Your Order') }}</button>
                </div>
            </div>
        </form>
    </div>


</section>

<!-- Custom Order Modal -->
<section class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header py-1">
                <h5 class="modal-title" id="staticBackdropLabel">{{ __('Custom Order') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="customOrder" class="modal-body">
                <div class="form-row">
                    <div class="col-md-12 mb-3">
                        <label for="goodsName">{{ __('Product Name') }}</label>
                        <input type="text" name="product_name" class="form-control form-control-sm"
                            id="goodsName" placeholder="Enter Product Name" value="TTL/Custom-" />
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="goodsCategory">{{ __('Product Category') }}</label>
                        <input type="text" name="product_category" class="form-control form-control-sm"
                            id="goodsCategory" placeholder="Enter Product Category" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="goodsSize">{{ __('Product Size') }}</label>
                        <input type="text" name="product_size" class="form-control form-control-sm"
                            id="goodsSize" placeholder="Enter Product Size" value="2mm" />
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="goodsQty">{{ __('Product Quantity') }}</label>
                        <div class="input-group input-group-sm">
                            <button type="button" class="btn btn-sm btn-secondary rounded-0" id="increase">
                                <i class="fas fa-plus"></i>
                            </button>
                            <input type="text" name="product_qty"
                                class="form-control quantity text-center rounded-0" id="goodsQty"
                                value="1" />
                            <button type="button" class="btn btn-sm btn-secondary rounded-0" id="decrease">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="goodsImg">{{ __('Product Thumbnail') }}</label>
                        <div class="input-group input-group-sm">
                            <div class="custom-file">
                                <input type="file" name="product_thumbnail" class="custom-file-input"
                                    id="goodsImg" upload-url="{{ route('buyer.upload.thumbnail') }}"
                                    accept=".jpg, .jpeg, .png, .gif, .webp"/>
                                <label class="custom-file-label" for="goodsImg">{{ __('Choose file') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-primary">{{ __('Submit') }}</button>
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Initialize goodsQty value
        var goodsQty = parseInt($('#goodsQty').val(), 10) || 0;

        // Increase goodsQty
        $(document).on('click', '#increase', function() {
            goodsQty += 1;
            $('#goodsQty').val(goodsQty);
        });

        // Decrease goodsQty
        $(document).on('click', '#decrease', function() {
            if (goodsQty > 1) {
                goodsQty -= 1;
                $('#goodsQty').val(goodsQty);
            }
        });

        // Handle Add Product Button Click
        $(document).on('click', '#staticBackdrop .btn-primary', function() {
            var productName = $('#goodsName').val();
            var category = $('#goodsCategory').val();
            var size = $('#goodsSize').val();
            var qty = $('#goodsQty').val();
            var thumbnailInput = document.getElementById('goodsImg');
            var thumbnailFile = thumbnailInput.files[0];

            if (!thumbnailFile) {
                alert("Please select a file.");
                return;
            }

            var formData = new FormData();
            formData.append('thumbnail', thumbnailFile);
            var uploadURL = $('#goodsImg').attr('upload-url');

            $.ajax({
                url: uploadURL,
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: false,
                processData: false,
                success: function(response) {
                    var thumbnail = response.thumbnail_url;
                    addProductRow(productName, category, thumbnail, size, qty,0,0,0,'custom');
                    $('#staticBackdrop').modal('hide');
                    $('#goodsName').val('');
                    thumbnailInput.value = '';
                    $('#goodsSize').val('');
                    $('#goodsQty').val('1');
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });

        // Handle Product Click
        $(document).on('click', '.product', function() {


            var productName = $(this).data('name') || 'Unknown Product';
            var category = $(this).data('category') || 'Uncategorized';
            var thumbnail = $(this).data('thumbnail') || 'https://via.placeholder.com/150x150';
            var price = parseFloat($(this).data('price')) || 0;
            var product_id = $(this).data('product-id');
            var size = '';
            var qty = '1';
            var unit = $(this).data('unit') || 'unit'; // Fallback for unit

            // Call the function to add the product row
            addProductRow(productName, category, thumbnail, size, qty, unit, price,product_id, 0);
        });


        // Increment Product Quantity
        $(document).on('click', '.increment', function() {
            var row = $(this).closest('tr');
            var input = row.find('.quantity');
            var currentValue = parseInt(input.val(), 10) || 0;
            input.val(currentValue + 1);
            updateSubtotal(row);
            updateQuantity();
        });

        // Decrement Product Quantity
        $(document).on('click', '.decrement', function() {
            var row = $(this).closest('tr');
            var input = row.find('.quantity');
            var currentValue = parseInt(input.val(), 10) || 0;
            if (currentValue > 1) {
                input.val(currentValue - 1);
                updateSubtotal(row);
                updateQuantity();
            }
        });



        // Update Subtotal
        function updateSubtotal(row) {
            var quantity = parseInt(row.find('.quantity').val(), 10) || 0;
            var price = parseFloat(row.find('.price input').val()) || 0;
            var subtotal = quantity * price;
            row.find('.subtotal').text(subtotal.toFixed(2) + '/-');
            row.find('[name="price[]"]').val(subtotal.toFixed(2));
            updateTotals();
            updateTotalInput();
        }

        // Add Product Row
        function addProductRow(productName, category, thumbnail, size, qty, unit, price,product_id,subtotal) {
            var newRow = `
            <tr data-product-name="${productName}">
                <td>
                    <div class="row">
                        <div class="col-2">
                            <a href="${thumbnail}" class="">
                                <img src="${thumbnail}" class="thumbnail" width="60px" height="60px" alt="" />
                            </a>
                            <input type="hidden" name="product_thumbnail[]" value="${thumbnail}">
                        </div>

                        <div class="col-10">
                            <strong class="ml-3">${productName}</strong><br>
                            <span class="ml-3">${category}</span><br>
                            <a href="javascript:void(0)" class="text-danger text-sm delete-product ml-3">
                                <i class="fas fa-trash-alt"></i> <span class="ml-1" class="delete-product">Remove</span>
                            </a>
                        </div>
                    </div>
                    <input type="hidden" name="product_id[]" value="${product_id}">
                    <input type="hidden" name="product_name[]" value="${productName}">
                    <input type="hidden" name="product_category[]" value="${category}">
                    <input type="hidden" name="product_price[]" class="form-control form-control-sm mt-3" placeholder="" value="${price}">
                </td>
                <td><input type="text" name="product_size[]" class="form-control form-control-sm mt-3" placeholder="" value="${size}"></td>
                <td><input type="text" name="product_color[]" class="form-control form-control-sm mt-3"></td>
                <td><input type="text" name="product_unit[]" class="form-control form-control-sm mt-3" placeholder="" value="${unit}"></td>
                <td>
                    <div class="input-group input-group-sm mt-3">
                        <button type="button" class="btn btn-sm btn-secondary rounded-0 increment">
                            <i class="fas fa-plus"></i>
                        </button>
                        <input type="text" name="product_quantity[]" class="form-control text-center rounded-0 quantity p-2" value="${qty}">
                        <button type="button" class="btn btn-sm btn-secondary rounded-0 decrement">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
            $('tbody').append(newRow);
            updateTotals();
            updateQuantity();
        }

        $(document).on('click', '.delete-product', function() {
            if (confirm('Are you sure you want to delete this product?')) {
            $(this).closest('tr').remove();
            updateTotals();
            }
        });

        // Update Totals
        function updateTotals() {
            var total = 0;
            $('tbody').find('.subtotal').each(function() {
                var subtotalText = $(this).text();
                var subtotal = parseFloat(subtotalText.substring(0, subtotalText.length - 2));
                total += subtotal;
            });
            $('tfoot').find('tr:first td:last').text(total.toFixed(2) + '/-');
        }

        function updateQuantity() {
            var qty = 0;
            $('tbody').find('.quantity').each(function() {
                var qtyValue = parseInt($(this).val(), 10) || 0;
                qty += qtyValue;
            });
            $('#qty').text(qty);
        }

        // Update Total Input
        function updateTotalInput() {
            var total = 0;
            $('.subtotal').each(function() {
                var subtotalText = $(this).text();
                var subtotal = parseFloat(subtotalText.substring(0, subtotalText.length - 3));
                total += subtotal;
            });
            $('#amount').val(total.toFixed(2));
        }

        // Category Toggle
        $('.category-btn').slice(100).hide();
        $('#toggle-categories').click(function() {
            $('.category-btn').slice(100).toggle();
            $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
        });

        // Filter by Category
        $('.category-btn').click(function() {
            var categoryId = $(this).data('category-id');
            $('.col-md-2').each(function() {
                var product = $(this).find('.product');
                if (product.data('category-id') == categoryId) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        updateTotals();
        updateTotalInput();
        updateQuantity();
    });
    $(document).ready(function() {
        // Toggle Categories Display
        $('#toggle-categories').click(function() {
            $('.category-btn').toggle();
            var $this = $(this);
            if ($this.find('i').hasClass('fa-chevron-down')) {
                $this.find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $this.find('span').text('Hide Categories');
            } else {
                $this.find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $this.find('span').text('Show All Categories');
            }
        });

        // Filter products by category
        $('.category-btn').click(function() {
            var categoryId = $(this).data('category-id');
            $('.product-item').each(function() {
                if (categoryId === 'all' || $(this).data('category-id') == categoryId) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Handle quantity increase/decrease
        $('#increase').click(function() {
            var qtyInput = $('#goodsQty');
            var currentQty = parseInt(qtyInput.val(), 10);
            qtyInput.val(currentQty + 1);
        });

        $('#decrease').click(function() {
            var qtyInput = $('#goodsQty');
            var currentQty = parseInt(qtyInput.val(), 10);
            if (currentQty > 1) {
                qtyInput.val(currentQty - 1);
            }
        });

        // Handle file input display
        $('#goodsImg').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
        });

        // Modal submit button handler
        $('#modalSubmit').click(function() {
            // Implement form submission or additional logic here
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imgThumbnails = document.querySelectorAll('.img-thumbnail');
        imgThumbnails.forEach(function(imgThumbnail) {
            lightGallery(imgThumbnail, {
                animateThumb: false,
                zoomFromOrigin: false,
                allowMediaOverlap: true,
                toggleThumb: true,
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#attachments').change(function() {
            var files = $(this)[0].files;
            var container = $('#selected-files-container');
            container.empty();
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var fileName = file.name;
                var fileSize = (file.size / 1024).toFixed(2) + ' KB';
                var card = '<div class="col-md-2">';
                card += '<div class="card">';
                card += '<div class="card-body p-2">';
                card += '<h5 class="card-title">' + fileName + '</h5>';
                card += '<p class="card-text">(' + fileSize + ')</p>';
                // card += '<button type="button" class="btn btn-danger btn-sm remove-file">Remove</button>';
                card += '</div></div></div>';
                container.append(card);
            }
        });

        $(document).on('click', '.remove-file', function() {
            var confirmation = confirm('Are you sure you want to remove this file?');
            if (confirmation) {
                var card = $(this).closest('.col-md-2');
                var index = card.index();
                var files = $('#attachments')[0].files;
                var newFiles = Array.from(files);
                newFiles.splice(index, 1);
                $('#attachments').val('');
                $('#attachments')[0].files = newFiles;
                card.remove();
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imgThumbnails = document.querySelectorAll('.img-thumbnail');
        imgThumbnails.forEach(function(imgThumbnail) {
            lightGallery(imgThumbnail, {
                animateThumb: false,
                zoomFromOrigin: false,
                allowMediaOverlap: true,
                toggleThumb: true,
            });
        });
    });
</script>

@endsection
