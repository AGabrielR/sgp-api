<?php

namespace App\Http\Controllers;

use App\Domain\Export\BasicInfoProjectsExport;
use App\Domain\Export\BestProjectsExport;
use App\Domain\Export\EvaluatorsExport;
use App\Domain\Services\ProjectService;
use App\Http\Requests\Project\CreateProjectRequest;
use App\Http\Requests\Project\StartsEvaluationRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\Project\CreateProjectResource;
use App\Http\Resources\Project\ListProjectAdminResourceCollection;
use App\Http\Resources\Project\ListProjectEvaluatorResource;
use App\Http\Resources\Project\ShowProject\ShowProjectAdminResource;
use App\Http\Resources\Project\ShowProject\ShowProjectResource;
use App\Http\Resources\Project\StartProjectEvaluationResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Illuminate\Support\Facades\DB;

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
     * @bodyParam project_code string Código do projeto. Example: MDIS-1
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
            DB::beginTransaction();
            $data = $request->validated();

            $project = $this->projectService->create($data);

            DB::commit();
            return $this->buildSuccessResponse(__('message.project.created'), new CreateProjectResource($project));
        } catch (UnauthorizedHttpException $exception) {
            DB::rollback();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (UnprocessableEntityHttpException $exception) {
            DB::commit();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $exception) {
            DB::commit();
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Update
     *
     * @bodyParam project_code string Código do projeto. Example: MDIS-1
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
     *      "message": "Projeto atualizado no sistema!",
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
    public function update(UpdateProjectRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $data = $request->validated();

            $project = $this->projectService->update($data);
            DB::commit();
            return $this->buildSuccessResponse(__('message.project.updated'), new CreateProjectResource($project));
        } catch (UnauthorizedHttpException $exception) {
            DB::rollback();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (UnprocessableEntityHttpException $exception) {
            DB::rollback();
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $exception) {
            DB::rollback();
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
                StartProjectEvaluationResource::collection($questions),
            );
        } catch (UnauthorizedHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    public function listEvaluationStarted(): JsonResponse
    {
        try {
            $evaluations = $this->projectService->listEvaluationStarted();

            return $this->buildSuccessResponse(
                __('message.project.listed'),
                ListProjectEvaluatorResource::collection($evaluations),
            );
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * ListProjects
     *
     * @queryParam perPage int Define a quantidade de projetos por página (Usado apenas para usuário ADM). Example: 20
     * @queryParam page int Define a página da listagem (Usado apenas para usuário ADM). Example: 1
     *
     * @response 200 scenario="Usuário com função de administrador"
     * {
     *      "message": "Projetos Listados!",
     *      "data": [
     *          {
     *              "uuid": "9a24b77b-3915-421a-9a38-64e6c87debf2",
     *              "code": "MDIS-1",
     *              "title": "DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS",
     *              "teaching_level": "Ensino Fundamental",
     *              "knowledge_area": "Multidisciplinar",
     *              "category": "Pesquisa Científica",
     *              "evaluations_quantity": 2,
     *              "average": 9
     *          },
     *          {
     *              "uuid": "9a269eb5-64f0-4d70-9378-ce4990c1ed5f",
     *              "code": "CBS-1",
     *              "title": "A PRáTICA DE EXERCíCIO OU ATIVIDADE FíSICA REGULAR E A RELAçãO COM O PESO IDEAL DOS ALUNOS DE 9º ANO EM UMA ESCOLA DA REDE MUNICIPAL DE CHAPADãO DO SUL",
     *              "teaching_level": "Ensino Fundamental",
     *              "knowledge_area": "Ciências Biológicas e da Saúde",
     *              "category": "Pesquisa Científica",
     *              "evaluations_quantity": 0,
     *              "average": 0
     *          }
     *      ],
     *      "meta": {
     *          "pages": 1,
     *          "count": 2,
     *          "per_page": 15,
     *          "current_page": 1,
     *          "first": 1,
     *          "last": 2,
     *          "total": 2
     *      },
     *      "links": {
     *          "first_page": "http://localhost/api/project?page=1",
     *          "last_page": "http://localhost/api/project?page=1",
     *          "previous": null,
     *          "next": null
     *      }
     * }
     *
     * @response 200 scenario="Usuário com função de avaliador"
     * {
     *      "message": "Projetos Listados!",
     *      "data": [
     *          {
     *              "uuid": "9a24b77b-3915-421a-9a38-64e6c87debf2",
     *              "title": "DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS"
     *          },
     *          {
     *              "uuid": "9a26adb6-e0df-480b-8272-924b7adb19e7",
     *              "title": "A PRÁTICA DE EXERCÍCIO OU ATIVIDADE FÍSICA REGULAR E A RELAÇÃO COM O PESO IDEAL DOS ALUNOS DE 9º ANO EM UMA ESCOLA DA REDE MUNICIPAL DE CHAPADÃO DO SUL"
     *          }
     *      ]
     * }
     */
    public function listProjects(): JsonResponse
    {
        $perPage  = request()->query('perPage');
        $page     = request()->query('page');
        $projects = $this->projectService->list($perPage, $page);
        $isAdmin  = getRedisSession()['role']['is_admin'];

        $projects = $isAdmin ? new ListProjectAdminResourceCollection($projects) : ListProjectEvaluatorResource::collection($projects);

        return $this->buildSuccessResponse(__('message.project.listed'), $projects);
    }

    /**
     * ShowProject
     *
     * @urlParam project_uuid string required O projeto a ser detalhado. Example: 9a24b77b-3915-421a-9a38-64e6c87debf2
     *
     * @response 200 scenario="Usuário com função de administrador"
     * {
     *      "message": "Projeto encontrado!",
     *      "data": {
     *          "uuid": "9a24b77b-3915-421a-9a38-64e6c87debf2",
     *          "code": "MDIS-1",
     *          "title": "DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS",
     *          "advisor_professor": "Kauana Santos de Lima Cipriano",
     *          "co_advisor_professor": "Kauana Santos de Lima Cipriano",
     *          "institution": "FEC - Fundação Educacional de Coxim",
     *          "teaching_level": "Ensino Fundamental",
     *          "students_name": [
     *              "Aluno de teste primeiro",
     *              "Aluno de teste segundo",
     *              "Aluno de teste terceiro",
     *              "Aluno de teste quarto",
     *              "Aluno de teste quinto"
     *          ],
     *          "knowledge_area": "Multidisciplinar",
     *          "category": "Pesquisa Científica",
     *          "average": 9,
     *          "evaluations": [
     *              {
     *                  "average": 9,
     *                  "uuid": "da4d0039-6b0f-4d98-90e6-12f2bbb31765",
     *                  "active": true,
     *                  "created_by": "Coordenação de Pesquisa e Inovação",
     *                  "criterion": {
     *                      "4": [
     *                          {
     *                              "criterion_id": 4,
     *                              "criterion_description": "Problema",
     *                              "sub_criterion_id": 1,
     *                              "question": "Definição clara do problema",
     *                              "score": 9
     *                          }
     *                          ],
     *                      "1": [
     *                          {
     *                              "criterion_id": 1,
     *                              "criterion_description": "Problema/Hipótese",
     *                              "sub_criterion_id": 2,
     *                              "question": "Alternativas de solução relacionando com teorias e conceitos tecnológicos",
     *                              "score": 9
     *                          }
     *                      ]
     *                  }
     *              }
     *          ]
     *      }
     * }
     *
     * @response 200 scenario="Usuário com função de avaliador"
     *  {
     *      "message": "Projeto encontrado!",
     *      "data": {
     *          "uuid": "9a24b77b-3915-421a-9a38-64e6c87debf2",
     *          "code": "MDIS-1",
     *          "title": "DESENVOLVIMENTO DE CALCULADORA EM PYTHON PARA CÁLCULOS TOPOGRÁFICOS",
     *          "advisor_professor": "Kauana Santos de Lima Cipriano",
     *          "co_advisor_professor": "Kauana Santos de Lima Cipriano",
     *          "institution": "FEC - Fundação Educacional de Coxim",
     *          "teaching_level": "Ensino Fundamental",
     *          "students_name": [
     *              "Aluno de teste primeiro",
     *              "Aluno de teste segundo",
     *              "Aluno de teste terceiro",
     *              "Aluno de teste quarto",
     *              "Aluno de teste quinto"
     *          ],
     *          "knowledge_area": "Multidisciplinar",
     *          "category": "Pesquisa Científica"
     *      }
     *  }
     */

    public function showProject(string $projectUuid): JsonResponse
    {
        try {
            $project = $this->projectService->show($projectUuid);

            $project = getRedisSession()['role']['is_admin'] ? new ShowProjectAdminResource($project) : new ShowProjectResource($project);

            return $this->buildSuccessResponse(__('message.project.found'), $project);
        } catch (NotFoundHttpException $exception) {
            return $this->buildErrorResponse($exception->getMessage(), Response::HTTP_NOT_FOUND);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }

    }

    /**
     * Export Ranking
     *
     * @response 200 {
     *      "message": "Classificação de projetos exportada!",
     *      "data": {
     *          "url": "http://localhost/public/tmp/export/projects_ranking/projects_ranking_1695952183.csv"
     *      }
     * }
     */
    public function exportRanking(): JsonResponse
    {
        try {
            /** @var BestProjectsExport $projectsExport */
            $projectsExport = app(BestProjectsExport::class);
            $data['url']    = $projectsExport->generateDataAndExport();
            return $this->buildSuccessResponse(__('message.project.exported'), $data);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }

    /**
     * Export Evaluators
     *
     * @response 200 {
     *      "message": "Classificação de projetos exportada!",
     *      "data": {
     *          "url": "http://localhost/public/tmp/export/projects_ranking/projects_ranking_1695952183.csv"
     *      }
     * }
     */
    public function exportEvaluators(): JsonResponse
    {
        try {
            /** @var EvaluatorsExport $evaluatorsExport */
            $evaluatorsExport = app(EvaluatorsExport::class);
            $data['url']    = $evaluatorsExport->generateDataAndExport();
            return $this->buildSuccessResponse(__('message.evaluator.exported'), $data);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }


    /**
     * Export Basic Info
     *
     * @response 200 {
     *      "message": "Classificação de projetos exportada!",
     *      "data": {
     *          "url": "http://localhost/public/tmp/export/projects_ranking/projects_ranking_1695952183.csv"
     *      }
     * }
     */
    public function exportBasicInfo(): JsonResponse
    {
        try {
            /** @var BasicInfoProjectsExport $basicInfoExport */
            $basicInfoExport = app(BasicInfoProjectsExport::class);

            $data['url']     = $basicInfoExport->exportCsv();
            return $this->buildSuccessResponse(__('message.project.exported'), $data);
        } catch (\Exception $exception) {
            return $this->buildErrorResponse($exception->getMessage());
        }
    }
}