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
                            <form action="/todo" method="post" class="form-group">
                                {{ csrf_field() }}
                                <input type="text" name="todo" class="form-control" placeholder="Create a new todo">
                                <input type="datetime-local" name="due_date" class="form-control" placeholder="Due Date">
                                <button type="submit" class="btn btn-light form-control">Create</button>
                            </form>
                        </div>
                    </div>
                    @foreach ($todos as $todo)
                        <table class="table table-bordered">
                            <tr>
                                <th width=680>
                                    {{$todo->todo}} <br>
                                    @if($todo->due_date)
                                        <small class="text-muted">Due: {{ \Carbon\Carbon::parse($todo->due_date)->format('M d, Y H:i') }}</small><br>
                                        @php
                                            $timeRemaining = $todo->getTimeRemaining();
                                        @endphp
                                        @if($timeRemaining)
                                            @if($timeRemaining['status'] == 'overdue')
                                                <span class="badge badge-danger">⏰ {{ $timeRemaining['text'] }}</span>
                                            @elseif($timeRemaining['status'] == 'urgent')
                                                <span class="badge badge-warning" style="background-color: #ff6b6b; color: white;">⏰ {{ $timeRemaining['text'] }}</span>
                                            @elseif($timeRemaining['status'] == 'soon')
                                                <span class="badge badge-warning">⏰ {{ $timeRemaining['text'] }}</span>
                                            @else
                                                <span class="badge badge-success">⏰ {{ $timeRemaining['text'] }}</span>
                                            @endif
                                        @endif
                                    @endif
                                </th>
                                @if ($todo->completed == 0)
                                    <th width=100>
                                        <a href="/todo/{{$todo->id}}/edit" class="btn btn-primary">Update</a>
                                    </th>
                                @endif
                                <th width=100>
                                    <form action="/todo/{{$todo->id}}" method="post">
                                        {{ csrf_field() }}
                                        @method('delete')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </th>
                                <th width=170>
                                    @if ($todo->completed == 0)
                                        <a href="/todo/completed/{{$todo->id}}" class="btn btn-success">Mark As Complete</a>
                                    @else
                                        <span class="text-success">Completed!</span>
                                    @endif
                                </th>
                            </tr>
                        </table>                        
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
