<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\User;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\UserCreateForm;
use yii\web\Response;

class AdminUserController extends Controller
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
        $users = User::find()->all();
        return $this->render('index', ['users' => $users]);
    }

    public function actionCreate(): string|Response
    {
        $model = new UserCreateForm();
        if ($model->load(Yii::$app->request->post()) &&  $model->validate())
        {
            $user = new User();
            $user->username = $model->username;
            $user->full_name = $model->full_name;
            $user->role = $model->role;
            $user->student_book = $model->student_book != '' ? $model->student_book : null;
            $user->password_hash = Yii::$app->security->generatePasswordHash($model->password);

            if ($user->save())
            {
                return $this->redirect(['index']);
            }

        }

        return $this->render('create', ['model' => $model]);
    }
}