<?php

namespace App\Http\Controllers;

use App\Models\Click;
use App\Support\Outbound;
use App\Support\Traffic;
use Illuminate\Http\Request;

class OutboundController extends Controller
{
    public function __invoke(Request $request, string $kind, string $id)
    {
        abort_unless(isset(Outbound::KINDS[$kind]), 404);

        [$model, $column, $nameColumn] = Outbound::KINDS[$kind];

        $record = $model::find($id);
        $url = $record?->{$column};

        abort_unless($url && preg_match('#^https?://#i', $url), 404);

        if (! Traffic::isBot($request) && ! $request->user() && ! in_array($request->ip(), config('visitors.ignore_ips'), true)) {
            try {
                Click::create([
                    'kind' => $kind,
                    'item_id' => $id,
                    'label' => $nameColumn ? mb_substr((string) $record->{$nameColumn}, 0, 255) : null,
                    'source' => Traffic::source($request),
                    'device' => Traffic::device($request),
                    'visitor_hash' => Traffic::hash($request),
                ]);
            } catch (\Throwable $e) {
                report($e); // pencatatan tidak boleh menghalangi pengunjung menuju tujuannya
            }
        }

        return redirect()->away($url)->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex');
    }
}
