<?php 
namespace App\Contracts\Interfaces;

interface FoodInterface extends BaseInterface
{
     public function index(int $perPage = 10, int $page = 1, array $filters = []);
}