<?php

namespace backend\controllers;

use common\models\Apple;
use DomainException;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AppleController extends Controller
{
    public function actionIndex()
    {
        $apples = Apple::find()->all();

        return $this->render('index', [
            'apples' => $apples,
        ]);
    }

    public function actionGenerate()
    {
        $count = rand(1, 5);

        $colors = ['green', 'red', 'yellow'];

        for ($i = 0; $i < $count; $i++) {
            $apple = new Apple([
                'color' => $colors[array_rand($colors)],
                'created_at' => rand(time() - 86400, time()),
                'status' => Apple::STATUS_ON_TREE,
            ]);
            $apple->save(false);
        }

        return $this->redirect(['index']);
    }

    public function actionFall($id)
    {
        $apple = $this->findApple($id);

        try {
            $apple->fallToGround();
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    public function actionEat($id)
    {
        $apple = $this->findApple($id);
        $percent = (int)Yii::$app->request->post('percent');

        try {
            $apple->eat($percent);
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    protected function findApple($id): Apple
    {
        if (($apple = Apple::findOne($id)) === null) {
            throw new NotFoundHttpException();
        }

        return $apple;
    }
}
