<?php

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

Loader::includeModule('highloadblock');

$language = defined('LANGUAGE_ID')
    && LANGUAGE_ID === 'ru'
    ? 'ru'
    : 'ua';

$hlBlock = HighloadBlockTable::getById(30)->fetch();

if ($hlBlock && !empty($arResult['ID'])) {
    $entity = HighloadBlockTable::compileEntity($hlBlock);
    $entityClass = $entity->getDataClass();

    $sections = $entityClass::getList([
        'filter' => [
            '=UF_ELEMENT_ID' => (int)$arResult['ID'],
            '=UF_SECTION_ID' => 0,
            '=UF_TYPE' => 'section',
			'=UF_LANGUAGE' => $language,
        ],
        'order' => [
            'UF_SORT' => 'ASC',
            'ID' => 'ASC',
        ],
    ])->fetchAll();

    foreach ($sections as &$section) {
        $section['DATA'] = json_decode(
            $section['UF_DATA'],
            true
        );

        $section['BLOCKS'] = $entityClass::getList([
            'filter' => [
                '=UF_ELEMENT_ID' => (int)$arResult['ID'],
                '=UF_SECTION_ID' => (int)$section['ID'],
				'=UF_LANGUAGE' => $language,
            ],
            'order' => [
                'UF_SORT' => 'ASC',
                'ID' => 'ASC',
            ],
        ])->fetchAll();

        foreach ($section['BLOCKS'] as &$block) {
            $block['DATA'] = json_decode(
                $block['UF_DATA'],
                true
            );
        }
    }

    $arResult['ARTICLE_CONSTRUCTOR'] = $sections;
}

$res = $DB->Query('select * from blog_comments where UF_ID = ' . $arResult["ID"] .' and UF_ACTIVE = 1 order by ID desc');
while ($comment = $res->Fetch())
{
    //$me = $DB->Query('select * as cnt from blog_likes where UF_ID = ' . $arResult['ID'] .' and UF_COMMENT_ID = ' . $comment['ID'] .' and UF_USER_ID = ' . $USER->GetID())->Fetch();
    //$comment['ME'] = $me ? 1 : 0;
    $comment['LIKES'] = $DB->Query('select count(ID) as cnt from blog_likes where UF_COMMENT_ID = ' . $comment['ID'])->Fetch()['cnt'];
    $arResult['COMMENTS'][] = $comment;
}


    $res=$DB->Query('select * from blog_faq where UF_BLOG_ID = ' . $arResult['ID'] . ' and UF_LANG_ID = \''.LANGUAGE_ID.'\' order by ID asc');
    while ($record =$res->Fetch())
        $arResult['FAQ'][] = $record;

    
