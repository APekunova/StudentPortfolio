<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\PortfolioCategory;
use app\models\PortfolioItemForm;
use app\models\PortfolioItem;
use yii\web\UploadedFile;
use yii\web\Response;

class PortfolioController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action)
                        {
                            return Yii::$app->user->identity->getRole() === 'student';
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionCreate(): string|Response
    {
        $model = new PortfolioItemForm();
        $categories = PortfolioCategory::find()->all();

        if ($model->load(Yii::$app->request->post()))
        {
            $model->file = UploadedFile::getInstance($model, 'file');

            if ($model->validate())
            {
                $storageKey = Yii::$app->security->generateRandomString() . '.' . $model->file->extension;
                $storagePath = Yii::getAlias('@app/storage/portfolio/' . $storageKey);

                if ($model->file->saveAs($storagePath))
                {
                    $item = new PortfolioItem();
                    $item->user_id = Yii::$app->user->id;
                    $item->category_id = $model->category_id;
                    $item->title = $model->title;
                    $item->description = $model->description;
                    $item->file_name = $model->file->name;
                    $item->file_type = $model->file->type;
                    $item->storage_key = $storageKey;

                    if ($item->save())
                    {
                        Yii::$app->session->setFlash('success', 'Файл добавлен в портфолио.');
                        return $this->redirect(['create']);
                    }
                    else
                    {
                        unlink($storagePath);
                        $model->addErrors($item->getErrors());
                    }
                }
                else
                {
                    Yii::$app->session->setFlash('error', 'Не удалось добавить файл в портфолио.');
                }
            }
        }


        return $this->render('create',
        ['model' => $model,
        'categories' => $categories]);
    }

    public function actionIndex(): string
    {
        $items = PortfolioItem::find()->where(['user_id' => Yii::$app->user->id])->all();

        return $this->render('index', ['items' => $items]);
    }

    public function actionView(int $id): Response
    {
        $item = PortfolioItem::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id,
        ]);

        if (!$item)
        {
            throw new \yii\web\NotFoundHttpException('Файл не найден.');
        }

        $storagePath = Yii::getAlias('@app/storage/portfolio/' . $item->storage_key);

        if (!is_file($storagePath))
        {
            throw new \yii\web\NotFoundHttpException('Файл не найден.');
        }

        return Yii::$app->response->sendFile(
            $storagePath,
            $item->file_name,
            ['inline' => true]
        );
    }

    public function actionDelete(int $id): Response
    {
        if (!Yii::$app->request->isPost)
        {
            throw new \yii\web\MethodNotAllowedHttpException();
        }
        
        $item = PortfolioItem::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id,
        ]);

        if (!$item)
        {
            throw new \yii\web\NotFoundHttpException('Файл не найден.');
        }

        $storagePath = Yii::getAlias('@app/storage/portfolio/' . $item->storage_key);

        if ($item->delete() !== false)
        {
            if (is_file($storagePath))
            {
                unlink($storagePath);
            }

            Yii::$app->session->setFlash('success', 'Файл удалён из портфолио.');
        }

        return $this->redirect(['index']);
    }
}