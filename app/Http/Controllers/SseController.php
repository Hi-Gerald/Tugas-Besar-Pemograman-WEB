<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SseController extends Controller
{
    public function stream(Request $request): StreamedResponse
    {
        $response = new StreamedResponse(function () {
            @ob_end_flush();
            ignore_user_abort(true);
            set_time_limit(0);

            $last = Cache::get('power_consumption_last_update', 0);
            // Send initial event so clients can sync
            echo "event: init\n";
            echo 'data: ' . json_encode(['ts' => $last]) . "\n\n";
            flush();

            // Simple loop for ~60 seconds
            for ($i = 0; $i < 30; $i++) {
                $current = Cache::get('power_consumption_last_update', 0);
                if ($current !== $last) {
                    $last = $current;
                    echo "event: update\n";
                    echo 'data: ' . json_encode(['ts' => $last]) . "\n\n";
                    flush();
                }
                sleep(2);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
