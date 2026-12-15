<?php

namespace App\Http\Controllers;

use App\Services\CensusService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TvController extends Controller
{
    public function __construct(private readonly CensusService $census) {}

    public function __invoke(Request $request, ?string $board = null): Response
    {
        $boards = config('hospital.boards');
        $slug = $board ?? array_key_first($boards);

        abort_unless(array_key_exists($slug, $boards), 404);

        $census = $this->census->board($boards[$slug]['wards']);

        return Inertia::render('Tv/Board', [
            'board' => [
                'slug' => $slug,
                'label' => $boards[$slug]['label'],
            ],
            'boards' => collect($boards)
                ->map(fn (array $config, string $key): array => ['slug' => $key, 'label' => $config['label']])
                ->values()
                ->all(),
            'census' => $census,
            'refreshSeconds' => (int) config('hospital.tv_refresh_seconds'),
        ]);
    }
}
