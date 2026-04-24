<?php 
namespace App\Http\Controllers;

use App\Contracts\Interfaces\FoodInterface;
use App\Helpers\BaseResponse;
use Throwable;
use App\Helpers\ExceptionMapper;
use Illuminate\Http\Request;
use App\Request\FoodRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\FoodResource;
use App\Models\Food;

class FoodController extends Controller
{
    public function __construct(private FoodInterface $foodRepo)
    {
    }


    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 5;
        $page = $request->page ?? 1;
        try{
            $foods = $this->foodRepo->index(
                (int) $perPage,
                (int) $page,
                $request->only(['name', 'description', 'price'])
                );
                return BaseResponse::Paginate(
                    'Foods retrieved successfully',
                    FoodResource::collection($foods),
                    200,
                    $foods
                );
            
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function store(FoodRequest $request)
    {
        DB::beginTransaction();
        try{
            $food = $this->foodRepo->store($request->validated());
            DB::commit();
            return BaseResponse::Success(
                'Food created successfully',
                FoodResource::make($food),
                201
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function update(FoodRequest $request, $id)
    {
        DB::beginTransaction();
        try{
            $food = $this->foodRepo->update($id, $request->validated());
            DB::commit();
            return BaseResponse::Success(
                'Food updated successfully',
                FoodResource::make($food),
                200
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function show(string $id)
    {
        try{
            $food = $this->foodRepo->show($id);
            return BaseResponse::Success(
                'Food retrieved successfully',
                FoodResource::make($food) ,
                200
            );
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try{
            $this->foodRepo->delete($id);
            DB::commit();
            return BaseResponse::Success(
                'Food deleted successfully',
                null,
                200
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }
}