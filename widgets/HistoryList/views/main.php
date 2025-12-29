<?php

use app\models\History;
use app\models\search\HistorySearch;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider ActiveDataProvider */
/* @var $model HistorySearch */
/* @var $linkExport string */
/* @var $customers array */
/* @var $users array */

?>

<?php Pjax::begin(['id' => 'grid-pjax']); ?>

<div class="panel panel-primary panel-small m-b-0">
    <div class="panel-body panel-body-selected">

        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['site/index'],
            'options' => ['data-pjax' => true],
        ]); ?>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'customer_id')->dropDownList($customers, ['prompt' => '']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => '']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'event')->dropDownList(History::getEventTexts(), ['prompt' => '']) ?>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="margin-top: 25px;">
                    <?= Html::submitButton(Yii::t('app', 'Filter'), ['class' => 'btn btn-primary']) ?>
                    <?= Html::a(Yii::t('app', 'Reset'), ['site/index'], ['class' => 'btn btn-default']) ?>
                    <?php if (!empty($linkExport)): ?>
                        <?= Html::a(Yii::t('app', 'CSV'), $linkExport, ['class' => 'btn btn-success', 'data-pjax' => 0]) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

<?php echo ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'options' => [
        'tag' => 'ul',
        'class' => 'list-group'
    ],
    'itemOptions' => [
        'tag' => 'li',
        'class' => 'list-group-item'
    ],
    'emptyTextOptions' => ['class' => 'empty p-20'],
    'layout' => '{items}{pager}',
]); ?>

<?php Pjax::end(); ?>
