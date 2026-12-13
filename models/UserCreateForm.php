<?php

declare(strict_types=1);

namespace app\models;
use app\models\User;
use yii\base\Model;

class UserCreateForm extends Model
{
    public string $username = '';
    public string $password = '';
    public string $full_name = '';
    public string $role = 'student';
    public string $student_book = '';

     public function rules(): array
    {
        return [
            [['username', 'password', 'full_name', 'role'], 'required'],

            ['username', 'string', 'max' => 50],
            ['full_name', 'string', 'max' => 150],
            ['password', 'string', 'min' => 8],
            ['student_book', 'string', 'max' => 50],

            ['username', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'username'],
            ['student_book', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'student_book'],

            ['role', 'in', 'range' => ['student', 'teacher', 'admin']],

            ['student_book', 'required', 
                'when' => function ($model)
                {
                    return $model->role === 'student';
                },

                'whenClient' => "function () { return $('#usercreateform-role').val() === 'student'}",
            ],
        ];
    }
}