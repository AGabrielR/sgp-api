<?php

namespace App\Domain\Enum;

use App\Domain\Traits\EnumArrayTrait;

enum EvaluationCriterionEnum: int
{
    use EnumArrayTrait;

    case PROBLEM_HYPOTHESIS              = 1;
    case DATA_COLLECTION_METHODOLOGY     = 2;
    case FINAL_CONSIDERATIONS            = 3;
    case PROBLEM                         = 4;
    case PROJECT_PREPARATION_METHODOLOGY = 5;
    case PRODUCT_PROCESS                 = 6;
    case OTHER                           = 7;

    public function name(): string
    {
        return match ($this) {
            self::PROBLEM_HYPOTHESIS              => 'Problema/Hipótese',
            self::DATA_COLLECTION_METHODOLOGY     => 'Coleta de dados/Metodologia',
            self::FINAL_CONSIDERATIONS            => 'Considerações Finais',
            self::PROBLEM                         => 'Problema',
            self::PROJECT_PREPARATION_METHODOLOGY => 'Elaboração do Projeto/Metodologia',
            self::PRODUCT_PROCESS                 => 'Produto/Processo',
            self::OTHER                           => 'Outro',
        };
    }

    public function category(): ?ProjectCategoryEnum
    {
        return match ($this) {
            self::PROBLEM_HYPOTHESIS,
            self::DATA_COLLECTION_METHODOLOGY,
            self::FINAL_CONSIDERATIONS => ProjectCategoryEnum::SCIENTIFIC_RESEARCH,
            self::PROBLEM,
            self::PROJECT_PREPARATION_METHODOLOGY,
            self::PRODUCT_PROCESS      => ProjectCategoryEnum::TECHNOLOGICAL_RESEARCH,
            self::OTHER                => null,
        };
    }


}
