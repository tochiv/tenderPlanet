<?php
$fields = [
    [
        'property' => 'products.id',
        'title' => 'id',
        'type' => 'id',
        'alias' => 'id'
    ],
    [
        'property' => 'statuses.name',
        'title' => 'Статус FA',
        'type' => 'system',
        'alias' => 'status_name'
    ],
    [
        'property' => 'tenders.closed',
        'title' => 'Статус аукциона',
        'type' => 'system',
        'alias' => 'closed'
    ],
    [
        'property' => 'tenders.xml_id',
        'title' => 'Статус 1C',
        'type' => 'system',
        'alias' => 'xml_id'
    ],
    [
        'property' => 'tenders.number',
        'title' => 'Номер',
        'type' => 'string',
        'alias' => 'number'
    ],
    ///     PRODUCTS
    [
        'property' => 'products.code',
        'title' => 'Код КТРУ',
        'type' => 'string',
        'alias' => 'product_code',
        'for_closed' => false
    ],
    [
        'property' => 'company_product_groups.name',
        'title' => 'Наименование товара закупки',
        'type' => 'string',
        'alias' => 'company_product_groups_name'
    ],
    [
        'property' => 'closed_tender_products.name',
        'title' => 'Торговое наименование',
        'type' => 'string',
        'alias' => 'closed_tender_product_name',
        'for_opened' => false
    ],
    [
        'property' => 'company_products.name',
        'title' => 'Торговое наименование ХШМ Footberg',
        'type' => 'string',
        'alias' => 'company_products.name'
    ],
    [
        'property' => 'tender_product.feature',
        'title' => 'Описание товара закупки',
        'type' => 'string',
        'alias' => 'feature',
        'for_closed' => false
    ],
    [
        'property' => 'closed_tender_products.feature',
        'title' => 'Описание товара закупки',
        'type' => 'string',
        'alias' => 'closed_tender_product_feature',
        'for_opened' => false
    ],


    [
        'property' => 'tenders.date_start',
        'title' => 'Дата публикации',
        'type' => 'date',
        'alias' => 'date_start'
    ],
    [
        'property' => 'tenders.date_end',
        'title' => 'Крайний срок подачи документов',
        'type' => 'date',
        'alias' => 'date_end'
    ],
    [
        'property' => 'tenders.date_final',
        'title' => 'Дата подведения итогов',
        'type' => 'date',
        'alias' => 'date_final'
    ],
    [
        'property' => 'tenders.created_at',
        'title' => 'Импортировано',
        'type' => 'date',
        'alias' => 'created_at',
    ],
    [
        'property' => 'tenders.price_plan',
        'title' => 'Сумма закупки (НКМЦ)',
        'type' => 'number',
        'alias' => 'price_plan'
    ],
    [
        'property' => 'tenders.filament_price_plan',
        'title' => 'Сумма закупки ХШМ',
        'type' => 'number',
        'alias' => 'filament_price_plan'
    ],
    [
        'property' => 'tenders.from_total_price_plan',
        'title' => '% cуммы закупки ХШМ',
        'type' => 'number',
        'alias' => 'from_total_price_plan'
    ],
    [
        'property' => 'tenders.footberg_price_plan',
        'title' => 'Сумма закупки ХШМ Footberg',
        'type' => 'number',
        'alias' => 'footberg_price_plan'
    ],
    [
        'property' => 'tenders.not_footberg_price_plan',
        'title' => 'Сумма закупки ХШМ НЕ-Footberg',
        'type' => 'number',
        'alias' => 'not_footberg_price_plan'
    ],
    [
        'property' => 'tenders.filament_count_plan',
        'title' => 'Кол-во ХШМ',
        'type' => 'number',
        'alias' => 'filament_count_plan'
    ],
//                        [
//
//                            'calc_method' => 'HSMUnit',
//                            'title' => 'Единица измерения ХШМ',
//                        ],
//                        [
//
//                            'calc_method' => 'HSMInUnit',
//                            'title' => 'Кол-во ХШМ в одной упаковке',
//                        ],
    [
        'property' => 'tender_product.quantity',
        'title' => 'Кол-во ХШМ в штуках', //difference with previous function is that this one returns only in pieces
        'type' => 'number',
        'alias' => 'quantity'
    ],
    [
        'property' => 'tenders.total_count_plan',
        'title' => 'Кол-во всех товаров', //all products hsm and not only
        'type' => 'number',
        'alias' => 'total_count_plan'
    ],
    [
        'property' => 'tenders.from_total_quantity_plan',
        'title' => '% закупки ХШМ', // hsm \ all * 100%
        'type' => 'number',
        'alias' => 'from_total_quantity_plan'
    ],
    [
        'property' => 'tenders.footberg_filament_count_plan',
        'title' => 'Кол-во ХШМ Footberg',
        'type' => 'number',
        'alias' => 'footberg_filament_count_plan'
    ],
    [
        'property' => 'tenders.not_footberg_filament_count_plan',
        'title' => 'Кол-во ХШМ НЕ-Footberg',
        'type' => 'number',
        'alias' => 'not_footberg_filament_count_plan'
    ],
    //not dun
    [
        'property' => 'counteragents.name',
        'foreign_model_method' => 'counteragent',
        'title' => 'Контрагент',
        'type' => 'string',
        'alias' => 'counteragent_name'
    ],
    [
        'property' => 'counteragents.INN',
        'foreign_model_method' => 'counteragent',
        'title' => 'ИНН заказчика/больницы',
        'type' => 'string',
        'alias' => 'counteragent_INN'
    ],
//                        [
//
//                            'calc_method' => 'contacts',
//                            'foreign_model_method' => 'counteragent',
//                            'title' => 'Контакты заказчика/больницы',
//                            'type' => 'system',
//                            'alias' => 'counteragent.contacts'
//                        ],
    ['calc_method' => 'counteragents.address',
        'property' => 'counteragents.address',
        'foreign_model_method' => 'counteragent',
        'title' => 'Адрес',
        'type' => 'system',
        'alias' => 'counteragent_address'
    ],
//                        [
//
//                            'calc_method' => 'getClientsList', //to add in Tender model
//                            'title' => 'Участники',
//                            'type' => 'system',
//                            'alias' => 'clients.list'
//                        ],
//                        [
//
//                            'calc_method' => 'getClientsINNList', //to add in Tender model
//                            'title' => 'ИНН участников',
//                            'type' => 'system',
//                            'alias' => 'clients.list.INN'
//                        ],
//                        [
//
//                            'calc_method' => 'getFootbergDealers', //to add in Tender model
//                            'title' => 'Наши диллеры',
//                            'type' => 'system',
//                            'alias' => 'tenders.footberg_dealer' //changed
//                        ],
    [
        'property' => 'sources.name',
        'foreign_model_method' => 'source',
        'title' => 'Площадка',
        'type' => 'string',
        'alias' => 'source_name'
    ],
    [
        'property' => 'sources.link',
        'foreign_model_method' => 'source',
        'title' => 'Ссылка на источник',
        'type' => 'string',
        'alias' => 'source_link'
    ],
    //////////////////////////////////////////////////////closed
    [
        'property' => 'tenders.portal_status',
        'title' => 'Сведения о контракте из реестра контрактов',
        'type' => 'string',
        'alias' => 'portal_status'
    ],
//                        [
//
//                            'property' => '???', //?????
//                            'title' => 'Статус закупки',
//                            'type' => 'system',
//                            'alias' => 'tenders.portal_status???'
//                        ],
    [
        'property' => 'status_result',
        'title' => 'Результат закрытого аукциона',
        'type' => 'system',
        'alias' => 'tenders.status_result'
    ],
    [
        'property' => 'winners.name',
        'foreign_model_method' => 'winner',
        'title' => 'Победитель',
        'type' => 'string',
        'alias' => 'winner_name'
    ],
    [
        'property' => 'winners.INN',
        'foreign_model_method' => 'winner',
        'title' => 'ИНН победителя',
        'type' => 'string',
        'alias' => 'winner_INN'
    ],
    [
        'property' => 'tenders.price_fact',
        'title' => 'Сумма закупки',
        'type' => 'number',
        'alias' => 'price_fact'
    ],
    [
        'property' => 'tender_product.unit_price',
        'title' => 'Цена за штуку',
        'type' => 'number',
        'alias' => 'unit_price',
        'for_closed' => false
    ],
    [
        'property' => 'closed_tender_products.unit_price',
        'title' => 'Цена за штуку',
        'type' => 'number',
        'alias' => 'unit_price',
        'for_opened' => false
    ],
    [
        'property' => 'tenders.from_total_price_fact',
        'title' => '% cуммы закупки ХШМ',
        'type' => 'number',
        'alias' => 'from_total_price_fact'
    ],
    [
        'property' => 'tenders.footberg_price_fact',
        'title' => 'Сумма закупки ХШМ наш товар',
        'type' => 'number',
        'alias' => 'footberg_price_fact'
    ],
    [
        'property' => 'tenders.not_footberg_price_fact',
        'title' => 'Сумма закупки ХШМ НЕ наш товар',
        'type' => 'number',
        'alias' => 'not_footberg_price_fact'
    ],
    [
        'property' => 'tenders.BYN_price_fact', //???
        'title' => 'Сумма закупки ХШМ товар РБ',
        'type' => 'number',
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
        'property' => 'tenders.from_total_quantity_fact',
        'title' => '% закупки ХШМ', // hsm \ all * 100%
        'type' => 'number',
        'alias' => 'from_total_quantity_fact'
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
];
