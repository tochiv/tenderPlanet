<?php
$productsFields = [
    [// +
        'property' => 'tenders.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'tender_id'
    ],
    [// +
        'property' => 'tender_product.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'id',
        'for_closed' => false
    ],
    [// +
        'property' => 'closed_tender_products.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'id',
        'for_opened' => false
    ],
    [// +
        'property' => 'tender_product.group_id',
        'title' => 'id',
        'type' => 'foreign',
        'alias' => 'group_id',
        'for_closed' => false
    ],
    [// +
        'property' => 'tender_product.company_product_id',
        'title' => 'id',
        'type' => 'foreign',
        'alias' => 'company_product_id',
        'for_closed' => false
    ],
    [// +
        'property' => 'statuses.name',
        'title' => 'Статус FA',
        'type' => 'system',
        'alias' => 'status_name'
    ],
    [// +
        'property' => 'tenders.closed',
        'title' => 'Статус аукциона',
        'type' => 'system',
        'alias' => 'closed'
    ],
    [//+
        'property' => 'tenders.xml_id',
        'title' => 'Статус 1C',
        'type' => 'system',
        'alias' => 'xml_id'
    ],
    [//+
        'property' => 'tenders.number',
        'title' => 'Номер',
        'type' => 'string',
        'alias' => 'number'
    ],
    ///     PRODUCTS
    [//+
        'property' => 'products.code',
        'title' => 'Код КТРУ',
        'type' => 'string',
        'alias' => 'product_code',
        'for_closed' => false
    ],
    [//+
        'property' => 'company_product_groups.name',
        'title' => 'Наименование товара закупки',
        'type' => 'string',
        'alias' => 'company_product_groups_name',
        'for_closed' => false
    ],
    [//- // ALGORITHM IS NOT REALISED YET
//        'title' => 'Торговое наименование',
    ],
    [//-
//        'title' => 'Торговое наименование ХШМ Footberg',
    ],
    [//+
        'property' => 'tender_product.feature',
        'title' => 'Описание товара закупки',
        'type' => 'string',
        'alias' => 'feature',
        'for_closed' => false
    ],
    [//+
        'property' => 'tenders.date_start',
        'title' => 'Дата публикации',
        'type' => 'date',
        'alias' => 'date_start'
    ],
    [//+
        'property' => 'tenders.date_end',
        'title' => 'Крайний срок подачи документов',
        'type' => 'date',
        'alias' => 'date_end'
    ],
    [//+
        'property' => 'tenders.date_final',
        'title' => 'Дата подведения итогов',
        'type' => 'date',
        'alias' => 'date_final'
    ],
    [//+
        'property' => 'tenders.created_at',
        'title' => 'Импортировано',
        'type' => 'date',
        'alias' => 'created_at'
    ],
    [//+
        'property' => 'tenders.price_plan',
        'title' => 'Цена',
        'type' => 'currency_number',
        'alias' => 'price_plan'
    ],
    [//+
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - Footberg',
        'type' => 'currency_number',
        'alias' => 'footberg_price_fact'
    ],
    [//+
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ - НЕ Footberg',
        'type' => 'currency_number',
        'alias' => 'not_footberg_price_fact'
    ],
    [//-
        'property' => 'tender_product.unit',
        'title' => 'Единица измерения ХШМ',
        'type' => 'string',
        'alias' => 'unit',
        'for_closed' => false
    ],
    [//+
        'property' => 'tenders.filament_count_plan',
        'title' => 'Кол-во',
        'type' => 'number',
        'alias' => 'filament_count_plan'
    ],
    [//+
        'property' => 'tender_product.quantity',
        'title' => 'Кол-во штук', //difference with previous function is that this one returns only in pieces
        'type' => 'number',
        'alias' => 'quantity',
        'for_closed' => false
    ],
    [//
        'property' => 'tenders.footberg_filament_count_plan',
        'title' => 'Кол-во ХШМ Footberg',
        'type' => 'number',
        'alias' => 'footberg_filament_count_plan'
    ],
    [//
        'property' => 'tenders.not_footberg_filament_count_plan',
        'title' => 'Кол-во ХШМ НЕ-Footberg',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_plan'
    ],
    [//+
        'property' => 'counteragents.name',
        'title' => 'Контрагент',
        'type' => 'string',
        'alias' => 'counteragent_name'
    ],
    [//+
        'property' => 'counteragents.INN',
        'foreign_model_method' => 'counteragent',
        'title' => 'ИНН заказчика/больницы',
        'type' => 'string',
        'alias' => 'counteragent_INN'
    ],
    [
        'property' => 'counteragents.address',
        'title' => 'Адрес',
        'type' => 'string',
        'alias' => 'counteragent_address'
    ],
    [//-
//        'title' => 'Участники',
    ],
    [//--
//        'title' => 'ИНН участников',
    ],
    [//-
//        'title' => 'Наши диллеры',
    ],
    [//+
        'property' => 'sources.name',
        'title' => 'Площадка',
        'type' => 'string',
        'alias' => 'source_name'
    ],
    [//+
        'property' => 'sources.link',
        'title' => 'Ссылка на источник',
        'type' => 'string',
        'alias' => 'source_link'
    ],

    [//+
        'property' => 'tenders.portal_status',
        'title' => 'Сведения о контракте из реестра контрактов',
        'type' => 'string',
        'alias' => 'portal_status'
    ],
    [//+
        'property' => 'tenders.status_result',
        'title' => 'Результат закрытого аукциона',
        'type' => 'system',
        'alias' => 'status_result'
    ],
    [//+
        'property' => 'winners.name',
        'title' => 'Победитель',
        'type' => 'string',
        'alias' => 'winner_name',
        'for_opened' => false
    ],
    [//+
        'property' => 'winners.INN',
        'title' => 'ИНН победителя',
        'type' => 'string',
        'alias' => 'winner_INN',
        'for_opened' => false
    ],
    [//+
        'property' => 'tenders.price_fact',
        'title' => 'Цена закупки',
        'type' => 'currency_number',
        'alias' => 'price_fact'
    ],
    [//+
        'property' => 'closed_tender_products.unit_price',
        'title' => 'Цена за штуку',
        'type' => 'currency_number',
        'alias' => 'unit_price',
        'for_opened' => false
    ],
    [//+
        'property' => 'tenders.from_total_price_fact',
        'title' => '% cуммы закупки ХШМ',
        'type' => 'number',
        'alias' => 'from_total_price_fact'
    ],
    [//+
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ наш товар',
        'type' => 'currency_number',
        'alias' => 'footberg_price_fact'
    ],
    [//+
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ НЕ наш товар',
        'type' => 'currency_number',
        'alias' => 'not_footberg_price_fact'
    ],
    [//+
        'property' => 'tenders.BYN_price_fact', //???
        'title' => 'Сумма закупки ХШМ товар РБ',
        'type' => 'currency_number',
        'alias' => 'BYN_price_fact'
    ],
    [//+
        'property' => 'closed_tender_products.quantity',
        'title' => 'Кол-во',
        'type' => 'number',
        'alias' => 'quantity',
        'for_opened' => false
    ],
    [//-
        //'title' => 'Единица измерения ХШМ',
    ],
    [//-
        //'title' => 'Кол-во в 1 упаковке',
    ],
    [//-
        //'title' => 'Кол-во штук',
    ],
    [//-
//        'property' => 'tenders.unit_quantity_fact',
//        'title' => 'Кол-во ХШМ в штуках', //difference with previous function is that this one returns only in pieces
//        'type' => 'number',
//        'alias' => 'unit_quantity_fact'
    ],
    [//+
        'property' => 'tenders.footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - Наш товар',
        'type' => 'number',
        'alias' => 'footberg_filament_count_fact'
    ],
    [//+
        'property' => 'tenders.not_footberg_filament_count_fact',
        'title' => 'Кол-во ХШМ - НЕ наш товар',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_fact'
    ],
    [//-
        //'title' => 'Производитель ХШМ не наш товар'
    ],
    [//+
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
    ]
];
