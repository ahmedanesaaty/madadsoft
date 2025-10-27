<?php

namespace App\Http\Middleware\Inbound;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ValidateSchema
{
    public function handle(Request $request, Closure $next): Response
    {
        $json = (array) $request->attributes->get('json', []);

        $rules = [
            'event_type'                  => ['required', 'string', 'in:message.inbound'],
            'event_id'                    => ['required', 'string'],
            'source'                      => ['required', 'array'],
            'source.provider'             => ['required', 'string', 'in:vnome'],
            'source.account_id'           => ['required', 'string'],
            'source.phone_number_id'      => ['nullable', 'string'],

            'message'                     => ['required', 'array'],
            'message.id'                  => ['required', 'string'],
            'message.timestamp'           => ['required', 'integer'],
            'message.chat'                => ['required', 'array'],
            'message.chat.id'             => ['required', 'string'],
            'message.chat.type'           => ['required', 'string', 'in:group,private'],
            'message.from'                => ['required', 'string'],
            'message.author'              => ['nullable', 'string'],
            'message.type'                => ['required', 'string', 'in:text,image,audio,video,document,sticker,location,contacts,interactive,unknown'],
            'message.text'                => ['nullable', 'string'],
            'message.media'               => ['nullable', 'array'],
            'message.media.id'            => ['nullable', 'string'],
            'message.media.mime'          => ['nullable', 'string'],
            'message.media.size'          => ['nullable', 'integer'],
            'message.media.sha256'        => ['nullable', 'string'],
            'message.media.url'           => ['nullable'],
            'message.media.filename'      => ['nullable', 'string'],
            'message.media.width'         => ['nullable', 'integer'],
            'message.media.height'        => ['nullable', 'integer'],
            'message.media.duration_ms'   => ['nullable', 'integer'],

            'message.context'             => ['nullable', 'array'],
            'message.context.reply_to'    => ['nullable'],
            'message.context.mentions'    => ['nullable', 'array'],
            'message.extras'              => ['nullable', 'array'],
        ];

        $v = Validator::make($json, $rules);
        if ($v->fails()) {
            return response()->json([
                'error'   => 'schema_validation',
                'details' => $v->errors()->toArray(),
            ], 422);
        }

        return $next($request);
    }
}
