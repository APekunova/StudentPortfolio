<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\db\Query;
use app\models\PortfolioItem;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\MethodNotAllowedHttpException;

class AdminPortfolioController extends Controller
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
        $items = (new Query())
            ->select([
                'id' => 'portfolio_item.id',
                'title' => 'portfolio_item.title',
                'description' => 'portfolio_item.description',
                'category' => 'portfolio_category.name',
                'file_name' => 'portfolio_item.file_name',
                'full_name' => 'user.full_name',
                'student_book' => 'user.student_book'])
            ->from('portfolio_item')
            ->innerJoin('user', 'portfolio_item.user_id = user.id')
            ->innerJoin('portfolio_category', 'portfolio_item.category_id = portfolio_category.id')
            ->all();

            return $this->render('index', ['items' => $items]);
    }

    public function actionView(int $id): Response
    {
        $item = PortfolioItem::findOne([
            'id' => $id,
        ]);

        if (!$item)
        {
            throw new NotFoundHttpException('Файл не найден.');
        }

        $storagePath = Yii::getAlias('@app/storage/portfolio/' . $item->storage_key);

        if (!is_file($storagePath))
        {
            throw new NotFoundHttpException('Файл не найден.');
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
            throw new MethodNotAllowedHttpException();
        }
        
        $item = PortfolioItem::findOne([
            'id' => $id ]);

        if (!$item)
        {
            throw new NotFoundHttpException('Файл не найден.');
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