<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User_Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;


class registrationController extends Controller
{
    public function register(Request $request)
{
    $user = Auth::user();
    if (!$user) {
        return response()->json(['message' => 'You have to login/signup again'], 401);
    }

    $event = Event::where('name', $request->name)->first();
    if (!$event) {
        return response()->json(['message' => 'Event not found'], 404);
    }

    $currentDate = Carbon::now();

    if ($event->numOfSeats == 0) {
        return response()->json(['message' => 'We apologize, the available seats are sold out'], 400);
    }
    $eventDateTime = Carbon::parse($event->DateTime);

    if ($eventDateTime->lt($currentDate)) {
        return response()->json([
            'message' => 'We apologize, the event has ended',
        ], 400);
    }
    $user_event = User_Event::where('user_id',$user->id)->where('event_id',$event->id)->first();
    if($user_event){
        return response()->json(['message'=>'We apologize, you have already registered for this event'],400);
    }
    $register = User_Event::create([
        'user_id' => $user->id,
        'event_id' => $event->id
    ]);
    $event->numOfSeats = $event->numOfSeats -1;
    $event->save();
    return response()->json([
    'message' => 'User successfully registered',
    'data' =>$register
     ],201);
}
////
public function upcomingEvents() {
    $user = Auth::user();
    if (!$user) {
        return response()->json(['message' => 'You have to login/signup again'], 401);
    }

    $user_events = User_Event::where('user_id', $user->id)->get();
    $eventIds = $user_events->pluck('event_id')->all();
    $currentDate = Carbon::now();
    $events = Event::whereIn('id', $eventIds)
        ->where('DateTime', '>', $currentDate)
        ->get();

    $response = $events->map(function($event) {
        return [
            'event_id' => $event->id,
            'name' => $event->name,
            'DateTime' => $event->DateTime,
            'price' => $event->price,
        ];
    });

    return response()->json($response, 200);
}
////////
public function pastEvents() {
    $user = Auth::user();
    if (!$user) {
        return response()->json(['message' => 'You have to login/signup again'], 401);
    }

    $user_events = User_Event::where('user_id', $user->id)->get()->all();
    $eventIds = $user_events->pluck('event_id')->all();
    $currentDate = Carbon::now();
    $events = Event::whereIn('id', $eventIds)
        ->where('DateTime', '<', $currentDate)
        ->get();

    $response = $events->map(function($event) {
        return [
            'event_id' => $event->id,
            'name' => $event->name,
            'DateTime' => $event->DateTime,
            'price' => $event->price,
        ];
    });

    return response()->json($response, 200);
}
////////
public function cancelregister(Request $request){
    $user = Auth::user();
    if (!$user) {
        return response()->json(['message' => 'You have to login/signup again'], 401);
    }
    $user_event = User_Event::where('event_id',$request->event_id)->first();
    $event= Event::where('id',$request->event_id)->first();
    $currentDate = Carbon::now();
    $eventDateTime = Carbon::parse($event->DateTime);

    if ($eventDateTime->lt($currentDate)) {
        return response()->json([
            'message' => 'You can not cancel this event, the event has already ended !',
        ], 400);
    }
    $user_event->delete();
    $event->numOfSeats = $event->numOfSeats +1;
    $event->save();
    return response()->json(['message'=>'you successfully canceled this event!'],200);

}

}
