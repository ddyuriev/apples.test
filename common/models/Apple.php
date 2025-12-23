<?php

namespace common\models;

use yii\db\ActiveRecord;
use DomainException;

class Apple extends ActiveRecord
{
    const STATUS_ON_TREE = 1;
    const STATUS_FALLEN  = 2;
    const STATUS_ROTTEN  = 3;

    public static function tableName()
    {
        return '{{%apple}}';
    }

    public function rules()
    {
        return [
            [['color', 'created_at', 'status'], 'required'],
            [['created_at', 'fallen_at', 'status', 'eaten_percent'], 'integer'],
            [['color'], 'string', 'max' => 20],
        ];
    }
}
