<?php
declare(strict_types=1);

$business = [
    'name' => 'Автолюбитель',
    'descriptor' => 'Диагностика автоэлектрики, ЭБУ и сигнализаций в Узловой',
    'phone' => '+7 (953) 959-88-31',
    'phone_link' => '+79539598831',
    'contact' => 'Дмитрий',
    'address' => 'Тульская область, Узловая, улица Гагарина, 2А',
    'short_address' => 'ул. Гагарина, 2А, Узловая',
    'hours_short' => 'пн-сб 10:30-19:00, вс выходной',
    'rating' => '5,0',
    'rating_schema' => '5.0',
    'rating_count' => 351,
    'review_count' => 261,
    'award' => 'Хорошее место 2026',
    'photos_count' => 106,
    'posts_count' => 97,
    'map_url' => 'https://yandex.ru/maps/org/avtolyubitel/234930639253/',
    'route_url' => 'https://yandex.ru/maps/org/avtolyubitel/234930639253/?mode=routes',
    'telegram_url' => 'https://t.me/DL_chip_tuning',
    'whatsapp_url' => 'https://wa.me/79539598831',
    'vk_url' => 'https://vk.link/chip_tuning_uzlovaya',
    'geo_lat' => 53.979044,
    'geo_lon' => 38.168294,
];

$siteUrl = 'https://rombensonn.github.io/avtolyubitel-landing/';

$services = [
    [
        'name' => 'Чип-тюнинг иномарок и отечественных автомобилей',
        'price' => 'от 2 000 ₽',
        'note' => 'В карточке также указана услуга 3 000 ₽ за 1 шт.',
        'when' => 'Машина вяло реагирует на газ, есть провалы, горит ошибка после работ с выхлопом или нужно настроить поведение двигателя.',
        'work' => 'Сначала уточняют автомобиль, двигатель и ЭБУ, затем подбирают прошивку и перепрограммируют блок управления под конкретную задачу.',
        'why' => 'В новостях карточки есть примеры по LADA, Kia, Haval, VAG и Infiniti. По телефону стоит назвать модель и симптом, чтобы понять, относится ли задача к чип-тюнингу.',
        'tags' => ['ДВС', 'ЭБУ', 'Stage 1'],
    ],
    [
        'name' => 'Чип-тюнинг ГАЗель NEXT, Бизнес, Фермер',
        'price' => '8 000 ₽',
        'note' => 'Цена из раздела товаров и услуг.',
        'when' => 'Коммерческой машине не хватает тяги под нагрузкой, есть провалы или автомобиль часто работает в городе и на маршрутах.',
        'work' => 'Настраивают программную часть двигателя с акцентом на отклик и тягу в рабочей эксплуатации, а не на спортивный режим.',
        'why' => 'В карточке есть примеры по ГАЗели Бизнес и дизельной Газели Cummins. Перед визитом важно уточнить двигатель и задачу перевозки.',
        'tags' => ['ГАЗель', 'коммерческий транспорт', 'Cummins'],
    ],
    [
        'name' => 'Чип-тюнинг АКПП VAG DSG, Aisin, S-Tronic',
        'price' => '9 000 ₽',
        'note' => 'Цена из карточки услуги.',
        'when' => 'Есть задержки переключений, толчки, не хватает понятного отклика коробки или нужно согласовать работу АКПП после настройки двигателя.',
        'work' => 'Работают с программной частью коробки передач и проверяют, подходит ли такая настройка для конкретной модели и коробки.',
        'why' => 'Услуга вынесена отдельно в карточке. При звонке лучше сразу назвать марку, коробку и симптомы: пинки, задержки, провалы.',
        'tags' => ['DSG', 'Aisin', 'S-Tronic'],
    ],
    [
        'name' => 'Установка сигнализаций StarLine, Alligator и других',
        'price' => 'от 2 500 ₽',
        'note' => 'Центральный замок от 2 500 ₽, обратная связь от 4 000 ₽, автозапуск от 5 500 ₽; карточка услуги 7 000 ₽.',
        'when' => 'Нужен автозапуск, управление с брелка или телефона, защита автомобиля либо ремонт уже установленной сигнализации.',
        'work' => 'Подбирают систему под автомобиль, монтируют оборудование, проверяют запуск и показывают, как пользоваться функциями.',
        'why' => 'В отзывах часто отмечают помощь с выбором модели, установку автозапуска и объяснение управления после монтажа.',
        'tags' => ['StarLine', 'автозапуск', 'GSM'],
    ],
    [
        'name' => 'Удаление катализатора, пламегаситель, отключение лямбда-зонда',
        'price' => '12 000 ₽',
        'note' => 'Цена указана за работу по удалению катализатора; остальные работы уточняются отдельно.',
        'when' => 'Горит P0420, катализатор разрушен или уже удален, а после ремонта остались ошибки, чек или повышенный расход.',
        'work' => 'Разбираются с механической частью, при необходимости ставят пламегаситель и программно переводят автомобиль под корректную работу без ошибки.',
        'why' => 'В карточке услуга описана как комплекс в одном месте. В новостях есть примеры по Kia, Audi и другим автомобилям с ошибками по катализатору.',
        'tags' => ['P0420', 'Евро-2', 'лямбда-зонд'],
    ],
    [
        'name' => 'Ремонт приборной панели Ford Focus II',
        'price' => '3 800 ₽',
        'note' => 'Цена из карточки услуги.',
        'when' => 'Панель Ford Focus II мигает, пропадает индикация, появляются ошибки или автомобиль ведет себя нестабильно из-за электронного узла.',
        'work' => 'Проверяют приборную панель и ремонтируют электронный узел, чтобы вернуть нормальную индикацию и убрать сбои.',
        'why' => 'Услуга выделена отдельно, а в отзывах есть обращения именно по Ford Focus II и перепайке приборной панели.',
        'tags' => ['Ford Focus II', 'приборная панель', 'электроника'],
    ],
    [
        'name' => 'Эндоскопия двигателя',
        'price' => '1 600 ₽',
        'note' => 'Цена из карточки услуги.',
        'when' => 'Нужно оценить состояние двигателя без разборки: перед покупкой, после ошибок или при подозрении на износ.',
        'work' => 'Через эндоскоп осматривают внутренние зоны двигателя камерой и показывают признаки, которые нельзя увидеть снаружи.',
        'why' => 'Такой осмотр помогает не принимать решение о ремонте вслепую, когда обычной внешней проверки недостаточно.',
        'tags' => ['диагностика', 'двигатель', 'осмотр'],
    ],
    [
        'name' => 'Установка и активация круиз-контроля Lada Granta FL',
        'price' => '3 800 ₽',
        'note' => 'Цена из карточки услуги.',
        'when' => 'На Granta FL нужен круиз-контроль для трассы и ежедневных поездок, но функция не активирована или не хватает детали.',
        'work' => 'Устанавливают нужную запчасть и активируют круиз-контроль под конкретную комплектацию автомобиля.',
        'why' => 'Задача зависит от комплектации. Перед визитом стоит уточнить год, версию автомобиля и наличие нужных органов управления.',
        'tags' => ['Lada Granta FL', 'круиз-контроль', 'активация'],
    ],
];

$proofStats = [
    ['value' => '5,0', 'label' => 'рейтинг в карточке Яндекс Карт'],
    ['value' => '351', 'label' => 'оценка от клиентов'],
    ['value' => '261', 'label' => 'отзыв, где можно проверить опыт других водителей'],
    ['value' => '106', 'label' => 'фото помещения, автомобилей и работ'],
];

$reviewTopics = [
    'Персонал' => '100% положительных, 204 отзыва',
    'Время ожидания' => '98% положительных, 127 отзывов',
    'Ремонт' => '100% положительных, 117 отзывов',
    'Диагностика' => '100% положительных, 44 отзыва',
    'Чип-тюнинг' => '97% положительных, 39 отзывов',
    'Тюнинг' => '97% положительных, 37 отзывов',
];

$cases = [
    [
        'title' => 'HAVAL H6: троение двигателя',
        'text' => 'В новости карточки описана диагностика HAVAL H6: нашли выгоревший транзистор управления третьим цилиндром, заменили деталь, двигатель перестал троить.',
    ],
    [
        'title' => 'УАЗ «Буханка»: автозапуск ZONT',
        'text' => 'Для коммерческого УАЗа установили ZONT ZTC-700 с GSM-модулем и дистанционным запуском, чтобы автомобиль был удобнее в рабочей эксплуатации.',
    ],
    [
        'title' => 'Ford Focus II: crash-data Airbag',
        'text' => 'В новостях есть пример удаления crash-data после ДТП с важным уточнением: сначала должна быть восстановлена система безопасности.',
    ],
    [
        'title' => 'Газель Cummins: настройка под нагрузку',
        'text' => 'Для Газели реанимации с дизельным Cummins задача была не в гонках, а в уверенной тяге, отклике и стабильной работе спецтранспорта.',
    ],
];

$process = [
    [
        'title' => '1. Называете автомобиль и симптом',
        'text' => 'Марка, модель, двигатель или коробка, если знаете, и что происходит: чек, троение, автозапуск, катализатор, панель или проводка.',
    ],
    [
        'title' => '2. Дмитрий уточняет, с чего начать',
        'text' => 'По телефону можно понять, относится ли задача к автоэлектрике, прошивке, сигнализации или нужна первичная диагностика.',
    ],
    [
        'title' => '3. Приезжаете к назначенному времени',
        'text' => 'В карточке указана предварительная запись, поэтому удобнее заранее согласовать визит и не ехать наугад.',
    ],
    [
        'title' => '4. После проверки обсуждаются работы',
        'text' => 'Стоимость зависит от автомобиля и объема задачи. Важно согласовать, что именно делается, до начала ремонта или настройки.',
    ],
];

$reviews = [
    [
        'title' => 'Цена не изменилась после работ',
        'text' => 'В отзыве про удаление катализатора и прошивку клиент отдельно отметил, что автомобиль стал ехать бодрее, а сумма осталась той, которую согласовали.',
    ],
    [
        'title' => 'После установки объяснили управление',
        'text' => 'В отзывах про сигнализацию с автозапуском пишут, что сначала помогли выбрать модель, а после монтажа показали, как пользоваться функциями.',
    ],
    [
        'title' => 'Понятно объяснили причину',
        'text' => 'Клиенты отмечают наглядную диагностику: мастер показывает, в чем проблема, и объясняет решение без давления на дополнительные работы.',
    ],
    [
        'title' => 'Нашли электрическую неисправность',
        'text' => 'Есть отзывы о ситуациях, когда проблему с электрикой не могли определить в других местах, а здесь находили причину и объясняли, что произошло.',
    ],
];

$features = [
    'Оплата картой',
    'Парковка',
    'Wi-Fi',
    'Гарантия указана в карточке',
    'Предварительная запись',
    'Выездная диагностика автомобиля',
    'Работа с китайскими, корейскими, японскими, отечественными, европейскими и импортными легковыми автомобилями',
];

$faq = [
    [
        'question' => 'Можно ли сразу назвать точную цену по телефону?',
        'answer' => 'По телефону можно сориентироваться по услуге и следующему шагу, если назвать автомобиль и симптом. Точная стоимость зависит от модели, ЭБУ, состояния узла, деталей и объема работ, поэтому ее нужно согласовать перед началом ремонта или настройки.',
    ],
    [
        'question' => 'Можно приехать без записи?',
        'answer' => 'В карточке указана предварительная запись. Чтобы не ехать зря и не ждать свободное окно, лучше заранее позвонить и согласовать время.',
    ],
    [
        'question' => 'Моя марка автомобиля подойдет?',
        'answer' => 'В карточке указаны китайские, корейские, японские, отечественные, европейские, импортные и легковые автомобили. По конкретной модели, двигателю и коробке лучше уточнить по телефону.',
    ],
    [
        'question' => 'Что сказать при звонке, чтобы быстрее понять ситуацию?',
        'answer' => 'Назовите марку, модель, год, двигатель или коробку, если знаете. Затем коротко опишите симптом: ошибка на панели, троение, пинки АКПП, проблема с автозапуском, катализатором, приборной панелью или проводкой.',
    ],
    [
        'question' => 'Можно проверить, как выглядит место и работы?',
        'answer' => 'Да. На сайте добавлена галерея из 18 фото, а в карточке Яндекс Карт указано 106 фотографий: помещение, вход, автомобили, диагностика и оборудование.',
    ],
    [
        'question' => 'Есть ли гарантия на работы?',
        'answer' => 'В карточке организации отмечена гарантия. Условия зависят от конкретной услуги, поэтому их лучше уточнить при звонке до записи.',
    ],
];

$gallery = [
    ['file' => 'gallery-01.jpg', 'alt' => 'Помещение автосервиса Автолюбитель в Узловой', 'caption' => 'Помещение и зона приема', 'class' => 'wide'],
    ['file' => 'gallery-02.jpg', 'alt' => 'Витрина с автоэлектроникой и оборудованием', 'caption' => 'Оборудование и автоэлектроника', 'class' => ''],
    ['file' => 'gallery-03.jpg', 'alt' => 'Вход в автосервис Автолюбитель на улице Гагарина 2А', 'caption' => 'Вход и фасад на Гагарина, 2А', 'class' => ''],
    ['file' => 'gallery-04.jpg', 'alt' => 'Автомобиль в боксе автосервиса Автолюбитель', 'caption' => 'Автомобиль в боксе', 'class' => 'tall'],
    ['file' => 'gallery-05.jpg', 'alt' => 'Автомобиль у входа в автосервис Автолюбитель', 'caption' => 'Приезд на диагностику', 'class' => ''],
    ['file' => 'gallery-06.jpg', 'alt' => 'Автомобиль с открытой дверью после работ по автоэлектрике', 'caption' => 'Работы с сигнализацией', 'class' => ''],
    ['file' => 'gallery-07.jpg', 'alt' => 'Автомобиль с открытым капотом в боксе', 'caption' => 'Работа под капотом', 'class' => 'wide'],
    ['file' => 'gallery-08.jpg', 'alt' => 'Автомобиль у фасада автосервиса Автолюбитель', 'caption' => 'Автомобиль у сервиса', 'class' => ''],
    ['file' => 'gallery-09.jpg', 'alt' => 'Диагностика автомобиля с открытым капотом', 'caption' => 'Диагностика двигателя', 'class' => ''],
    ['file' => 'gallery-10.jpg', 'alt' => 'Компьютерная диагностика автомобиля ноутбуком', 'caption' => 'Компьютерная диагностика', 'class' => 'tall'],
    ['file' => 'gallery-11.jpg', 'alt' => 'Работа с автомобилем под открытым капотом', 'caption' => 'Настройка и проверка', 'class' => ''],
    ['file' => 'gallery-12.jpg', 'alt' => 'Автомобиль BMW в боксе автосервиса', 'caption' => 'Автомобиль в работе', 'class' => ''],
    ['file' => 'gallery-13.jpg', 'alt' => 'Проверка мобильного управления сигнализацией', 'caption' => 'Управление с телефона', 'class' => ''],
    ['file' => 'gallery-14.jpg', 'alt' => 'Работы с проводкой автомобиля', 'caption' => 'Автоэлектрика и проводка', 'class' => ''],
    ['file' => 'gallery-15.jpg', 'alt' => 'Детали выхлопной системы и катализатора', 'caption' => 'Катализаторы и выхлоп', 'class' => ''],
    ['file' => 'gallery-16.jpg', 'alt' => 'Диагностика подкапотного пространства', 'caption' => 'Проверка под капотом', 'class' => ''],
    ['file' => 'gallery-17.jpg', 'alt' => 'Ноутбук для диагностики в салоне автомобиля', 'caption' => 'Диагностика в салоне', 'class' => 'wide'],
    ['file' => 'gallery-18.jpg', 'alt' => 'Диагностическое оборудование в автомобиле', 'caption' => 'Оборудование для проверки', 'class' => ''],
];

function h(string|int|float $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function icon(string $name): string
{
    $icons = [
        'phone' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7A2 2 0 0 1 22 16.9Z"/></svg>',
        'route' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6.5 9 4l6 2.5 6-2.5v13.5L15 20l-6-2.5L3 20V6.5Z"/><path d="M9 4v13.5M15 6.5V20"/></svg>',
        'star' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.2L5.8 21 7 14.2l-5-4.9 6.9-1L12 2Z"/></svg>',
        'clock' => '<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'shield' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-5"/></svg>',
        'bolt' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z"/></svg>',
        'tool' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5 5L3 18v3h3l6.7-6.7a4 4 0 0 0 5-5l-2.8 2.8-2-2 2.8-2.8Z"/></svg>',
        'message' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/></svg>',
        'menu' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
        'chevron' => '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>',
        'photo' => '<svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-4.5-4.5L9 18"/></svg>',
    ];

    return $icons[$name] ?? '';
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'description' => 'Диагностика автоэлектрики, чип-тюнинг, сигнализации, удаление катализаторов и проверка автомобиля в Узловой.',
    'telephone' => $business['phone'],
    'url' => $siteUrl,
    'hasMap' => $business['map_url'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'улица Гагарина, 2А',
        'addressLocality' => 'Узловая',
        'addressRegion' => 'Тульская область',
        'addressCountry' => 'RU',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => $business['geo_lat'],
        'longitude' => $business['geo_lon'],
    ],
    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'opens' => '10:30',
            'closes' => '19:00',
        ],
    ],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['rating_schema'],
        'ratingCount' => $business['rating_count'],
        'reviewCount' => $business['review_count'],
    ],
    'priceRange' => '₽₽',
    'areaServed' => 'Узловая',
    'sameAs' => [$business['map_url'], $business['vk_url'], $business['telegram_url']],
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Автолюбитель в Узловой - автоэлектрика, чип-тюнинг, сигнализации</title>
    <meta name="description" content="Автолюбитель на Гагарина, 2А: диагностика автоэлектрики, чип-тюнинг, сигнализации, катализаторы и ЭБУ. Рейтинг 5,0 на Яндекс Картах. Позвоните и опишите симптом.">
    <meta name="theme-color" content="#11151c">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Автолюбитель - автоэлектрика, ЭБУ и сигнализации в Узловой">
    <meta property="og:description" content="Позвоните Дмитрию и назовите симптом: ошибка, троение, автозапуск, катализатор, АКПП или приборная панель.">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:url" content="<?= h($siteUrl); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="canonical" href="<?= h($siteUrl); ?>">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?></script>
</head>
<body>
    <a class="skip-link" href="#main">Перейти к содержанию</a>

    <header class="site-header" data-header>
        <div class="container header-inner">
            <a class="brand" href="#top" aria-label="Автолюбитель, на первый экран">
                <span class="brand-mark">A</span>
                <span>
                    <strong><?= h($business['name']); ?></strong>
                    <small><?= h($business['descriptor']); ?></small>
                </span>
            </a>

            <nav class="main-nav" data-nav aria-label="Основная навигация">
                <a href="#services">Услуги</a>
                <a href="#proof">Доказательства</a>
                <a href="#prices">Цены</a>
                <a href="#gallery">Галерея</a>
                <a href="#reviews">Отзывы</a>
                <a href="#contacts">Контакты</a>
            </nav>

            <div class="header-actions">
                <span class="header-hours"><?= h($business['hours_short']); ?></span>
                <a class="btn btn-primary btn-sm" href="tel:<?= h($business['phone_link']); ?>">
                    <?= icon('phone'); ?>
                    Описать симптом
                </a>
                <button class="menu-button" type="button" aria-label="Открыть меню" aria-expanded="false" data-menu-button>
                    <?= icon('menu'); ?>
                </button>
            </div>
        </div>
    </header>

    <main id="main">
        <section class="hero section-dark" id="top">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">Автосервис, автотехцентр, студия тюнинга</p>
                    <h1>Автоэлектрика и чип-тюнинг в Узловой: начните с симптома, а не с догадок</h1>
                    <p class="hero-lead">
                        Если горит ошибка, троит двигатель, не работает автозапуск, пинается АКПП или есть вопрос по катализатору,
                        позвоните Дмитрию. Назовите автомобиль и проблему — станет понятнее, с чего начать и нужен ли визит на диагностику.
                    </p>
                    <div class="hero-badges" aria-label="Факты из Яндекс Карт">
                        <span><?= icon('star'); ?> Рейтинг <?= h($business['rating']); ?></span>
                        <span><?= h($business['review_count']); ?> отзыв</span>
                        <span><?= h($business['award']); ?></span>
                    </div>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="tel:<?= h($business['phone_link']); ?>">
                            <?= icon('phone'); ?>
                            Позвонить и описать проблему
                        </a>
                        <a class="btn btn-outline" href="<?= h($business['route_url']); ?>" target="_blank" rel="noopener">
                            <?= icon('route'); ?>
                            Маршрут на Гагарина, 2А
                        </a>
                    </div>
                    <p class="hero-note">
                        Чтобы разговор был предметным, подготовьте марку, модель, год и короткое описание симптома:
                        чек, троение, автозапуск, катализатор, коробка, проводка или приборная панель.
                    </p>
                </div>

                <div class="hero-visual" aria-label="Направления работ Автолюбителя">
                    <div class="diagnostic-panel">
                        <div class="panel-top">
                            <span>DL Chip</span>
                            <strong>ЭБУ / АКПП / Автоэлектрика</strong>
                        </div>
                        <div class="signal-line" aria-hidden="true"></div>
                        <div class="panel-metrics">
                            <span>Stage 1</span>
                            <span>StarLine</span>
                            <span>Евро-2</span>
                            <span>Ford Focus II</span>
                        </div>
                        <div class="panel-status">
                            <span><?= icon('shield'); ?> Предварительная запись</span>
                            <span><?= icon('clock'); ?> 10:30-19:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="brand-strip" aria-label="Ключевые факты Автолюбителя">
            <div class="brand-track">
                <span><?= icon('star'); ?> Рейтинг <?= h($business['rating']); ?></span>
                <span><?= h($business['review_count']); ?> отзыв</span>
                <span><?= h($business['award']); ?></span>
                <span><?= h($business['photos_count']); ?> фото</span>
                <span>Автоэлектрика</span>
                <span>Чип-тюнинг</span>
                <span>Сигнализации</span>
                <span><?= h($business['short_address']); ?></span>
            </div>
        </section>

        <section class="services section-light" id="services">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Второй блок - сразу услуги</p>
                    <h2>Выберите ситуацию, похожую на вашу: от ошибки ЭБУ до автозапуска</h2>
                    <p>
                        В карточках — реальные услуги из Яндекс Карт. Они помогают понять, к какой задаче относится ваш симптом
                        и какие данные стоит назвать при звонке.
                    </p>
                </div>

                <div class="service-grid">
                    <?php foreach ($services as $service): ?>
                        <article class="service-card">
                            <div class="service-card-head">
                                <span class="service-icon"><?= icon('bolt'); ?></span>
                                <div>
                                    <h3><?= h($service['name']); ?></h3>
                                    <p class="service-price"><?= h($service['price']); ?></p>
                                </div>
                            </div>
                            <dl class="service-details">
                                <div>
                                    <dt>Когда нужно</dt>
                                    <dd><?= h($service['when']); ?></dd>
                                </div>
                                <div>
                                    <dt>Что входит</dt>
                                    <dd><?= h($service['work']); ?></dd>
                                </div>
                                <div>
                                    <dt>Что важно уточнить</dt>
                                    <dd><?= h($service['why']); ?></dd>
                                </div>
                            </dl>
                            <p class="service-note"><?= h($service['note']); ?></p>
                            <div class="tag-row" aria-label="Темы услуги">
                                <?php foreach ($service['tags'] as $tag): ?>
                                    <span><?= h($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section-muted">
            <div class="container split-grid">
                <div>
                    <p class="eyebrow">Проблема</p>
                    <h2>Электрика и прошивки плохо решаются наугад</h2>
                </div>
                <div class="concern-list">
                    <p>Двигатель троит, но непонятно, причина в датчике, проводке, ЭБУ или механике.</p>
                    <p>После удаления катализатора остались чек, ошибка P0420 или повышенный расход.</p>
                    <p>Сигнализация, автозапуск, иммобилайзер или приборная панель работают нестабильно.</p>
                    <p>АКПП переключается с толчками, а обычная замена масла не отвечает на вопрос «почему».</p>
                    <p>До затрат на ремонт хочется понять, что именно проверять и какие работы действительно нужны.</p>
                </div>
            </div>
        </section>

        <section class="section-light process-section" id="process">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Как проходит обращение</p>
                    <h2>Сначала уточняется симптом, потом выбирается диагностика или работа</h2>
                    <p>
                        Такой порядок снижает риск лишних действий: мастер заранее понимает задачу,
                        а клиент не едет в сервис без понимания следующего шага.
                    </p>
                </div>
                <div class="process-grid">
                    <?php foreach ($process as $step): ?>
                        <article class="process-card">
                            <h3><?= h($step['title']); ?></h3>
                            <p><?= h($step['text']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="proof section-dark" id="proof">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Почему можно проверить до визита</p>
                    <h2>Рейтинг, отзывы и фото показывают, с какими задачами сюда уже обращались</h2>
                </div>

                <div class="stats-grid">
                    <?php foreach ($proofStats as $stat): ?>
                        <div class="stat-card">
                            <strong><?= h($stat['value']); ?></strong>
                            <span><?= h($stat['label']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="proof-grid">
                    <article class="proof-panel">
                        <h3>Что чаще всего оценивают клиенты</h3>
                        <div class="topic-list">
                            <?php foreach ($reviewTopics as $topic => $value): ?>
                                <div>
                                    <span><?= h($topic); ?></span>
                                    <strong><?= h($value); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>

                    <article class="proof-panel proof-panel-accent">
                        <h3>Факты, которые важны перед приездом</h3>
                        <ul class="check-list">
                            <?php foreach ($features as $feature): ?>
                                <li><?= icon('shield'); ?> <?= h($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="section-light">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Примеры задач</p>
                    <h2>По новостям видно не только услугу, но и причину обращения</h2>
                </div>
                <div class="case-grid">
                    <?php foreach ($cases as $case): ?>
                        <article class="case-card">
                            <h3><?= h($case['title']); ?></h3>
                            <p><?= h($case['text']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section-muted" id="prices">
            <div class="container split-grid prices-layout">
                <div>
                    <p class="eyebrow">Стоимость</p>
                    <h2>Цена зависит от автомобиля и объема работ, поэтому ее нужно согласовать до начала</h2>
                    <p>
                        В таблице указаны цены из карточки Яндекс Карт. Для автоэлектрики, ЭБУ, катализатора или сигнализации
                        итог может зависеть от модели, блока управления, состояния узла, деталей и дополнительных работ.
                    </p>
                    <a class="btn btn-primary" href="tel:<?= h($business['phone_link']); ?>">
                        <?= icon('phone'); ?>
                        Назвать автомобиль и симптом
                    </a>
                </div>

                <div class="price-list" aria-label="Цены из Яндекс Карт">
                    <?php foreach ($services as $service): ?>
                        <div class="price-row">
                            <span><?= h($service['name']); ?></span>
                            <strong><?= h($service['price']); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section-light" id="reviews">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Отзывы с Яндекс Карт</p>
                    <h2>В отзывах важны не общие похвалы, а что именно помогло клиенту</h2>
                    <p>Ниже — короткие смысловые выдержки из реальных отзывов: про цену, объяснение причины, сигнализации и сложную автоэлектрику.</p>
                </div>
                <div class="review-grid">
                    <?php foreach ($reviews as $review): ?>
                        <article class="review-card">
                            <div class="review-stars" aria-label="Оценка 5 из 5">
                                <?= icon('star'); ?><?= icon('star'); ?><?= icon('star'); ?><?= icon('star'); ?><?= icon('star'); ?>
                            </div>
                            <h3><?= h($review['title']); ?></h3>
                            <p><?= h($review['text']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="link-panel">
                    <span><?= icon('message'); ?> Полные отзывы лучше читать в карточке Яндекс Карт.</span>
                    <a href="<?= h($business['map_url']); ?>" target="_blank" rel="noopener">Проверить отзывы</a>
                </div>
            </div>
        </section>

        <section class="gallery-section section-light" id="gallery">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Галерея</p>
                    <h2>Перед визитом можно посмотреть помещение, вход и автомобили в работе</h2>
                    <p>
                        Здесь 18 фотографий из карточки «Автолюбителя»: зона приема, фасад, автомобили,
                        диагностика ноутбуком, проводка, катализаторы и оборудование.
                    </p>
                </div>

                <div class="gallery-grid">
                    <?php foreach ($gallery as $index => $photo): ?>
                        <figure class="gallery-card <?= h($photo['class']); ?>">
                            <img
                                src="assets/img/gallery/<?= h($photo['file']); ?>"
                                alt="<?= h($photo['alt']); ?>"
                                loading="<?= $index < 4 ? 'eager' : 'lazy'; ?>"
                                decoding="async"
                            >
                            <figcaption><?= h($photo['caption']); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>

                <div class="link-panel gallery-source">
                    <span><?= icon('photo'); ?> В карточке Яндекс Карт указано <?= h($business['photos_count']); ?> фото.</span>
                    <a href="<?= h($business['map_url']); ?>gallery/" target="_blank" rel="noopener">Смотреть в Яндекс Картах</a>
                </div>
            </div>
        </section>

        <section class="section-light">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Вопросы перед звонком</p>
                    <h2>Что обычно хотят понять до записи</h2>
                </div>
                <div class="faq-list">
                    <?php foreach ($faq as $item): ?>
                        <details class="faq-item">
                            <summary>
                                <span><?= h($item['question']); ?></span>
                                <?= icon('chevron'); ?>
                            </summary>
                            <p><?= h($item['answer']); ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="contacts section-dark" id="contacts">
            <div class="container contacts-grid">
                <div>
                    <p class="eyebrow">Контакты</p>
                    <h2>Позвоните Дмитрию и коротко опишите, что происходит с автомобилем</h2>
                    <div class="contact-actions">
                        <a class="btn btn-primary" href="tel:<?= h($business['phone_link']); ?>">
                            <?= icon('phone'); ?>
                            <?= h($business['phone']); ?>
                        </a>
                        <a class="btn btn-outline" href="<?= h($business['route_url']); ?>" target="_blank" rel="noopener">
                            <?= icon('route'); ?>
                            Маршрут на Гагарина, 2А
                        </a>
                    </div>
                </div>

                <address class="contact-card">
                    <div>
                        <span>Адрес</span>
                        <strong><?= h($business['short_address']); ?></strong>
                    </div>
                    <div>
                        <span>График</span>
                        <strong><?= h($business['hours_short']); ?></strong>
                    </div>
                    <div>
                        <span>Контакт</span>
                        <strong><?= h($business['contact']); ?></strong>
                    </div>
                    <div class="social-links" aria-label="Соцсети и мессенджеры">
                        <a href="<?= h($business['telegram_url']); ?>" target="_blank" rel="noopener">Telegram</a>
                        <a href="<?= h($business['whatsapp_url']); ?>" target="_blank" rel="noopener">WhatsApp</a>
                        <a href="<?= h($business['vk_url']); ?>" target="_blank" rel="noopener">VK</a>
                    </div>
                </address>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span><?= h($business['name']); ?>, <?= h($business['short_address']); ?></span>
            <a href="<?= h($business['map_url']); ?>" target="_blank" rel="noopener">Карточка на Яндекс Картах</a>
        </div>
    </footer>

    <div class="mobile-call-bar" aria-label="Быстрый звонок">
        <a href="tel:<?= h($business['phone_link']); ?>">
            <?= icon('phone'); ?>
            Позвонить и описать проблему
        </a>
    </div>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
