@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">TODO</div>

                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-md-6 form-group">
                            <form action="/todo/{{$todo->id}}" method="post" class="form-group">
                                {{ csrf_field() }}
                                @method('put')
                                <input type="text" name="todo" class="form-control" value="{{$todo->todo}}">
                                <input type="datetime-local" name="due_date" class="form-control" value="{{$todo->due_date ? date('Y-m-d\TH:i', strtotime($todo->due_date)) : ''}}">
                                
                                @if($todo->due_date)
                                    @php
                                        $timeRemaining = $todo->getTimeRemaining();
                                    @endphp
                                    @if($timeRemaining)
                                        <div class="mt-2 mb-2">
                                            @if($timeRemaining['status'] == 'overdue')
                                                <span class="badge badge-danger">⏰ {{ $timeRemaining['text'] }}</span>
                                            @elseif($timeRemaining['status'] == 'urgent')
                                                <span class="badge badge-warning" style="background-color: #ff6b6b; color: white;">⏰ {{ $timeRemaining['text'] }}</span>
                                            @elseif($timeRemaining['status'] == 'soon')
                                                <span class="badge badge-warning">⏰ {{ $timeRemaining['text'] }}</span>
                                            @else
                                                <span class="badge badge-success">⏰ {{ $timeRemaining['text'] }}</span>
                                            @endif
                                        </div>
                                    @endif
                                @endif
                                
                                <button type="submit" class="btn btn-info form-control">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
