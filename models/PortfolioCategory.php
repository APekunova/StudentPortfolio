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
}