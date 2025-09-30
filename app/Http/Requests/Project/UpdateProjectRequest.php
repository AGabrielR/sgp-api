<?php

namespace App\Http\Requests\Project;

use App\Domain\Enum\ProjectCategoryEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use App\Http\Requests\FormRequestAbstract;
use App\Models\KnowledgeArea;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequestAbstract
{
	protected function prepareForValidation()
    {
        $this->merge([
            'uuid'     => $this->project_uuid,
        ]);
    }

    public function rules(): array
    {
        $request            = request();
        $knowledgeArea      = $request->input('knowledge_area_id');
        $knowledgeAreas     = KnowledgeArea::all();
        $codePrefixesString = $knowledgeAreas->where('id', $knowledgeArea)->first()?->prefix;

        $request->mergeIfMissing([
            'co_advisor_professor' => $request->input('advisor_professor'),
        ]);

        return [
			'uuid'                       => 'required|uuid|exists:projects,uuid',
            'project_code'               => 'sometimes|string|starts_with:' . $codePrefixesString,
            'title'                      => 'required|string',
            'advisor_professor'          => 'required|array',
            'advisor_professor.name'     => 'required|string',
            'advisor_professor.email'    => 'required|email',
            'co_advisor_professor'       => 'sometimes|array',
            'co_advisor_professor.name'  => 'required_with:co_advisor_professor|string',
            'co_advisor_professor.email' => 'required_with:co_advisor_professor|email',
            'institution'                => 'required|string',
            'location'                   => 'sometimes|string',
            'project_teaching_level_id'  => [
                'required',
                'integer',
                Rule::in(ProjectTeachingLevelEnum::values()),
            ],
            'students_name'              => 'required|array',
            'event_uuid'                 => 'sometimes|uuid|exists:events,uuid',
            'knowledge_area_id'          => [
                'required',
                'integer',
                Rule::in($knowledgeAreas->pluck('id')->toArray()),
            ],
            'project_category_id'        => [
                'required',
                'integer',
                Rule::in(ProjectCategoryEnum::values()),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'project_code'               => 'Código do projeto',
            'title'                      => 'Título do projeto',
            'advisor_professor'          => 'Professor orientador',
            'advisor_professor.name'     => 'Nome do professor orientador',
            'advisor_professor.email'    => 'Email do professor orientador',
            'co_advisor_professor'       => 'Professor coorientador',
            'co_advisor_professor.name'  => 'Nome do professor coorientador',
            'co_advisor_professor.email' => 'Email do professor coorientador',
            'institution'                => 'Nome da Instituição',
            'project_teaching_level_id'  => 'Nível de ensino do projeto',
            'students_name'              => 'Nome dos Estudantes',
            'event_uuid'                 => 'Evento',
            'knowledge_area_id'          => 'Área de conhecimento do Projeto',
            'project_category_id'        => 'Categoria do Projeto',
        ];
    }
}