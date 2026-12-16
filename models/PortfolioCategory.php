<?php

declare(strict_types=1);

namespace app\models;
use yii\db\ActiveRecord;

class PortfolioCategory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%portfolio_category}}';
    }

    public function rules(): array
    {
        return [[['name'], 'required'],
            ['name', 'string', 'max' => 100],
            ['name', 'unique'],
            ['description', 'string'],
        ];
    }
}