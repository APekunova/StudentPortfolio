<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public static function findIdentity($id): ?static
    {
        return static::findOne($id);
    }


    public static function findIdentityByAccessToken($token, $type = null): ?static
    {
        return null;
    }

    public static function findByUsername(string $username): ?static
    {
        return static::findOne(['username' => $username]);
    }

    public function getId(): int|string
    {
        return $this->id;
    }

    public function getAuthKey(): ?string
    {
        return null;
    }

    public function validateAuthKey($authKey): bool
    {
        return false;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
