<?php

namespace App\Http\Controllers;

use App\Domain\Services\EvaluationService;
use App\Http\Requests\Evaluation\ChangeEvaluationStatusRequest;
use App\Http\Requests\Evaluation\CreateEvaluationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/**
 * @group Evaluation
 * APIs for Evaluation
 */
class EvaluationController extends Controller
{
    public function __construct(
        private EvaluationService $evaluationService,
    ){}

    /**
     * Create Evaluation
     *
     * @bodyParam validation_code string required Código de validação para o projeto o qual vai ser avaliado (cinco primeiros caracteres do MD5 do código). Example: d2c2e
     * @bodyParam project_uuid string required Uuid do projeto o qual vai ser avaliado. Example: 9a24b77b-3915-421a-9a38-64e6c87debf2
     * @bodyParam evaluations object[] required Array com os objetos das avaliações.
     * @bodyParam evaluations[].sub_criterion_id integer required Id do sub critério que está sendo avaliado. Example: 1
     * @bodyParam evaluations[].score number required Valor da avaliação com 0 até duas casas decimais. Example: 9.75
     *
     * @response 200 { "message": "Avaliação salva no sistema!", "data": [] }
     *
     * @response 401 { "message": "Você possui um projeto na área Multidisciplinar, portanto não pode avaliar projetos nessa área!" }
     *
     */
    public function create(CreateEvaluationRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $this->evaluationService->createEvaluations($data);
            return $this->buildSuccessResponse(__('message.project.evaluation.created'), []);
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        }
    }

    /**
     * Change Evaluation Status
     *
     * @bodyParam project_uuid string required Uuid do projeto o qual vai ser alterada a avaliação. Example: 9a24b77b-3915-421a-9a38-64e6c87debf2
     * @bodyParam created_uuid string required Uuid da avaliação que vai ser ativa/inativa. Example: 9a2a2e21-b349-4514-a572-f15d6dbd36b8
     *
     * @response 200 { "message": "Status da avaliação alterado!", "data": [] }
     *
     */
    public function changeStatus(ChangeEvaluationStatusRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['event_uuid'] = getRedisSession()['event']['event_uuid'];


            DB::beginTransaction();
                $this->evaluationService->changeEvaluationStatus($data);
            DB::commit();
            return $this->buildSuccessResponse(__('message.project.evaluation.status_changed'), []);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}