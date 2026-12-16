<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\PortfolioCategory;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use app\models\PortfolioItem;

class AdminCategoryController extends Controller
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
                            return Yii::$app->user->identity->getRole() === 'admin';
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $categories = PortfolioCategory::find()->all();
        return $this->render('index', ['categories' => $categories]);
    }

    public function actionCreate(): string|Response
    {
        $category = new PortfolioCategory();
        if ($category->load(Yii::$app->request->post()) &&  $category->save())
        {
             Yii::$app->session->setFlash('success', 'Категория добавлена.');
            return $this->redirect(['index']);

        }

        return $this->render('create', ['category' => $category]);
    }

    public function actionUpdate($id): string|Response
    {
        $category = PortfolioCategory::findOne($id);
         if (!$category)
        {
            throw new NotFoundHttpException('Категория не найдена.');
        }

        if ($category->load(Yii::$app->request->post()) &&  $category->save())
        {
             Yii::$app->session->setFlash('success', 'Категория изменена.');
            return $this->redirect(['index']);

        }

        return $this->render('update', ['category' => $category]);
    }

    public function actionDelete($id): Response
    {
        if (!Yii::$app->request->isPost)
        {
            throw new MethodNotAllowedHttpException();
        }

        $category = PortfolioCategory::findOne($id);

        if (!$category)
        {
            throw new NotFoundHttpException('Категория не найдена.');
        }

        $itemsCount = PortfolioItem::find()->where(['category_id' => $id])->count();

        if ($itemsCount > 0)
        {
            Yii::$app->session->setFlash('error',
                'Нельзя удалить категорию, так как к ней привязаны материалы студентов.');

            return $this->redirect(['index']);
        }

        $category->delete();

        Yii::$app->session->setFlash('success', 'Категория успешно удалена.');

        return $this->redirect(['index']);
    }
}