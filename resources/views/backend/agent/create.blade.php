@extends((auth()->user()->user_type ?? auth('employee')->check()) == 'Distributor' ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="align-items-center">
            <h1 class="h3">{{ translate('Create New Agent') }}</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('agent_register') }}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- <button class="btn btn-info append">Add</button> --}}

                <div class="row sa">
                    <!-- Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">{{ translate('Name') }}</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Mother Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Mother_name">{{ translate('Mother Name') }}</label>
                            <input type="text" name="Mother_name" id="Mother_name" class="form-control"
                                value="{{ old('Mother_name') }}">
                            @error('Mother_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Father Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Father_name">{{ translate('Father Name') }}</label>
                            <input type="text" name="Father_name" id="Father_name" class="form-control"
                                value="{{ old('Father_name') }}">
                            @error('Father_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Date_of_birth">{{ translate('Date of Birth') }}</label>
                            <input type="date" name="Date_of_birth" id="Date_of_birth" class="form-control"
                                value="{{ old('Date_of_birth') }}">
                            @error('Date_of_birth')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">{{ translate('Email') }}</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email') }}" required>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">{{ translate('Phone') }}</label>
                            <input type="text" name="phone" id="phone" class="form-control"
                                value="{{ old('phone') }}" required>
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">{{ translate('Password') }}</label>
                            <input type="password" name="password" id="password" class="form-control">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">{{ translate('Confirm Password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control">
                        </div>
                    </div>

                    <!-- Distributor Dropdown -->
                    @php
                    $distributors = App\Models\User::where('user_type', 'Distributor')->get();
                @endphp

                @if(auth()->check() && auth()->user()->user_type !== 'Distributor' && !auth('employee')->check())
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="distributor">{{ translate('Choose a Distributor') }}</label>
                            <select id="distributor" name="distributor_id" class="form-control">
                                <option value="">{{ translate('Select Distributor') }}</option>
                                @foreach ($distributors as $distributor)
                                    <option value="{{ $distributor->id }}"
                                        {{ old('distributor_id') == $distributor->id ? 'selected' : '' }}>
                                        {{ $distributor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('distributor_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                @endif


                <!-- Submit Button -->
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">{{ translate('Create Agent') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Append new form fields
        $('.append').on('click', function() {
            var newFields = `
                    <div class="row container dd ">
                        <!-- Add project button -->
                        <div class="col-12 text-right mb-3 dd">
                            <button type="button" class="btn btn-danger btn-sm project">Add project</button>
                        </div>

                        <!-- Name -->
                        <div class="col-md-6 ">
                            <div class="form-group">
                                <label for="name">{{ translate('Name') }}</label>
                                <input type="text" name="name[]" id="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Mother Name -->
                        <div class="col-md-6 ">
                            <div class="form-group">
                                <label for="Mother_name">{{ translate('Mother Name') }}</label>
                                <input type="text" name="Mother_name[]" id="Mother_name" class="form-control" value="{{ old('Mother_name') }}">
                                @error('Mother_name.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- More fields can go here -->

                        <!-- Remove Button -->
                        <div class="col-12 text-right">
                            <button type="button" class="btn btn-danger btn-sm remove">Remove</button>
                        </div>
                    </div>

            `;

            // Append new fields to the specific container
            $('.sa').append(newFields); // Ensure .dynamic-form is the target container
        });

        // Handle removal of appended rows (event delegation for dynamic content)
        $(document).on('click', '.remove', function() {
            $(this).closest('.row').remove(); // Remove the closest container
        });

        // Handle addition of project fields
        $(document).on('click', '.project', function() {
            var project = `
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="project_name">{{ translate('Project Name') }}</label>
                        <input type="text" name="project_name[]" id="project_name" class="form-control" value="{{ old('project_name') }}" required>
                        @error('project_name.*')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            `;

            // Append project-specific fields to the row
            $(this).closest('.dd').append(project);
        });
    });
</script>

