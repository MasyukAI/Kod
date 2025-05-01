<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Kod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class WebBuilderController
{
    public function show(Kod $kod, Action $action)
    {
        // $this->authorize('view', $web_page)
        // $action = Action::where('id', $actionId)->firstOrFail();

        return view('web.builder', [
            'pageTitle' =>  $action->name,
            'projectData'   => $action->message,
            'actionUrl' => route('web.builder.update', $kod->id, $action->id),
        ]);
    }

    public function update(Request $request, Kod $kod, Action $action)
    {
        // $this->authorize('update', $web_page);

        $data = $request->validate([
            'projectData' => 'required',
        ]);

        $actionId->update(['message' => $data['projectData']]);

        $this->forgetCache($kod);

        return response()->json(['status' => 'ok']);
    }

    public function forgetCache($record): void
    {
        $kod = $record->sub ? $record->primary->kod : $record->kod;
        $sub = $record->sub ? $record->kod : null;
        $key = 'q_'.$record->country.'$'.$kod.'$'.(is_null($sub) ? 'null' : $sub);

        Cache::forget(Str::lower($key));
    }
}
