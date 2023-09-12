<?php

namespace App\Http\Controllers;

use App\Domain\Services\ProjectCategoryService;
use Illuminate\Http\JsonResponse;

/**
 * @group Project
 *
 * APIs for Projects
 */
class ProjectCategoryController extends Controller
{
    public function __construct(
        private ProjectCategoryService $projectCategoryService
    ){}

    /**
     * List available project categories
     *
     * @response 200 {
     *      "message": "Categorias listadas!",
     *      "data": [
     *          {
     *              "id": 1,
     *              "description": "Pesquisa Científica"
     *          },
     *          {
     *              "id": 2,
     *              "description": "Pesquisa Tecnológica"
     *          }
     *      ]
     * }
     */
    public function list(): JsonResponse
    {
        try {
            $projectCategories = $this->projectCategoryService->list();
            return $this->buildSuccessResponse(__('message.project.category.listed'), $projectCategories);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}