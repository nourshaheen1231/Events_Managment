<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    public function showEvents(){
        $user = Auth::user();
        if(!$user) {
            return response()->json(['message' => 'you have to login/signup again'],401);
        }

        $events = Event::get()->all();
        $respons = [];
        foreach($events as $event) {
            $respons [] = [
                'id' => $event->id ,
                'name' => $event->name ,
                'price' =>  $event->price,
                'date' => $event->DateTime
            ];
        }
        $events = Cache::remember('events_list', 3600, function () {
            return Event::all();
        });
        return response()->json($respons,200);
    }
    ////
    public function showEventDetails(Request $request){
        $user = Auth::user();
        if(!$user){
          return response()->json(['message' => 'you have to login/signup again'],401);
        }
        $event = Event::where('name',$request->name)->first();
        return response()->json($event,200);
    }
}
