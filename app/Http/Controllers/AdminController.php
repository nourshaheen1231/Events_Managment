<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\User_Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Events\DeletingEvent;


class AdminController extends Controller
{
    public function addEvent(Request $request){
        $user = Auth::user();
        if(!$user) {
            return response()->json(['message' => 'you have to login/signup again'],401);
        }
        if($user->role ==false){
            return response()->json('You do not have permission in this page',400);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100',
            'description' => 'required|string|between:2,100',
            'location' => 'required|string',
            'numOfSeats' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'DateTime' => 'required|date_format:Y-m-d H:i:s',
        ]);
        

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $event = Event::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'numOfSeats' => $request->numOfSeats,
            'price' => $request->price,
            'DateTime' => $request->DateTime,
        ]);
        Cache::forget('events_list');
        return response()->json($event,201);
    }
    /////
    public function registrationList(Request $request){
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'You have to login/signup again'], 401);
        }
        if ($user->role == false) {
            return response()->json(['message' => 'You do not have permission on this page'], 400);
        }
        $user_events = User_Event::where('event_id', $request->event_id)->get(); 
        $userIds = $user_events->pluck('user_id')->all(); 
        $users = User::whereIn('id', $userIds)->get();
        $response = $users->map(function ($user) {
            return [
                'user' => $user->id,
                'name' => $user->name,
            ];
        });
    
        return response()->json($response, 200);
    }
    ///// Removing user from event :
    public function removeUser(Request $request){
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'You have to login/signup again'], 401);
        }
        if ($user->role == false) {
            return response()->json(['message' => 'You do not have permission on this page'], 400);
        }
        $user_event = User_Event::where('user_id',$request->user_id)->where('event_id',$request->event_id)->first();
        $user_event->delete();
        return response()->json(['message'=>'User removed successfully !'],200);
    }

    /////
    public function deleteEvent(Request $request){
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'You have to login/signup again'], 401);
        }
        if ($user->role == false) {
            return response()->json(['message' => 'You do not have permission on this page'], 400);
        }
        $event = Event::where('id',$request->event_id)->first();
        $event->delete();
        event(new DeletingEvent($request->event_id));
        return response()->json(['message'=>'Event deleted successfully !'],200);
    }
    //////
    public function editEvent(Request $request){
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'You have to login/signup again'], 401);
        }
        if ($user->role == false) {
            return response()->json(['message' => 'You do not have permission on this page'], 400);
        }
    
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer|exists:events,id',
            'name' => 'nullable|string|between:2,100',
            'description' => 'nullable|string|between:2,100',
            'location' => 'nullable|string',
            'numOfSeats' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'DateTime' => 'nullable|date_format:Y-m-d H:i:s',
        ]);
    
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
    
        $event = Event::find($request->event_id);
    
        if ($event) {
            $event->update($request->only(['name', 'description', 'location', 'numOfSeats', 'price', 'DateTime']));
    
            return response()->json([
                'message' => 'Event updated successfully!',
                'data' => $event
            ], 200);
        } else {
            return response()->json(['message' => 'Event not found'], 404);
        }
    }
    
    
}
