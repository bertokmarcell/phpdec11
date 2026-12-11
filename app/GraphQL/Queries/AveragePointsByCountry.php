<?php

namespace App\GraphQL\Queries;

use App\Models\Result;
use Illuminate\Support\Facades\DB;

final readonly class AveragePointsByCountry
{
    public function __invoke($_, array $args): array
    {
        return Result::query()
            ->join('competitions', 'results.competition_id', '=', 'competitions.id')
            ->join('places', 'competitions.place_id', '=', 'places.id')
            ->select(
                'places.country',
                DB::raw('ROUND(AVG(results.point), 2) as average_point'),
                DB::raw('COUNT(results.id) as total_results')
            )
            ->groupBy('places.country')
            ->orderByDesc('average_point')
            ->get()
            ->toArray();
    }
}
