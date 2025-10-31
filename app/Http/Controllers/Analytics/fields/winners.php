<?php
$winnersFields = [
    [
        'property' => 'tenders.id',
        'title' => 'id',
        'type' => 'foreign',
        'alias' => 'tender_id'
    ],
    [
        'property' => 'clients.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'id'
    ],
    [
        'property' => 'clients.name',
        'title' => 'Название',
        'type' => 'string',
        'alias' => 'name'
    ],
    [
        'property' => 'clients.INN',
        'title' => 'ИНН',
        'type' => 'string',
        'alias' => 'INN'
    ],
    [
        'property' => 'clients.dealer_flag',
        'title' => 'Является дилером Footberg',
        'type' => 'string',
        'alias' => 'dealer_flag'
    ],
    [
        'property' => 'tenders.price_fact',
        'title' => 'Сумма закупки',
        'type' => 'currency_number',
        'alias' => 'price_fact'
    ],
    [
        'property' => 'tenders.filament_price_plan',
        'title' => 'Сумма закупки ХШМ',
        'type' => 'currency_number',
        'alias' => 'filament_price_plan'
    ],
    [
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ наш товар',
        'type' => 'currency_number',
        'alias' => 'footberg_price_fact'
    ],
    [
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ НЕ наш товар',
        'type' => 'currency_number',
        'alias' => 'not_footberg_price_fact'
    ],
    [
        'property' => 'tenders.BYN_price_fact', //???
        'title' => 'Сумма закупки ХШМ товар РБ',
        'type' => 'currency_number',
        'alias' => 'BYN_price_fact'
    ],
    [
        'property' => 'tenders.quantity_fact',
        'title' => 'Кол-во ХШМ',
        'type' => 'number',
        'alias' => 'quantity_fact'
    ],
    [
        'property' => 'tenders.unit_quantity_fact',
        'title' => 'Кол-во ХШМ в штуках', //difference with previous function is that this one returns only in pieces
        'type' => 'number',
        'alias' => 'unit_quantity_fact'
    ],
    [
        'property' => 'tenders.total_quantity_fact',
        'title' => 'Кол-во всех товаров', //all products hsm and not only
        'type' => 'number',
        'alias' => 'total_quantity_fact'
    ],
    [
        'property' => 'tenders.footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ наш товар',
        'type' => 'number',
        'alias' => 'footberg_filament_count_fact'
    ],
    [
        'property' => 'tenders.not_footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ НЕ наш товар',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_fact'
    ],
    [
        'property' => 'tenders.BYN_filament_count_fact',
        'title' => 'Кол-во ХШМ товар РБ',
        'type' => 'number',
        'alias' => 'BYN_filament_count_fact'
    ],
    [//+
        'property' => 'tenders.currency_id',
        'title' => 'Валюта',
        'type' => 'foreign',
        'alias' => 'currency_id',
    ],
    [
        'property' => 'tenders.created_at',
        'title' => 'Импортировано',
        'type' => 'foreign', //change
        'alias' => 'created_at'
    ]
];
