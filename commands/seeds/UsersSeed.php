<?php

namespace app\commands\seeds;

use Yii;

class UsersSeed
{

    public static function run(): void
    {
        $users = [
            ['username' => 'admin', 'email' => 'admin@example.com', 'password' => 'admin123'],
            ['username' => 'user1', 'email' => 'user1@example.com', 'password' => 'password1'],
            ['username' => 'user2', 'email' => 'user2@example.com', 'password' => 'password2'],
            ['username' => 'user3', 'email' => 'user3@example.com', 'password' => 'password3'],
            ['username' => 'user4', 'email' => 'user4@example.com', 'password' => 'password4'],
            ['username' => 'user5', 'email' => 'user5@example.com', 'password' => 'password5'],
            ['username' => 'user6', 'email' => 'user6@example.com', 'password' => 'password6'],
            ['username' => 'user7', 'email' => 'user7@example.com', 'password' => 'password7'],
            ['username' => 'user8', 'email' => 'user8@example.com', 'password' => 'password8'],
            ['username' => 'user9', 'email' => 'user9@example.com', 'password' => 'password9'],
        ];

        foreach ($users as $user) {
            Yii::$app->db->createCommand()->insert('users', [
                'username' => $user['username'],
                'email' => $user['email'],
                'password_hash' => Yii::$app->getSecurity()->generatePasswordHash($user['password']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => null,
            ])->execute();
        }
    }
}
