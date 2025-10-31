<h1>Схема обмена</h1>
<h3>Веб-интерфейс => 1C</h3>
<ol>
    <li>Контрагенты</li>
    <li>Тендеры</li>
    <li>Номенклатура тендера</li>
</ol>
<h3>1C => Веб-интерфейс</h3>
<ol>
    <li>Дилеры</li>
    <li>Контрагенты</li>
    <li>Номенклатура Футберга</li>
</ol>
<?
$arExchange = array (
	'CLIENTS' => array(
        '14dd55b8-2475-11ed-84f9-0cc47ac24000' => [
            'NAME_FULL' => 'ГОСУДАРСТВЕННОЕ БЮДЖЕТНОЕ УЧРЕЖДЕНИЕ ЗДРАВООХРАНЕНИЯ КРАЕВАЯ БОЛЬНИЦА № 4 МИНИСТЕРСТВА ЗДРАВООХРАНЕНИЯ КРАСНОДАРСКОГО КРАЯ',
            'NAME_SHORT' => 'ГБУЗ КРАЕВАЯ БОЛЬНИЦА № 4',
            'INN' => '2317000807',
            'KPP' => '231701001',
            'OGRN' => '1022302724102',
            'ADDRESS' => '354340, Краснодарский край, г Сочи, Адлерский р-н, ул Кирова, д 50',
            'DIRECTOR_NAME' => 'Офлиди Константин Анастасович',
            'DIRECTOR_POST' => 'ГЛАВНЫЙ ВРАЧ',
            'DEALER' => 0
        ],
        '14dd55b8-2475-11ed-84f9-0cc47ac24001' => [
            'NAME_FULL' => 'ГОСУДАРСТВЕННОЕ БЮДЖЕТНОЕ УЧРЕЖДЕНИЕ ЗДРАВООХРАНЕНИЯ НОВОСИБИРСКОЙ ОБЛАСТИ ГОРОДСКАЯ КЛИНИЧЕСКАЯ БОЛЬНИЦА № 2',
            'NAME_SHORT' => 'ГБУЗ НСО ГКБ № 2',
            'INN' => '5401109903',
            'KPP' => '540101001',
            'OGRN' => '1025400509067',
            'ADDRESS' => '630051, Новосибирская обл, г Новосибирск, Дзержинский р-н, ул Ползунова, д 21',
            'DIRECTOR_NAME' => 'Шпагина Любовь Анатольевна',
            'DIRECTOR_POST' => 'ГЛАВНЫЙ ВРАЧ',
            'DEALER' => 0
        ],

    ),
	'TENDERS' => array(
        4584 => [
            'NUMBER' => '0102200001623001515',
            'CLIENT' => '14dd55b8-2475-11ed-84f9-0cc47ac24000',
            'PRICE_PLAN' => 428005.5,
            'DATE_START' => '19.04.2023 18:22 (МСК+5)',
            'DATE_END' => '27.04.2023 08:00 (МСК+5)',
            'DATE_FINAL' => '27.04.2023 08:00 (МСК+5)',
            'STATUS' => 'Сбор заявок',
            'SOURCE' => 'goszakupki.gov.ru',
            'DEALER' => '14dd55b8-2475-11ed-84f9-0cc47ac24098',
            'REGION' => 'Респ Бурятия',
            
        ],
        4585 => [
            'NUMBER' => '0102200001623001521',
            'CLIENT' => '14dd55b8-2475-11ed-84f9-0cc47ac24000',
            'PRICE_PLAN' => 428100.5,
            'DATE_START' => '19.05.2023 18:22 (МСК+5)',
            'DATE_END' => '27.05.2023 08:00 (МСК+5)',
            'DATE_FINAL' => '27.06.2023 08:00 (МСК+5)',
            'STATUS' => 'Сбор заявок',
            'SOURCE' => 'goszakupki.gov.ru',
            'DEALER' => '14dd55b8-2475-11ed-84f9-0cc47ac24098',
            'REGION' => 'Респ Адыгея',
            
        ],
	),    
    'NOMENKLATURA' => array(
        158 => [
            'NAME' => 'Нить хирургическая из полиолефина, мононить',
            'KTRU' => '21.20.24.120-00000028',
        ],
        159 => [
            'NAME' => 'Нить хирургическая полиамидная, нерассасывающаяся, полинить',
            'KTRU' => '21.20.24.120-00000018',
        ],
	),   
    'NOMENKLATURA_TENDERA' => array(
        '000055b8-2475-11ed-84f9-0cc47ac24001' => [
            'TENDER' => '55dd55b8-2475-11ed-84f9-0cc47ac24001',
            'QUANTITY' => 100,
            'SUMMA' => 15804.54,
            'DESCRIPTION' => 'Синтетическая нерассасывающаяся плетеная нить	соответствие Материал нити	полиэфир (полиэтилентерфталат) с фторполимерным или* силиконовым покрытием
Нить окрашена в контрастный цвет	соответствие Условный номер	USP0 Метрический размер	М3,5 Длина нити, см	75 Игла, шт.	1 Тип иглы 	режущая Конфигурация иглы 	3/8 окружности
Длина иглы, мм	30',
        ],
        '000055b8-2475-11ed-84f9-0cc47ac240012' => [
            'TENDER' => '55dd55b8-2475-11ed-84f9-0cc47ac24001',
            'QUANTITY' => 180,
            'SUMMA' => 15000.47,
            'DESCRIPTION' => 'Синтетическая нерассасывающаяся плетеная нить	соответствие Материал нити	полиэфир (полиэтилентерфталат) с фторполимерным или* силиконовым покрытием
Нить окрашена в контрастный цвет	соответствие Условный номер	USP0 Метрический размер	М3,5 Длина нити, см	75 Игла, шт.	1 Тип иглы 	режущая Конфигурация иглы 	3/8 окружности
Длина иглы, мм	30', 
        ],
	),    
	'RESULT'=> array(
		'PARSE_JSON' => 1,
		'RESULT_DATA' => array(
			'CLIENTS' => array(
				'14dd55b8-2475-11ed-84f9-0cc47ac24000' => 1,
				'14dd55b8-2475-11ed-84f9-0cc47ac24001' => 1,
			),
            'TENDERS' => array(
				4584 => '55dd55b8-2475-11ed-84f9-0cc47ac24001',
				4585 => '57dd55b8-2475-11ed-84f9-0cc47ac24001',
			),
            'NOMENKLATURA' => array(
				158 => '000055b8-2475-11ed-84f9-0cc47ac24001',
				159 => '000055b8-2475-11ed-84f9-0cc47ac24002',
			),
            'NOMENKLATURA_TENDERA' => array(
				'000055b8-2475-11ed-84f9-0cc47ac24001' => 1,
				'000055b8-2475-11ed-84f9-0cc47ac24002' => 1,
			),
			
		)
	),
);

$json = json_encode($arExchange,JSON_UNESCAPED_UNICODE);
echo "---------------<h2>FULL DATA</h2>------------------<br>";
echo "<pre>";
print_r($arExchange);
echo "---------------- JSON FULL DATA -----------------<br>";
echo($json);
echo "</pre>";
echo "---------------END FULL DATA------------------<br>";

$dogov['CLIENTS'] = $arExchange['CLIENTS'];
$dogovora = json_encode($dogov,JSON_UNESCAPED_UNICODE);
echo "----------------<h2>CLIENTS</h2>-----------------<br>";
echo "<pre>";
print_r($dogov);
echo "--------------- JSON CLIENTS ------------------<br>";
echo($dogovora);
echo "</pre>";
echo "----------------END CLIENTS-----------------<br>";

?>
<h2>CLIENTS пояснения</h2>
<ul>
<li>Ключ - XML_ID контрагента из 1С</li>
<li>Значение - массив параметров контрагента</li>
<li>DEALER - клиент является дилером Футберга? (1/0)</li>
</ul>
</p>
<?

$preorder['TENDERS'] = $arExchange['TENDERS'];
$preorders = json_encode($preorder,JSON_UNESCAPED_UNICODE);
echo "----------------<h2>TENDERS</h2>-----------------<br>";
echo "<pre>";
print_r($preorder);
echo "---------------- JSON TENDERS -----------------<br>";
echo($preorders);
echo "</pre>";
echo "----------------END_TENDERS-----------------<br>";
?>
<h2>TENDERS пояснения</h2>
<ul>
<li>Ключ - ID тендера из Footberg Analytics (в RESULT из 1С ожидаем получить внутренний XML_ID тендера)</li>
<li>Значение - массив параметров тендера</li>
<li>CLIENT - XML_ID покупателя</li>
</ul>
</p>
<?
$nomenklat['NOMENKLATURA'] = $arExchange['NOMENKLATURA'];
$nomenklaturas = json_encode($nomenklat,JSON_UNESCAPED_UNICODE);
echo "----------------<h2>NOMENKLATURA</h2>-----------------<br>";
echo "<pre>";
print_r($nomenklat);
echo "---------------- JSON NOMENKLATURA -----------------<br>";
echo($nomenklaturas);
echo "</pre>";
echo "----------------NOMENKLATURA-----------------<br>";
?>
<h2>NOMENKLATURA пояснения</h2>
<ul>
<li>Ключ - ID номенклатуры из Footberg Analytics (в RESULT из 1С ожидаем получить внутренний XML_ID номенклатуры)</li>
<li>Значение - массив номенклатуры: Имя и КТРУ</li>

</ul>
</p>
<?
$nomenklat_tender['NOMENKLATURA_TENDERA'] = $arExchange['NOMENKLATURA_TENDERA'];
$nomenklaturas = json_encode($nomenklat_tender,JSON_UNESCAPED_UNICODE);
echo "----------------<h2>NOMENKLATURA TENDERA</h2>-----------------<br>";
echo "<pre>";
print_r($nomenklat_tender);
echo "---------------- JSON NOMENKLATURA TENDERA -----------------<br>";
echo($nomenklaturas);
echo "</pre>";
echo "----------------NOMENKLATURA TENDERA-----------------<br>";
?>
<h2>NOMENKLATURA TENDERA пояснения</h2>
<ul>
<li>Ключ - XML_ID тендера</li>
<li>Значение - массив данных номенклатуры тендера: XML_ID тендера, данные по кол-ву, сумме и описание</li>
</ul>
</p>

<h2>RESULT пояснения</h2>
<p>Здесь собираются результаты обмена данными по текущей итерации. Отправляется сайтом в ответ на запрос из 1С.</p>
<ul>
<li>PARSE_JSON - признак того, что JSON сайт корректно спарсил и обработал</li>
<li>Значение - массив номенклатуры: Имя и КТРУ</li>

</ul>
</p>
<?
$nomenklat_tender['NOMENKLATURA_TENDERA'] = $arExchange['NOMENKLATURA_TENDERA'];
$nomenklaturas = json_encode($nomenklat_tender,JSON_UNESCAPED_UNICODE);
echo "----------------<h2>NOMENKLATURA TENDERA</h2>-----------------<br>";
echo "<pre>";
print_r($nomenklat_tender);
echo "---------------- JSON NOMENKLATURA TENDERA -----------------<br>";
echo($nomenklaturas);
echo "</pre>";
echo "----------------NOMENKLATURA TENDERA-----------------<br>";
?>
<h2>NOMENKLATURA TENDERA пояснения</h2>
<ul>
<li>Ключ - XML_ID тендера</li>
<li>Значение - массив данных номенклатуры тендера: XML_ID тендера, данные по кол-ву, сумме и описание</li>
</ul>
</p>