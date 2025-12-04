<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Todo extends Model
{
    protected $table = 'todo';

    protected $fillable = ['todo', 'completed', 'user_id', 'due_date'];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo('App\User');
    }

    // Will return all of the todo list with order by created_at in descending
    public function scopeget_all()
    {
        return Todo::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
    }

    // Create a new todo
    public function scopestore($querry, $param = array())
    {
        return Todo::create([
            'todo' => $param['todo'],
            'due_date' => isset($param['due_date']) ? $param['due_date'] : null,
            'user_id' => Auth::id()
        ]);
    }

    // Filter todo by id
    public function scopeget_id($querry, $id)
    {
        return Todo::where('user_id', Auth::id())->where('id', $id)->first();
    }

    // Update an existing todo
    public function scopeedit($querry, $id, $param = array())
    {
        $todo = Todo::where('user_id', Auth::id())->where('id', $id)->first();
        return $todo->update([
            'todo' => $param['todo'],
            'due_date' => isset($param['due_date']) ? $param['due_date'] : $todo->due_date
        ]);
    }

    // Delete a todo by id
    public function scopedelete_id($querry, $id)
    {
        $todo = Todo::where('user_id', Auth::id())->where('id', $id)->first();
        $todo->delete();
    }

    // Update an existing todo to make it mark as completed
    public function scopeedit_to_complete($querry, $id)
    {
        $todo = Todo::where('user_id', Auth::id())->where('id', $id)->first();
        $todo->update([
            'completed' => 1
        ]);
    }

    // Get time remaining until due date
    public function getTimeRemaining()
    {
        if (!$this->due_date) {
            return null;
        }

        $now = \Carbon\Carbon::now();
        $dueDate = \Carbon\Carbon::parse($this->due_date);
        
        if ($dueDate->isPast()) {
            $diff = $now->diffForHumans($dueDate, true);
            return [
                'text' => $diff . ' overdue',
                'status' => 'overdue'
            ];
        }
        
        $diff = $now->diffForHumans($dueDate, true);
        $hours = $now->diffInHours($dueDate);
        
        if ($hours < 24) {
            $status = 'urgent';
        } elseif ($hours < 72) {
            $status = 'soon';
        } else {
            $status = 'normal';
        }
        
        return [
            'text' => $diff . ' remaining',
            'status' => $status
        ];
    }
}
