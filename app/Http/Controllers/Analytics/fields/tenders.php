<?php
$tendersFields = [
    [//+
        'property' => 'tenders.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'id',
    ],
    [//+
        'property' => 'statuses.name',
        'title' => 'Статус FA',
        'type' => 'string',
        'alias' => 'status_name',
    ],
    [//+
        'property' => 'tenders.closed',
        'title' => 'Статус аукциона',
        'type' => 'system',
        'alias' => 'closed',
    ],
    [//+
        'property' => 'tenders.xml_id',
        'title' => 'Статус 1C',
        'type' => 'system',
        'alias' => 'xml_id',
    ],
    [//+
        'property' => 'tenders.number',
        'title' => 'Номер',
        'type' => 'string',
        'alias' => 'number',
    ],
    [//+
        'property' => 'tenders.date_start',
        'title' => 'Дата публикации',
        'type' => 'date',
        'alias' => 'date_start',
    ],
    [//+
        'property' => 'tenders.date_end',
        'title' => 'Крайний срок подачи документов',
        'type' => 'date',
        'alias' => 'date_end',
    ],
    [//+
        'property' => 'tenders.date_final',
        'title' => 'Дата подведения итогов',
        'type' => 'date',
        'alias' => 'date_final',
    ],
    [//+
        'property' => 'tenders.created_at',
        'title' => 'Импортировано',
        'type' => 'date',
        'alias' => 'created_at',
    ],
    [//+
        'property' => 'tenders.price_plan',
        'title' => 'Сумма закупки (НКМЦ)',
        'type' => 'currency_number',
        'alias' => 'price_plan',
    ],
    [//+
        'property' => 'tenders.filament_price_plan',
        'title' => 'Сумма закупки ХШМ',
        'type' => 'currency_number',
        'alias' => 'filament_price_plan',
    ],
    [//+
        'property' => 'tenders.from_total_price_plan',
        'title' => '% cуммы закупки ХШМ',
        'type' => 'number',
        'alias' => 'from_total_price_plan',
    ],
    [//+
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - Footberg',
        'type' => 'currency_number',
        'alias' => 'footberg_price_fact',
    ],
    [//+
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - НЕ Footberg',
        'type' => 'currency_number',
        'alias' => 'not_footberg_price_fact',
    ],
    [//+
        'property' => 'tenders.quantity_fact',
        'title' => 'Кол-во ХШМ',
        'type' => 'number',
        'alias' => 'quantity_plan',
    ],
    [//- ///////////////////////////BIG QUESTION
        'property' => 'tenders.unit_quantity_fact',
        'title' => 'Кол-во ХШМ-штук', //difference with previous function is that this one returns only in pieces
        'type' => 'number',
        'alias' => 'unit_quantity_fact',
    ],
    [//+
        'property' => 'tenders.total_quantity_fact',
        'title' => 'Кол-во всех', //all products hsm and not only
        'type' => 'number',
        'alias' => 'total_quantity_fact',
    ],
    [//+
        'property' => 'tenders.from_total_quantity_fact',
        'title' => '% закупки ХШМ', // hsm \ all * 100%
        'type' => 'number',
        'alias' => 'from_total_quantity_fact',
    ],
    [//+
        'property' => 'tenders.footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - Footberg',
        'type' => 'number',
        'alias' => 'footberg_filament_count_fact',
    ],
    [//+
        'property' => 'tenders.not_footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - НЕ Footberg',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_fact',
    ],
    [//+
        'property' => 'counteragents.name',
        'title' => 'Контрагент',
        'type' => 'string',
        'alias' => 'counteragent_name',
    ],
    [//+
        'property' => 'counteragents.INN',
        'title' => 'ИНН заказчика/больницы',
        'type' => 'string',
        'alias' => 'counteragent_INN',
    ],
//                        [//
//
//                            'calc_method' => 'contacts',
//                            'title' => 'Контакты заказчика/больницы',
//                            'type' => 'system',
//                            'alias' => 'counteragent.contacts'
//                        ],
    [//-
//        'title' => 'Наши диллеры'
    ],
    [//-
//        'title' => 'ИНН диллера'
    ],
    [//+
        'title' => 'Адрес',
        'type' => 'system',
        'property' => 'counteragents.address',
        'alias' => 'counteragent_address',
    ],
    [//+
        'property' => 'sources.name',
        'title' => 'Площадка',
        'type' => 'string',
        'alias' => 'source_name',
    ],
    [//+
        'property' => 'sources.link',
        'title' => 'Ссылка на источник',
        'type' => 'string',
        'alias' => 'source_link',
    ],
    //////////////////////////////////////////////////////closed
    [//+
        'property' => 'tenders.portal_status',
        'title' => 'Сведения о контракте из реестра контрактов',
        'type' => 'string',
        'alias' => 'portal_status',
    ],
    [//+
        'property' => 'tenders.status_result',
        'title' => 'Результат закрытого аукциона',
        'type' => 'system',
        'alias' => 'status_result',
    ],
    [//+
        'property' => 'winners.name',
        'title' => 'Победитель',
        'type' => 'string',
        'alias' => 'winner_name',
    ],
    [//+
        'property' => 'winners.INN',
        'title' => 'ИНН победителя',
        'type' => 'string',
        'alias' => 'winner_INN',
    ],
    [//+
        'property' => 'tenders.price_fact',
        'title' => 'Сумма закупки',
        'type' => 'currency_number',
        'alias' => 'price_fact',
    ],
    [//+
        'property' => 'tenders.from_total_price_fact',
        'title' => '% cуммы закупки ХШМ',
        'type' => 'number',
        'alias' => 'from_total_price_fact',
    ],
    [//+
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - Наш товар',
        'type' => 'currency_number',
        'alias' => 'footberg_price_fact',
    ],
    [//+
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - НЕ наш товар',
        'type' => 'currency_number',
        'alias' => 'not_footberg_price_fact',
    ],
    [//+
        'property' => 'tenders.BYN_price_fact', //???
        'title' => 'Сумма закупки ХШМ - товар РБ',
        'type' => 'currency_number',
        'alias' => 'BYN_price_fact',
    ],
    [//+
        'property' => 'tenders.quantity_fact',
        'title' => 'Кол-во ХШМ',
        'type' => 'number',
        'alias' => 'quantity_fact',
    ],
    [//+
        'property' => 'tenders.unit_quantity_fact',
        'title' => 'Кол-во ХШМ-штук', //difference with previous function is that this one returns only in pieces
        'type' => 'number',
        'alias' => 'unit_quantity_fact',
    ],
    [//+
        'property' => 'tenders.total_quantity_fact',
        'title' => 'Кол-во всех товаров', //all products hsm and not only
        'type' => 'number',
        'alias' => 'total_quantity_fact',
    ],
    [//+
        'property' => 'tenders.from_total_quantity_fact',
        'title' => '% закупки ХШМ', // hsm \ all * 100%
        'type' => 'number',
        'alias' => 'from_total_quantity_fact',
    ],
    [//+
        'property' => 'tenders.footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - Наш товар',
        'type' => 'number',
        'alias' => 'footberg_filament_count_fact',
    ],
    [//+
        'property' => 'tenders.not_footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - НЕ наш товар',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_fact',
    ],
    [//+
        'property' => 'tenders.BYN_filament_count_fact',
        'title' => 'Кол-во ХШМ - товар РБ',
        'type' => 'number',
        'alias' => 'BYN_filament_count_fact',
    ],
    [//+
        'property' => 'tenders.currency_id',
        'title' => 'Валюта',
        'type' => 'foreign',
        'alias' => 'currency_id',
    ]
];
