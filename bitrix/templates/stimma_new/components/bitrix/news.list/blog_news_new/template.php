<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>
<?use \Bitrix\Main\Localization\Loc;?>
<? global $arTheme;?>
<?
$sections=[];
$res=CIBlockSection::GetList([],['IBLOCK_ID'=>$arParams['IBLOCK_ID'],'ACTIVE'=>'Y'],false,['UF_*']);
while ($record = $res->Fetch())
    $sections[$record['ID']]=$record;
?>
<?
$fItem = $arResult['ITEMS'][0];
unset($arResult['ITEMS'][0]);
$section = CIBlockSection::GetList(array('SORT'=>'ASC'), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y','ID'=>$fItem['IBLOCK_SECTION_ID']), false, array('UF_*'))->Fetch();

?>

<div class="blog-group-items-cont">
    <div class="blog-group-item blog-group-item-solo">
        <div class="blog-element element-solo">
            <a href="<?= $fItem['DETAIL_PAGE_URL'] ?>" class="blog-element-img-block">
                <img src="<?=$fItem['FIELDS']['PREVIEW_PICTURE']['SRC']?>">
            </a>
            <div class="blog-element-info">
                <div class="blog-element-topic-block">
                    <a href="<?= $arParams['SEF_FOLDER'].$section['CODE'].'/' ?>" class="blog-element-topic">
                        <?= LANGUAGE_ID == 'ua' ? $section['UF_NAME_UA'] : $section['NAME'] ?>
                    </a>
                </div>
                <a href="<?= $fItem['DETAIL_PAGE_URL'] ?>" class="blog-element-name">
                    <?=LANGUAGE_ID == 'ua' ? $fItem['PROPERTIES']['NAME_UA']['VALUE'] : $fItem['NAME']?>
                </a>
                <div class="blog-element-text">
                    <?=LANGUAGE_ID == 'ua' ? strip_tags($fItem['PROPERTIES']['BNR_DOP_TEXT_UA']['VALUE']['TEXT']) : strip_tags($fItem['PREVIEW_TEXT'])?>
                </div>
                <div class="blog-element-details">
                    <div class="blog-element-det date">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <?
                        if($fItem['DATE_ACTIVE_FROM']) echo $fItem['DATE_ACTIVE_FROM'];
                        else echo date('d.m.Y', strtotime($fItem['DATE_CREATE']));
                        ?>
                    </div>
                    <div class="blog-element-det updated">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <?= LANGUAGE_ID == 'ua' ? 'Оновлено' : 'Обновлено' ?>: <?echo date('d.m.Y', strtotime($fItem['TIMESTAMP_X']))?>
                    </div>
                    <div class="blog-element-det read-time">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <?= $fItem['PROPERTIES']['MINUTES']['VALUE'] ?> <?= LANGUAGE_ID == 'ua' ? 'хв' : 'мин' ?> <span><?= LANGUAGE_ID == 'ua' ? 'читання' : 'чтения' ?></span>
                    </div>
                </div>
                <a href="<?= $fItem['DETAIL_PAGE_URL'] ?>" class="blog-element-btn">
                    <?= LANGUAGE_ID == 'ua' ? 'Читати' : 'Читать' ?>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                            <path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="blog-list-cont">
    <div class="blog-list-block">
        <?
        foreach($arResult['ITEMS'] as $index => $arItem)
        {
            $section = CIBlockSection::GetList(array('SORT'=>'ASC'), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y','ID'=>$arItem['IBLOCK_SECTION_ID']), false, array('UF_*'))->Fetch();
            ?>
            <div class="blog-element-cont">
                <div class="blog-element blog-element-v2">
                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="blog-element-img-block">
                        <img src="<?=$arItem['FIELDS']['PREVIEW_PICTURE']['SRC']?>">
                    </a>
                    <div class="blog-element-info">
                        <div class="blog-element-topic-block">
                            <a href="<?= $arParams['SEF_FOLDER'].$section['CODE'].'/' ?>" class="blog-element-topic">
                                <?= LANGUAGE_ID == 'ua' ? $section['UF_NAME_UA'] : $section['NAME'] ?>
                            </a>
                        </div>
                        <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="blog-element-name">
                            <?=LANGUAGE_ID == 'ua' ? $arItem['PROPERTIES']['NAME_UA']['VALUE'] : $arItem['NAME']?>
                        </a>
                        <div class="blog-element-text">
                            <?=LANGUAGE_ID == 'ua' ? strip_tags($arItem['PROPERTIES']['BNR_DOP_TEXT_UA']['VALUE']['TEXT']) : strip_tags($arItem['PREVIEW_TEXT'])?>
                        </div>
                        <div class="blog-element-details">
                            <div class="blog-element-det date">
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <?
                        if($arItem['DATE_ACTIVE_FROM']) echo $arItem['DATE_ACTIVE_FROM'];
                        else echo date('d.m.Y', strtotime($arItem['DATE_CREATE']));
                        ?>
                            </div>
                            <div class="blog-element-det updated">
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <?= LANGUAGE_ID == 'ua' ? 'Оновлено' : 'Обновлено' ?>: <?echo date('d.m.Y', strtotime($arItem['TIMESTAMP_X']))?>
                            </div>
                            <div class="blog-element-det read-time">
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <?= $arItem['PROPERTIES']['MINUTES']['VALUE'] ?> <?= LANGUAGE_ID == 'ua' ? 'хв' : 'мин' ?> <span><?= LANGUAGE_ID == 'ua' ? 'читання' : 'чтения' ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?
        }
        ?>
    </div>

    <?=$arResult['NAV_STRING']?>
</div>

