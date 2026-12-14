<?php

declare(strict_types=1);

namespace app\models;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

class PortfolioItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%portfolio_item}}';
    }

    public function getCategory():ActiveQuery
    {
        return $this->hasOne(PortfolioCategory::class, ['id' => 'category_id']);
    }
}