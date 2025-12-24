<?php

namespace common\models;

use DomainException;
use yii\db\ActiveRecord;

class Apple extends ActiveRecord
{
    const STATUS_ON_TREE = 1;
    const STATUS_FALLEN = 2;
    const STATUS_ROTTEN = 3;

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


    public function isOnTree(): bool
    {
        return $this->status === self::STATUS_ON_TREE;
    }

    public function isFallen(): bool
    {
        return $this->status === self::STATUS_FALLEN;
    }

    public function isRotten(): bool
    {
        return $this->status === self::STATUS_ROTTEN;
    }

    public function fallToGround(): void
    {
        if (!$this->isOnTree()) {
            throw new DomainException('Яблоко уже упало');
        }

        $this->status = self::STATUS_FALLEN;
        $this->fallen_at = time();

        if (!$this->save(false)) {
            throw new DomainException('Ошибка при падении яблока');
        }
    }


    public function eat(int $percent): void
    {
        $this->checkRotten();

        if ($percent <= 0 || $percent > 100) {
            throw new DomainException('Процент должен быть от 1 до 100');
        }

        if ($this->isOnTree()) {
            throw new DomainException('Съесть нельзя, яблоко на дереве');
        }

        if ($this->isRotten()) {
            throw new DomainException('Съесть нельзя, яблоко испорчено');
        }

        $remaining = 100 - $this->eaten_percent;

        if ($percent > $remaining) {
            throw new DomainException('Нельзя съесть больше, чем осталось');
        }

        $this->eaten_percent += $percent;

        if ($this->eaten_percent === 100) {
            $this->delete();
            return;
        }

        if (!$this->save(false)) {
            throw new DomainException('Ошибка при поедании яблока');
        }
    }

    public function checkRotten(): void
    {
        if (!$this->isFallen()) {
            return;
        }

        if ($this->fallen_at === null) {
            return;
        }

        if (time() - $this->fallen_at >= 5 * 60 * 60) {
            $this->status = self::STATUS_ROTTEN;
            $this->save(false);
        }
    }

}
