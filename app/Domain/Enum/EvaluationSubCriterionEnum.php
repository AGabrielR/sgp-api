<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum EvaluationSubCriterionEnum: int
{
    use EnumArrayTrait;

    case PROBLEM_DEFINITION                            = 1;
    case SOLUTION_ALTERNATIVES_THEORY_CONCEPT          = 2;
    case ORIGINALITY_PROBLEM                           = 3;
    case SOCIAL_RELEVANCY_PROBLEM                      = 4;
    case SCIENTIFIC_TECHNOLOGICAL_KNOWLEDGE            = 5;
    case MATERIALS_METHODS                             = 6;
    case DATA_ANALYSIS_INTERPRETATIONS                 = 7;
    case PRODUCT_DEFINITION_PROCESS                    = 8;
    case PROTOTYPE_CONSTRUCTION_PROCESS_MANAGEMENT     = 9;
    case INITIAL_NECESSITY_RESPONSE                    = 10;
    case TECHNICAL_VIABILITY_COST_BENEFIT              = 11;
    case INNOVATION_LEVEL_SCIENTIFIC_TECHNICIAN_IMPACT = 12;
    case EXPANDED_SUMMARY                              = 13;
    case BANNER                                        = 14;
    case WORK_REPORT                                   = 15;
    case LOGBOOK                                       = 16;
    case AMBIENTAL_IMPACT                              = 17;
    case TECHNOLOGICAL_INNOVATION                      = 18;
    case THEME_DELIMITATION                            = 19;
    case HYPOTHESIS_PROBLEM_OBJECTIVE_RELATION         = 20;
    case FORMULATION_CLARITY                           = 21;
    case ORIGINALITY_PROBLEM_HYPOTHESIS                = 22;
    case SOCIAL_RELEVANCY_PROBLEM_HYPOTHESIS           = 23;
    case METHODOLOGY                                   = 24;
    case COLLECTION_INSTRUMENTS_SELECTION              = 25;
    case SAMPLE_SELECTION                              = 26;
    case DATA_ANALYSIS_INTERPRETATION                  = 27;
    case PROBLEM_RELATION_OBJECTIVES                   = 28;
    case RESULTS_PERTINENCE                            = 29;
    case HYPOTHESIS_ANALYSIS                           = 30;

    public function name(): string
    {
        return match ($this) {
            self::PROBLEM_DEFINITION                            => 'Definição clara do problema',
            self::SOLUTION_ALTERNATIVES_THEORY_CONCEPT          => 'Alternativas de solução relacionando com teorias e conceitos tecnológicos',
            self::ORIGINALITY_PROBLEM_HYPOTHESIS,
            self::ORIGINALITY_PROBLEM                           => 'Originalidade',
            self::SOCIAL_RELEVANCY_PROBLEM_HYPOTHESIS,
            self::SOCIAL_RELEVANCY_PROBLEM                      => 'Relevância Social',
            self::SCIENTIFIC_TECHNOLOGICAL_KNOWLEDGE            => 'Conhecimento Científico e Tecnológico',
            self::MATERIALS_METHODS                             => 'Materiais e Métodos',
            self::DATA_ANALYSIS_INTERPRETATIONS                 => 'Análises e Interpretações de Dados',
            self::PRODUCT_DEFINITION_PROCESS                    => 'Definição do Produto e/ou Processo',
            self::PROTOTYPE_CONSTRUCTION_PROCESS_MANAGEMENT     => 'Construção do Protótipo e/ou Gestão de Processo',
            self::INITIAL_NECESSITY_RESPONSE                    => 'Resposta à Necessidade Inicial',
            self::TECHNICAL_VIABILITY_COST_BENEFIT              => 'Viabilidade Técnica do Projeto/Custo-Benefício',
            self::INNOVATION_LEVEL_SCIENTIFIC_TECHNICIAN_IMPACT => 'Nível de Inovação/Impacto Técnico-Científico',
            self::EXPANDED_SUMMARY                              => 'Resumo Expandido',
            self::BANNER                                        => 'Banner',
            self::WORK_REPORT                                   => 'Relatório do trabalho',
            self::LOGBOOK                                       => 'Caderno de campo (diário de bordo)',
            self::AMBIENTAL_IMPACT                              => 'Impacto ambiental (caso se aplique)',
            self::TECHNOLOGICAL_INNOVATION                      => 'Inovação tecnológica (caso se aplique)',
            self::THEME_DELIMITATION                            => 'Delimitação do Tema',
            self::HYPOTHESIS_PROBLEM_OBJECTIVE_RELATION         => 'Relação Hipótese/Problema/Objetivo',
            self::FORMULATION_CLARITY                           => 'Clareza na Formulação',
            self::METHODOLOGY                                   => 'Metodologia Utilizada',
            self::COLLECTION_INSTRUMENTS_SELECTION              => 'Seleção/Aplicação de Instrumentos de Coleta',
            self::SAMPLE_SELECTION                              => 'Seleção da Amostra (Amostragem)',
            self::DATA_ANALYSIS_INTERPRETATION                  => 'Análise e Interpretação dos Dados',
            self::PROBLEM_RELATION_OBJECTIVES                   => 'Relação com o Problema e Objetivos',
            self::RESULTS_PERTINENCE                            => 'Pertinência com os Resultados',
            self::HYPOTHESIS_ANALYSIS                           => 'Análise a Partir das Hipóteses Elaboradas',

        };
    }

    public function criterion(): EvaluationCriterionEnum
    {
        return match ($this) {
            self::PROBLEM_DEFINITION,
            self::SOLUTION_ALTERNATIVES_THEORY_CONCEPT,
            self::ORIGINALITY_PROBLEM,
            self::SOCIAL_RELEVANCY_PROBLEM                      => EvaluationCriterionEnum::PROBLEM,
            self::SCIENTIFIC_TECHNOLOGICAL_KNOWLEDGE,
            self::MATERIALS_METHODS,
            self::DATA_ANALYSIS_INTERPRETATIONS                 => EvaluationCriterionEnum::PROJECT_PREPARATION_METHODOLOGY,
            self::PRODUCT_DEFINITION_PROCESS,
            self::PROTOTYPE_CONSTRUCTION_PROCESS_MANAGEMENT,
            self::INITIAL_NECESSITY_RESPONSE,
            self::TECHNICAL_VIABILITY_COST_BENEFIT,
            self::INNOVATION_LEVEL_SCIENTIFIC_TECHNICIAN_IMPACT => EvaluationCriterionEnum::PRODUCT_PROCESS,
            self::THEME_DELIMITATION,
            self::HYPOTHESIS_PROBLEM_OBJECTIVE_RELATION,
            self::FORMULATION_CLARITY,
            self::ORIGINALITY_PROBLEM_HYPOTHESIS,
            self::SOCIAL_RELEVANCY_PROBLEM_HYPOTHESIS           => EvaluationCriterionEnum::PROBLEM_HYPOTHESIS,
            self::METHODOLOGY,
            self::COLLECTION_INSTRUMENTS_SELECTION,
            self::SAMPLE_SELECTION,
            self::DATA_ANALYSIS_INTERPRETATION                  => EvaluationCriterionEnum::DATA_COLLECTION_METHODOLOGY,
            self::PROBLEM_RELATION_OBJECTIVES,
            self::RESULTS_PERTINENCE,
            self::HYPOTHESIS_ANALYSIS                           => EvaluationCriterionEnum::FINAL_CONSIDERATIONS,
            self::EXPANDED_SUMMARY,
            self::BANNER,
            self::WORK_REPORT,
            self::LOGBOOK,
            self::AMBIENTAL_IMPACT,
            self::TECHNOLOGICAL_INNOVATION                      => EvaluationCriterionEnum::OTHER,
        };
    }

    public function required(): bool
    {
        return match ($this) {
            self::AMBIENTAL_IMPACT,
            self::TECHNOLOGICAL_INNOVATION,
            self::EXPANDED_SUMMARY         => false,
            default                        => true,
        };
    }

    public static function getRequiredIdsByCategory(ProjectCategoryEnum $category): ?array
    {
        return match ($category) {
            ProjectCategoryEnum::TECHNOLOGICAL_RESEARCH =>
            [
                self::PROBLEM_DEFINITION->value,
                self::SOLUTION_ALTERNATIVES_THEORY_CONCEPT->value,
                self::ORIGINALITY_PROBLEM->value,
                self::SOCIAL_RELEVANCY_PROBLEM->value,
                self::SCIENTIFIC_TECHNOLOGICAL_KNOWLEDGE->value,
                self::MATERIALS_METHODS->value,
                self::DATA_ANALYSIS_INTERPRETATIONS->value,
                self::PRODUCT_DEFINITION_PROCESS->value,
                self::PROTOTYPE_CONSTRUCTION_PROCESS_MANAGEMENT->value,
                self::INITIAL_NECESSITY_RESPONSE->value,
                self::TECHNICAL_VIABILITY_COST_BENEFIT->value,
                self::INNOVATION_LEVEL_SCIENTIFIC_TECHNICIAN_IMPACT->value,
              //  self::EXPANDED_SUMMARY->value,
                self::BANNER->value,
                self::WORK_REPORT->value,
                self::LOGBOOK->value,
            ],
            ProjectCategoryEnum::SCIENTIFIC_RESEARCH    => [
                self::THEME_DELIMITATION->value,
                self::HYPOTHESIS_PROBLEM_OBJECTIVE_RELATION->value,
                self::FORMULATION_CLARITY->value,
                self::ORIGINALITY_PROBLEM_HYPOTHESIS->value,
                self::SOCIAL_RELEVANCY_PROBLEM_HYPOTHESIS->value,
                self::METHODOLOGY->value,
                self::COLLECTION_INSTRUMENTS_SELECTION->value,
                self::SAMPLE_SELECTION->value,
                self::DATA_ANALYSIS_INTERPRETATION->value,
                self::PROBLEM_RELATION_OBJECTIVES->value,
                self::RESULTS_PERTINENCE->value,
                self::HYPOTHESIS_ANALYSIS->value,
              //  self::EXPANDED_SUMMARY->value,
                self::BANNER->value,
                self::WORK_REPORT->value,
                self::LOGBOOK->value,
            ],
        };
    }

    public static function getRequiredNamesByCategory(ProjectCategoryEnum $category): ?array
    {
        return match ($category) {
            ProjectCategoryEnum::TECHNOLOGICAL_RESEARCH =>
            [
                self::PROBLEM_DEFINITION->name(),
                self::SOLUTION_ALTERNATIVES_THEORY_CONCEPT->name(),
                self::ORIGINALITY_PROBLEM->name(),
                self::SOCIAL_RELEVANCY_PROBLEM->name(),
                self::SCIENTIFIC_TECHNOLOGICAL_KNOWLEDGE->name(),
                self::MATERIALS_METHODS->name(),
                self::DATA_ANALYSIS_INTERPRETATIONS->name(),
                self::PRODUCT_DEFINITION_PROCESS->name(),
                self::PROTOTYPE_CONSTRUCTION_PROCESS_MANAGEMENT->name(),
                self::INITIAL_NECESSITY_RESPONSE->name(),
                self::TECHNICAL_VIABILITY_COST_BENEFIT->name(),
                self::INNOVATION_LEVEL_SCIENTIFIC_TECHNICIAN_IMPACT->name(),
             //   self::EXPANDED_SUMMARY->name(),
                self::BANNER->name(),
                self::WORK_REPORT->name(),
                self::LOGBOOK->name(),
            ],
            ProjectCategoryEnum::SCIENTIFIC_RESEARCH    => [
                self::THEME_DELIMITATION->name(),
                self::HYPOTHESIS_PROBLEM_OBJECTIVE_RELATION->name(),
                self::FORMULATION_CLARITY->name(),
                self::ORIGINALITY_PROBLEM_HYPOTHESIS->name(),
                self::SOCIAL_RELEVANCY_PROBLEM_HYPOTHESIS->name(),
                self::METHODOLOGY->name(),
                self::COLLECTION_INSTRUMENTS_SELECTION->name(),
                self::SAMPLE_SELECTION->name(),
                self::DATA_ANALYSIS_INTERPRETATION->name(),
                self::PROBLEM_RELATION_OBJECTIVES->name(),
                self::RESULTS_PERTINENCE->name(),
                self::HYPOTHESIS_ANALYSIS->name(),
               // self::EXPANDED_SUMMARY->name(),
                self::BANNER->name(),
                self::WORK_REPORT->name(),
                self::LOGBOOK->name(),
            ],
        };
    }
}
