<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$this->setFrameMode(true);?>
<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/css/stylesnew/blog-element.css?v=<?=strtotime(date('d.m.Y H:i:s'));?>">
<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/css/stylesnew/blog-page.css?v=<?=strtotime(date('d.m.Y H:i:s'));?>">
<?

$sections=$curSection=$popular=[];
$cntArticles=0;
$res = CIBlockSection::GetList(array('SORT'=>'ASC'), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y'), false, array('UF_*'));
while($section = $res->Fetch())
{
	$sections[] = $section;
	if($arResult['VARIABLES']['SECTION_CODE'] == $section['CODE'])
	{
		$curSection = $section;
		$cntArticles = CIBlockElement::GetList(['SORT'=>'asc'],['IBLOCK_ID' => $arParams['IBLOCK_ID'],'ACTIVE' => 'Y','ACTIVE_DATE'=>'Y','SECTION_ID'=>$section['ID']],[]);
	}
	if(count($popular) < 4)
		$popular[] = $section;
}
if(!$arResult['VARIABLES']['SECTION_CODE'])
{
	$cntArticles = CIBlockElement::GetList(['SORT'=>'asc'],['IBLOCK_ID' => $arParams['IBLOCK_ID'],'ACTIVE' => 'Y','ACTIVE_DATE'=>'Y'],[]);
	$curSection['NAME'] = LANGUAGE_ID == 'ua' ? 'Усі статті' : 'Все статьи';
	$curSection['UF_NAME_UA'] = LANGUAGE_ID == 'ua' ? 'Усі статті' : 'Все статьи';
}
?>
<div class="blog-page blog-page-category">
    	<div class="breadcrumbs-cont">
            <div class="wrapper">
                <div class="breadcrumbs-block">
                    <a href="<?= LANGUAGE_ID == 'ua' ? '/' : '/ru/' ?>" class="breadcrumb-item">
                        STIMMA
                    </a>
                    <span class="breadcrumb-sep">
                            <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 3.99998C5 4.09298 4.95927 4.18607 4.87792 4.25707L0.711272 7.89343C0.548461 8.03552 0.284816 8.03552 0.122109 7.89343C-0.0405988 7.75134 -0.0407029 7.52125 0.122109 7.37925L3.99417 3.99998L0.122108 0.620715C-0.0407032 0.478625 -0.0407032 0.248534 0.122108 0.106534C0.28492 -0.0354662 0.548564 -0.0355568 0.711272 0.106533L4.87792 3.74289C4.95927 3.81389 5 3.90698 5 3.99998Z" fill="currentcolor"></path>
                            </svg>
                        </span>
                    <a href="<?= $arParams['SEF_FOLDER'] ?>" class="breadcrumb-item">
                            Блог                   
				</a>
                    <span class="breadcrumb-sep">
                            <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 3.99998C5 4.09298 4.95927 4.18607 4.87792 4.25707L0.711272 7.89343C0.548461 8.03552 0.284816 8.03552 0.122109 7.89343C-0.0405988 7.75134 -0.0407029 7.52125 0.122109 7.37925L3.99417 3.99998L0.122108 0.620715C-0.0407032 0.478625 -0.0407032 0.248534 0.122108 0.106534C0.28492 -0.0354662 0.548564 -0.0355568 0.711272 0.106533L4.87792 3.74289C4.95927 3.81389 5 3.90698 5 3.99998Z" fill="currentcolor"></path>
                            </svg>
                        </span>
                    <span class="breadcrumb-item">
                            <?= LANGUAGE_ID == 'ua' ? $curSection['UF_NAME_UA'] : $curSection['NAME'] ?>                   
                    </span>
                </div>
            </div>
        </div>
        <div class="wrapper">
            <div class="blog-cont">
            	<div class="blog-title-cont">
                    <div class="blog-page-title">
						<?
						$count = $cntArticles;

						if ($count % 10 == 1 && $count % 100 != 11) 
							$word = LANGUAGE_ID == 'ua' ? 'стаття' : 'статья';
						 elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 12 || $count % 100 > 14)) 
							$word = LANGUAGE_ID == 'ua' ? 'статті' : 'статьи';
						 else 
							$word = LANGUAGE_ID == 'ua' ? 'статей' : 'статей';
						?>
                        <?= LANGUAGE_ID == 'ua' ? $curSection['UF_NAME_UA'] : $curSection['NAME'] ?>  (<?= $cntArticles ?> <?= $word ?>)
                    </div>
                    <div class="blog-page-semititle">
                        <?= LANGUAGE_ID == 'ua' ? $curSection['UF_DESCRIPTION_UA'] : $curSection['DESCRIPTION'] ?>
                    </div>   
                </div>
                <div class="blog-search-cont">
                    <form action="<?= $APPLICATION->GetCurPageParam('',['bsearch']) ?>">
                        <div class="blog-search-block">
                            <div class="blog-search-input">
                                <input type="text" name="bsearch" placeholder="<?= LANGUAGE_ID == 'ua' ? 'ПОШУК ПО СТАТТЯХ' : 'Поиск по статьях' ?>" value="<?= $_GET['bsearch'] ?>">
                                <button class="blog-search-input-clear">
                                    <svg width="17" height="17" viewBox="0 0 17 17" xmlns="http://www.w3.org/2000/svg">
                                        <line x1="1" y1="1" x2="16" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                        <line x1="16" y1="1" x2="1" y2="16" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
                                    </svg>
                                </button>
                            </div>
                            <button class="blog-search-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M23.6665 22.0497L17.6943 16.0775C17.4947 15.8804 17.4695 15.5697 17.6312 15.3423C18.763 13.7533 19.4299 11.8105 19.4299 9.71368C19.4299 4.35284 15.077 0 9.71368 0C4.35284 0 0 4.35284 0 9.71368C0 15.077 4.35284 19.4299 9.71368 19.4299C11.8105 19.4299 13.7533 18.763 15.3423 17.6312C15.5697 17.4695 15.8804 17.4947 16.0775 17.6943L22.0497 23.6665C22.4943 24.1112 23.2194 24.1112 23.6665 23.6665C24.1112 23.2194 24.1112 22.4943 23.6665 22.0497ZM9.71368 17.4114C5.46698 17.4114 2.016 13.963 2.016 9.71368C2.016 5.46695 5.46698 2.016 9.71368 2.016C13.963 2.016 17.4114 5.46695 17.4114 9.71368C17.4114 13.963 13.963 17.4114 9.71368 17.4114Z" fill="currentcolor"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="blog-menu-cont">
                    <div class="blog-menu-block">
                        <a href="<?= $arParams['SEF_FOLDER'] ?>" class="blog-menu-item <? if(!$arResult['VARIABLES']['SECTION_CODE']) echo 'active' ?>">
                            <?= LANGUAGE_ID == 'ua' ? 'УСІ СТАТТІ' : 'ВСЕ СТАТЬИ' ?>
                        </a>
						<?
						foreach($sections as $section)
						{
							?>
							<a href="<?= $arParams['SEF_FOLDER'] ?><?= $section['CODE'] ?>/" class="blog-menu-item <?= $arResult['VARIABLES']['SECTION_CODE'] == $section['CODE'] ? 'active' : '' ?>">
                           		<?= LANGUAGE_ID == 'ua' ? $section['UF_NAME_UA'] : $section['NAME'] ?>
                        	</a><?
						}
						?>
                    </div>
                </div>
                

				<?
				
				
				$APPLICATION->IncludeComponent(
    "bitrix:news.list", 
    "blog_news_new",
    array(
        "SEF_FOLDER" => $arParams["SEF_FOLDER"],
        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "NEWS_COUNT" => $arParams["NEWS_COUNT"],
        "SORT_BY1" => $arParams["SORT_BY1"],
        "SORT_ORDER1" => $arParams["SORT_ORDER1"],
        "SORT_BY2" => $arParams["SORT_BY2"],
        "SORT_ORDER2" => $arParams["SORT_ORDER2"],
        "FILTER_NAME" => $arParams["FILTER_NAME"],
        "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
        "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
        "CHECK_DATES" => $arParams["CHECK_DATES"],
        "DETAIL_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
	"SECTION_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
	"IBLOCK_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
        "AJAX_MODE" => $arParams["AJAX_MODE"],
        "AJAX_OPTION_JUMP" => $arParams["AJAX_OPTION_JUMP"],
        "AJAX_OPTION_STYLE" => $arParams["AJAX_OPTION_STYLE"],
        "AJAX_OPTION_HISTORY" => $arParams["AJAX_OPTION_HISTORY"],
        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
        "CACHE_TIME" => $arParams["CACHE_TIME"],
        "CACHE_FILTER" => $arParams["CACHE_FILTER"],
        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
        "PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
        "ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
        "SET_TITLE" => $arParams["SET_TITLE"],
        "SET_STATUS_404" => $arParams["SET_STATUS_404"],
        "INCLUDE_IBLOCK_INTO_CHAIN" => 'N',//$arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
        "ADD_SECTIONS_CHAIN" => 'N',//$arParams["ADD_SECTIONS_3"],
        "HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
        "PARENT_SECTION" => $arResult["VARIABLES"]["SECTION_ID"],
        "PARENT_SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
        "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
        "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
        "PAGER_TITLE" => $arParams["PAGER_TITLE"],
        "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
        "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
        "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
        "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
        "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
        "DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
        "DISPLAY_NAME" => $arParams["DISPLAY_NAME"],
        "IMG_POSITION" => "right",
        "DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
        "DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
        "AJAX_OPTION_ADDITIONAL" => "",
        "COMPONENT_TEMPLATE" => "front_news",
        //"SET_BROWSER_TITLE" => "N",
        //"SET_LAST_MODIFIED" => "N",
        "INCLUDE_SUBSECTIONS" => "Y",
        "STRICT_SECTION_CHECK" => $arParams["STRICT_SECTION_CHECK"],
        "TITLE_BLOCK" => "",
        "TITLE_BLOCK_ALL" => "",
        "ALL_URL" => "", 
        "SIZE_IN_ROW" => $arParams["SIZE_IN_ROW"],
        "TYPE_IMG" => $arParams["TYPE_IMG"],
        "SHOW_SECTION_NAME" => "Y",
        "BORDERED" => $arParams["SHOW_BORDER_ELEMENT"],
        "FON_BLOCK_2_COLS" => "N",
        "BG_POSITION" => $arParams["BG_POSITION"],
        "INCLUDE_FILE" => "",
        "SHOW_SUBSCRIBE" => "N",
        "TITLE_SHOW_FON" => $arParams["TITLE_SHOW_FON"],
        "TITLE_SUBSCRIBE" => "",
        "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
        "SHOW_404" => $arParams["SHOW_404"],
        "IS_AJAX" => CMax::checkAjaxRequest(),
        "MESSAGE_404" => "",
	"USE_PERMISSIONS"	=>	$arParams["USE_PERMISSIONS"],
	"GROUP_PERMISSIONS"	=>	$arParams["GROUP_PERMISSIONS"],
	//"USE_BG_IMAGE_ALTERNATE" => $arParams["USE_BG_IMAGE_ALTERNATE"],
    ),
    $component
);
				?>
                <div class="blog-list-category">
                    <div class="blog-list-category-title-block">
                        <div class="blog-list-category-title">
                            <?= LANGUAGE_ID == 'ua' ? 'Популярні категорії каталогу' : 'Популярные категории каталога' ?>
                        </div>
                        <div class="blog-list-category-semititle">
							<?= LANGUAGE_ID == 'ua' ? 'Добірки товарів, про які ми пишемо у блозі' : 'Подборки товаров, о которых мы пишем в блоге.' ?>
                        </div>
                    </div>
                    <div class="blog-list-category-block">
						<?
						foreach($popular as $section)
						{
							$picture = $section['PICTURE'] ? CFile::GetFileArray($section['PICTURE'])['SRC'] : '/bitrix/templates/stimma_new/images/imgnew/blcat1.jpg';
							
							?>
							<a href="<?= $arParams['SEF_FOLDER'] ?><?= $section['CODE'] ?>/" class="blog-category-element">
								<div class="blog-category-element-img">
									<img src="<?= $picture ?>">
								</div>
								<div class="blog-category-element-name">
									<?= LANGUAGE_ID == 'ua' ? $section['UF_NAME_UA'] : $section['NAME'] ?>
									<span class="icon">
										<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
											<path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
									</span>
								</div>
							</a>
						<?
						}
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    