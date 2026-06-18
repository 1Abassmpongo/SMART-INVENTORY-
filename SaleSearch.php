<?php

declare(strict_types=1);

namespace app\models\search;

use app\models\Sale;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class SaleSearch extends Sale
{
    public string $date_from = '';
    public string $date_to = '';

    public function rules(): array
    {
        return [
            [['id', 'customer_id', 'user_id'], 'integer'],
            [['invoice_number', 'payment_method', 'status', 'date_from', 'date_to'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Sale::find()->with(['customer', 'user']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'user_id' => $this->user_id,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'invoice_number', $this->invoice_number]);

        if ($this->date_from) {
            $query->andWhere(['>=', 'created_at', strtotime($this->date_from . ' 00:00:00')]);
        }

        if ($this->date_to) {
            $query->andWhere(['<=', 'created_at', strtotime($this->date_to . ' 23:59:59')]);
        }

        return $dataProvider;
    }
}
