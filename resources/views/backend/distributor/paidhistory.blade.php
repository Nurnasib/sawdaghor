@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

<style>
    .status-btn {
        display: inline-block;
        padding: 0.5em 1em;
        border-radius: 30px;
        color: #fff;
        font-size: 0.75em;
        font-weight: 700;
        text-align: center;
        line-height: 1.5;
        min-width: 120px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-warning {
        background-image: linear-gradient(45deg, #ffca28, #ff9800);
    }

    .btn-blue {
        background-image: linear-gradient(45deg, #007bff, #0056b3);
    }

    .btn-success {
        background-image: linear-gradient(45deg, #28a745, #218838);
    }

    .btn-secondary {
        background-image: linear-gradient(45deg, #6c757d, #5a6268);
    }

    .btn-edit,
    .btn {
        border-radius: 30px;
        padding: 0.375rem 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-edit {
        background-image: linear-gradient(45deg, #17a2b8, #138496);
        color: #fff;
        text-decoration: none;
    }

    .btn-edit:hover {
        background-image: linear-gradient(45deg, #138496, #117a8b);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .attachment-link {
        color: #007bff;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .attachment-link:hover {
        text-decoration: underline;
        color: #0056b3;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .btn:hover {
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    /* Date Range Filter Styles */
    .date-range-filter {
        margin-bottom: 20px;
    }

    .date-range-filter .form-group {
        margin-right: 15px;
    }

    .date-range-filter label {
        font-weight: bold;
    }
</style>

@section('content')
    <div class="card-body">
        <h5>Filter Paid History According to date</h5>
        <hr>
        <!-- Date Range Filter -->
        <div class="date-range-filter d-flex align-items-end ">
            <div class="form-group">
                <label for="start_date">Start Date:</label>
                <input type="text" id="start_date" class="form-control datepicker" />
            </div>
            <div class="form-group">
                <label for="end_date">End Date:</label>
                <input type="text" id="end_date" class="form-control datepicker" />
            </div>
            <div class="form-group">
                <button id="filter_btn" class="btn btn-primary">Filter</button>
            </div>
        </div>

        <!-- Payment Table -->
        <div class="table-responsive">
            <table id="systemDatatable" class="display table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Sl</th>
                        <th>Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody id="paymentTableBody">
                    @foreach ($payments as $pay)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ date('d-m-Y', strtotime($pay->created_at)) }}</td>
                            <td>{{ $pay->amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Include jQuery and jQuery UI -->
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    $(document).ready(function() {
        // Initialize DatePicker

        $('#filter_btn').on('click', function() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            $.ajax({
                url: "{{ route('payments.filter') }}",
                method: "GET",
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(response) {
                    $('#paymentTableBody').html(response);

                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data: ", error);
                }
            });
        });
    });
</script>
