<?php

namespace App\Http\Controllers;

use App\Domain\Services\ProjectTeachingLevelService;
use Illuminate\Http\JsonResponse;

/**
 * @group Project
 *
 * APIs for Projects
 */
class ProjectTeachingLevelController extends Controller
{
    public function __construct(
        private ProjectTeachingLevelService $projectTeachingLevelService,
    ){}

    /**
     *
     * List project teaching level
     *
     * @response 200 {
     *      "message": "Níveis de conhecimento listados!",
     *      "data": [
     *          {
     *              "id": 1,
     *              "description": "Ensino Fundamental"
     *          },
     *          {
     *              "id": 2,
     *              "description": "Ensino Médio"
     *          }
     *      ]
     * }
     */
    public function list(): JsonResponse
    {
        try {
            $teachingLevels = $this->projectTeachingLevelService->list();
            return $this->buildSuccessResponse(__('message.project.teaching_level.listed'), $teachingLevels);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}