<?php

declare(strict_types=1);

namespace app\models;
use yii\base\Model;
use yii\web\UploadedFile;

class PortfolioItemForm extends Model
{
    public string $title = '';
    public string $description = '';
    public int|string|null $category_id = null;
    public UploadedFile|string|null $file = null;

    public function rules(): array
    {
        return [
            [['title', 'category_id', 'file'], 'required'],
            ['title', 'string', 'max' => 150],
            ['description', 'string'],
            ['category_id', 'integer'],
            ['file', 'file', 'extensions' => ['pdf', 'doc', 'docx', 'jpg', 'png'], 'maxSize' => 15 * 1024 * 1024],
        ];
    }
}