@extends('frontend.layouts.user_panel')

@section('panel_content')

    <div class="card">

        <div class="card-body">
            <ul class="list-group list-group-flush">
            @foreach($conversations as $message)
                    @php
                        if($message->sender_viewed == 0){
                            $updateMessage = \App\models\Message::find($message->id);
                            $updateMessage->sender_viewed	= 1;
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
                    </li>
                @endforeach
            </ul>
            <form class="pt-4" action="{{ route('messages.store') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                <div class="form-group">
                    <textarea class="form-control" rows="4" name="message" placeholder="{{ translate('Type your reply') }}" required></textarea>
                </div>
                <div class="form-group mb-0 text-right">
                    <button type="submit" class="btn btn-primary">{{ translate('Send') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
    // function refresh_messages(){
    //     $.post('{{ route('conversations.refresh') }}', {_token:'{{ @csrf_token() }}'}, function(data){
    //         $('#messages').html(data);
    //     })
    // }

    // refresh_messages(); // This will run on page load
    // setInterval(function(){
    //     refresh_messages() // this will run after every 5 seconds
    // }, 4000);
    </script>
@endsection
