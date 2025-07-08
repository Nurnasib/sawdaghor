@extends('backend.layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.css" integrity="sha512-Woz+DqWYJ51bpVk5Fv0yES/edIMXjj3Ynda+KWTIkGoynAMHrqTcDUQltbipuiaD5ymEo9520lyoVOo9jCQOCA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="col-lg-12">
    <div class="card">
    {{--<div class="card-header">
         <h5 class="card-title"># (Between @if($conversation->user != null) {{ $conversation->user->name }} @endif and @if($conversation->receiver != null) {{ $conversation->receiver->name }} @endif)
            </h5>
        </div>--}}

        <div class="card-body">
            <ul class="list-group list-group-flush">
                @foreach($conversation as $message)
                    @php
                        if($message->receiver_viewed == 0){
                            $updateMessage = \App\models\Message::find($message->id);
                            $updateMessage->receiver_viewed	= 1;
                            $updateMessage->save();
                        }
                        
                    @endphp
                    <li class="list-group-item px-0">
                        <div class="media mb-2">
                            @if($message->receiver)
                                <img class="avatar avatar-xs mr-3" @if($message->receiver != null) src="{{ uploaded_asset($message->receiver->avatar_original) }}" @endif onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                            @else
                                <img class="avatar avatar-xs mr-3" @if($message->user != null) src="{{ uploaded_asset($message->user->avatar_original) }}" @endif onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        
                            @endif
                                <div class="media-body">
                            <h6 class="mb-0 fw-600">
                                @if($message->receiver)
                                    {{ $message->receiver->name }}
                                @elseif ($message->user != null)
                                    {{ $message->user->name }}
                                @endif
                            </h6>
                            <p class="opacity-50">{{$message->created_at}}</p>
                          </div>
                        </div>
                        <p>
                            {{ $message->message }}
                        </p>
                        @if($message->image)
                            <div class="row gutters-5 w-200px  mw-100">
                                <div class="col-auto zoom-container">
                                <a href="{{ uploaded_asset($message->image,false)}}" data-lightbox="{{$message->image}}">
                                    <img src="{{ uploaded_asset($message->image,false)}}" alt="Image" class="img-fit conversation-image" data-zoom-image="{{ uploaded_asset($message->image,false)}}">
                                </a>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'branch')
                <form action="{{ route('messages.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user_id }}">
                    <input type="hidden" name="branch_id" value="{{ $branch_id }}">
                    <div class="row">
                        <div class="col-md-12">
                            <textarea class="form-control" rows="4" name="message" placeholder="{{ translate('Type your reply') }}" required></textarea>
                        </div>
                    </div>
                    <br>
                    <div class="text-right">
                        <button type="submit" class="btn btn-info">{{translate('Send')}}</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection
@section('script')
<!-- Add the Lightbox2 script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js" integrity="sha512-Ixzuzfxv1EqafeQlTCufWfaC6ful6WFqIz4G+dWvK0beHw0NVJwvCKSgafpy5gwNqKmgUfIBraVwkKI+Cz0SEQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>

lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true
    })
    </script>
@endsection
