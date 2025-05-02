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

        $pageTitle = $action->name . ' - < ' . $kod->fullKodWithSpaces . ' >';

        return view('web.builder', [
            'pageTitle' =>  $pageTitle,
            'projectData'   => $action->message,
            'actionUrl' => route('web.builder.update', ['kod' => $kod->id, 'action' => $action->id]),
        ]);
    }

    public function update(Request $request, Kod $kod, Action $action)
    {
        // $this->authorize('update', $web_page);

        $data = $request->validate([
            'projectData' => 'required',
        ]);

        $action->update(['message' => $data['projectData']]);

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
