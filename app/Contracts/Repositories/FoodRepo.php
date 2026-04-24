<?php 
namespace App\Contracts\Repositories;

use App\Models\Food;
use App\Contracts\Interfaces\FoodInterface;


class FoodRepo extends BaseRepo implements FoodInterface
{
    public function __construct(Food $model)
    {
        $this->model = $model;
    }

    public function index(int $perPage = 10, int $page = 1, array $filters = []): mixed
    {
        $query = $this->model->query();

        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

   public function show(mixed $id): mixed
    {
        return $this->model
            ->query()
            ->select('id', 'name', 'description', 'price', )
            ->findOrFail($id);
    }
    
}