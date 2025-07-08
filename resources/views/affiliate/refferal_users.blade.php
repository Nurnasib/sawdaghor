@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Refferal Users')}}</h5>
        </div>
        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Name')}}</th>
                    <th data-breakpoints="lg">{{ translate('Phone')}}</th>
                    <th data-breakpoints="lg">{{ translate('Reffered By')}}</th>
                    <th data-breakpoints="lg">{{ translate('Refferal Amount')}}</th>
                    <th data-breakpoints="lg">{{ translate('Left Time')}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($refferal_users as $key => $refferal_user)
                    @if ($refferal_user != null)
                        @php
                        $referred_by = \App\Models\User::find($refferal_user->referred_by);
                        $affiliate_log = \App\Models\AffiliateLog::where('user_id',$refferal_user->id)->first();
                        @endphp
                        <tr>
                            <td>{{ ($key+1) + ($refferal_users->currentPage() - 1)*$refferal_users->perPage() }}</td>
                            <td>{{$refferal_user->name}}</td>
                            <td>{{$refferal_user->phone}}</td>
                            <td>
                                @if ($referred_by != null)
                                    {{ $referred_by->name }} ({{ $referred_by->phone }})
                                @endif
                            </td>
                            <td>
                                @if($affiliate_log)
                                {{$affiliate_log->amount??''}}
                                ({{$affiliate_log->status == 1 ? 'Added to balance' : 'Pending'}})
                                @endif  
                            
                            </td>
                            <td>
                                @php 
                                    $start_date = Carbon::now()->addHours(-24);
                                    $left_time = Carbon::parse( $start_date )->diffInHours( $refferal_user->created_at );
                                @endphp
                                {{$left_time > 24 ? '': $left_time.' hour'}}
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $refferal_users->links() }}
            </div>
        </div>
    </div>

@endsection
