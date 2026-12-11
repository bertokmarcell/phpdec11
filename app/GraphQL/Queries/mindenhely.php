<?php
namespace App\GraphQL\Queries;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
final class mindenhely
{
    public function __invoke($_, array $args): array
    {
        $user = Auth::guard('sanctum')->user();
        if (! $user || $user->role !== 'admin') {
            throw new AuthorizationException('Nincs jogosultságod a lekérdezés futtatásához (csak adminoknak).');
        }
        $rows = DB::select('SELECT * FROM places');
        return array_map(fn ($row) => (array) $row, $rows);
    }
}