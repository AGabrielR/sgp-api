<?php

namespace App\Http\Controllers;

use App\Domain\Services\ProjectService;
use App\Http\Requests\Project\CreateProjectRequest;
use App\Http\Requests\Project\StartsEvaluationRequest;
use App\Http\Resources\Project\CreateProjectResource;
use App\Http\Resources\Project\StartProjectEvaluationResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * @group Project
 *
 * APIs for Projects
 */
class ProjectController extends Controller
{
    public function __construct(
        private ProjectService $projectService,
    ) {}

    /**
     * Create
     *
     * @bodyParam project_code string required Código do projeto. Example: MDIS-1
     * @bodyParam title string required Título do Projeto. Example: DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS
     * @bodyParam advisor_professor object required Informações do professor orientador
     * @bodyParam advisor_professor.name string required Nome do professor orientador. Example: Kauana Santos de Lima Cipriano
     * @bodyParam advisor_professor.email string required Email do professor orientador. Example: kauana@teste.com
     * @bodyParam co_advisor_professor object optional Informações do professor co-orientador (caso haja, se não, não precisa enviar)
     * @bodyParam co_advisor_professor.name string required Nome do professor co-orientador. Example: Antonio Gabriel
     * @bodyParam co_advisor_professor.email string required Email do professor co-orientador. Example: antonio@teste.com
     * @bodyParam institution string required Nome da instituição dos alunos e professor do projeto. Example: FEC - Fundação Educacional de Coxim
     * @bodyParam project_teaching_level_id int required Nível de ensino do projeto. Example: 1
     * @bodyParam students_name string[] required Array com os nomes dos estudantes. Example: [
     *      "Aluno de teste primeiro",
     *      "Aluno de teste segundo",
     *      "Aluno de teste terceiro",
     *      "Aluno de teste quarto",
     *      "Aluno de teste quinto"
     * ]
     * @bodyParam event_uuid string required Uuid do evento selecionado. Example: 6e54a1a8-99ec-45a1-9c9e-61c01f89117b
     * @bodyParam knowledge_area_id int required Id da área de conhecimento do projeto. Example: 1
     * @bodyParam project_category_id int required Id da categoria do projeto. Example: 1
     *
     * @response 200 {
     *      "message": "Projeto inserido no sistema!",
     *      "data": {
     *          "uuid": "9a1cd24f-2ac3-4b94-b42d-7586e683a40d",
     *          "code": "MDIS-1",
     *          "title": "DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS",
     *          "institution": "FEC - Fundação Educacional de Coxim",
     *          "advisor_professor": {
     *              "uuid": "9a1cd1bc-dcb6-4404-a7c4-c75bf9a062d2",
     *              "name": "Kauana Santos de Lima Cipriano",
     *              "email": "kauana@teste.com"
     *          },
     *          "students": [
     *              "Aluno de teste primeiro",
     *              "Aluno de teste segundo",
     *              "Aluno de teste terceiro",
     *              "Aluno de teste quarto",
     *              "Aluno de teste quinto"
     *          ],
     *          "event": {
     *              "uuid": "6e54a1a8-99ec-45a1-9c9e-61c01f89117b",
     *              "description": "Fecitecx 2023"
     *          },
     *          "category": {
     *              "id": 1,
     *              "description": "Pesquisa Científica"
     *          },
     *          "teaching_level": {
     *              "id": 1,
     *              "description": "Ensino Fundamental"
     *          },
     *          "knowledge_area": {
     *              "id": 5,
     *              "description": "Multidisciplinar"
     *          }
     *      }
     * }
     */
    public function create(CreateProjectRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $project = $this->projectService->create($data);

            return $this->buildSuccessResponse(__('message.project.created'), new CreateProjectResource($project));
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (UnprocessableEntityHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Start Evaluation
     *
     * @response 200 {
     *      "message": "Avaliação do projeto iniciada!",
     *      "data": [
     *          {
     *              "id": 1,
     *              "title": "Outros",
     *              "sub_criteria": [
     *                  {
     *                      "id": 1,
     *                      "question": "Banner",
     *                      "required": true
     *                  },
     *                  {
     *                      "id": 2,
     *                      "question": "Relatório do trabalho",
     *                      "required": true
     *                  },
     *                  {
     *                      "id": 3,
     *                      "question": "Inovação Tecnológica",
     *                      "required": false
     *                  }
     *              ]
     *          }
     *      ]
     * }
     *
     * @response 401 { "message": "Você possui um projeto na área Multidisciplinar, portanto não pode avaliar projetos nessa área!" }
     */
    public function startsEvaluation(StartsEvaluationRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $questions = $this->projectService->startProjectEvaluation(
                $data['project_code'],
                $data['project_uuid'],
            );
            return $this->buildSuccessResponse(
                __('message.project.evaluation.started'),
                StartProjectEvaluationResource::collection($questions)
            );
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}