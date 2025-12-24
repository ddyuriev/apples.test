<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\Apple;
use DomainException;

class TestController extends Controller
{
    public function actionApple()
    {
        try {
            $apple = new Apple([
                'color' => 'red',
                'created_at' => time(),
                'status' => Apple::STATUS_ON_TREE,
            ]);

            $apple->save(false);

            $apple->eat(50);
        } catch (DomainException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

//        $apple->fallToGround();


//        $apple->fallen_at = time() - 6 * 60 * 60;
//        $apple->save(false);


        $apple->eat(25);

        echo $apple->color . PHP_EOL;

        echo $apple->isFallen() ? 'упало' : 'висит';
        echo PHP_EOL;


        echo 'Съедено: ' . $apple->eaten_percent . '%' . PHP_EOL;
    }
}
