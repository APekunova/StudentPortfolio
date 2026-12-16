<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\User;
use app\models\PortfolioItem;
use app\models\PortfolioCategory;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\db\Query;

class TeacherController extends Controller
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
                            return Yii::$app->user->identity->getRole() === 'teacher';
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $students = User::find()->where(['role' => 'student'])->all();

        return $this->render('index', ['students' => $students]);
    }

    public function actionPortfolio(int $id): string
    {
        $student = User::findOne(['id' => $id, 'role' => 'student']);

        if (!$student)
        {
            throw new NotFoundHttpException('Студент не найден.');
        }

        $items = PortfolioItem::find()->where(['user_id' => $student->id])->all();

        return $this->render('portfolio',
        ['student' => $student,'items' => $items]);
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

    public function actionStatistics(): string
    {
        $statistics = (new Query())
            ->select([
                'id' => 'portfolio_category.id',
                'category' => 'portfolio_category.name',
                'total' => 'COUNT(portfolio_item.id)'])
            ->from('portfolio_category')
            ->innerJoin('portfolio_item', 'portfolio_item.category_id = portfolio_category.id')
            ->groupBy('portfolio_category.id')
            ->all();

        return $this->render('statistics', ['statistics' => $statistics]);
    }

    public function actionStatisticsCategory(int $id): string
    {
        $category = PortfolioCategory::findOne($id);

        if (!$category)
        {
            throw new NotFoundHttpException('Категория не найдена.');
        }
        $items = (new Query())
            ->select([
                'id' => 'portfolio_item.id',
                'title' => 'portfolio_item.title',
                'description' => 'portfolio_item.description',
                'full_name' => 'user.full_name',
                'student_book' => 'user.student_book'])
            ->from('portfolio_item')
            ->innerJoin('user', 'portfolio_item.user_id = user.id')
            ->where(['portfolio_item.category_id' => $id])
            ->all();

        return $this->render('statisticsCategory', ['category' => $category, 'items' => $items]);
    }
}