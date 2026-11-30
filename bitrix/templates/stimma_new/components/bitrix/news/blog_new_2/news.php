<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?$this->setFrameMode(true);?>
<?// intro text?>
<?

require_once 'section.php';
return;

$sections=[];
$res = CIBlockSection::GetList(array('SORT'=>'ASC'), array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ACTIVE' => 'Y'), false, array('UF_*'));
while($section = $res->Fetch())
	$sections[] = $section;

?>
<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/css/stylesnew/blog-element.css?v=<?=strtotime(date('d.m.Y H:i:s'));?>">
<link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/css/stylesnew/blog-page.css?v=<?=strtotime(date('d.m.Y H:i:s'));?>">

  <div class="blog-page blog-page-category">
    	<div class="breadcrumbs-cont">
            <div class="wrapper">
                <div class="breadcrumbs-block">
                    <a href="/" class="breadcrumb-item">
                        STIMMA
                    </a>
                    <span class="breadcrumb-sep">
                            <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 3.99998C5 4.09298 4.95927 4.18607 4.87792 4.25707L0.711272 7.89343C0.548461 8.03552 0.284816 8.03552 0.122109 7.89343C-0.0405988 7.75134 -0.0407029 7.52125 0.122109 7.37925L3.99417 3.99998L0.122108 0.620715C-0.0407032 0.478625 -0.0407032 0.248534 0.122108 0.106534C0.28492 -0.0354662 0.548564 -0.0355568 0.711272 0.106533L4.87792 3.74289C4.95927 3.81389 5 3.90698 5 3.99998Z" fill="currentcolor"></path>
                            </svg>
                        </span>
                    <span class="breadcrumb-item">
                            Блог                   
                    </span>
                </div>
            </div>
        </div>
        <div class="wrapper">
            <div class="blog-cont">
            	<div class="blog-title-cont">
                    <div class="blog-page-title">
                        Ідеї образів від STIMMA (32 статті)
                    </div>
                    <div class="blog-page-semititle">
                        Готові образи та стилізація від команди STIMMA. Тут ви знайдете ідеї образів на кожен день, актуальні поєднання речей та натхнення для свого гардеробу.
                    </div>   
                </div>
                <div class="blog-menu-cont">
                    <div class="blog-menu-block">
                        <a href="<?= $arParams['SEF_FOLDER'] ?>" class="blog-menu-item active">
                            УСІ СТАТТІ
                        </a>
						<?
						foreach($sections as $section)
						{
							?>
							<a href="<?= $arParams['SEF_FOLDER'] ?><?= $section['CODE'] ?>/" class="blog-menu-item">
                           		<?= LANGUAGE_ID == 'ua' ? $section['UF_NAME_UA'] : $section['NAME'] ?>
                        	</a><?
						}
						?>
                    </div>
                </div>
                <div class="blog-group-items-cont">
                    <div class="blog-group-item blog-group-item-solo">
                        <div class="blog-element element-solo">
                            <a href="#" class="blog-element-img-block">
                                <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                            </a>
                            <div class="blog-element-info">
                                <div class="blog-element-topic-block">
                                    <a href="#" class="blog-element-topic">
                                        Ідеї образів
                                    </a>
                                </div>
                                <a href="#" class="blog-element-name">
                                    Осінній гардероб 2024: 10 стильних образів на кожен день
                                </a>
                                <div class="blog-element-text">
                                    Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                </div>
                                <div class="blog-element-details">
                                    <div class="blog-element-det date">
                                        <span class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        12.09.2024
                                    </div>
                                    <div class="blog-element-det updated">
                                        <span class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        Оновлено: 28.08.2024
                                    </div>
                                    <div class="blog-element-det read-time">
                                        <span class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        6 хв <span>читання</span>
                                    </div>
                                </div>
                                <a href="#" class="blog-element-btn">
                                    Читати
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
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-element-cont">
                            <div class="blog-element blog-element-v2">
                                <a href="#" class="blog-element-img-block">
                                    <img src="/bitrix/templates/stimma_new/images/imgnew/blogitem1.jpg">
                                </a>
                                <div class="blog-element-info">
                                    <div class="blog-element-topic-block">
                                        <a href="#" class="blog-element-topic">
                                            Ідеї образів
                                        </a>
                                    </div>
                                    <a href="#" class="blog-element-name">
                                        Осінній гардероб 2024: 10 стильних образів на кожен день
                                    </a>
                                    <div class="blog-element-text">
                                        Зібрали для вас готові луки, які легко повторити, базові речі, актуальні кольори та стильні поєднання для осіннього сезону.
                                    </div>
                                    <div class="blog-element-details">
                                        <div class="blog-element-det date">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M3 10H21M7 3V5M17 3V5M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            12.09.2024
                                        </div>
                                        <div class="blog-element-det updated">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4.06189 13C4.02104 12.6724 4 12.3387 4 12C4 7.58172 7.58172 4 12 4C14.5006 4 16.7332 5.14727 18.2002 6.94416M19.9381 11C19.979 11.3276 20 11.6613 20 12C20 16.4183 16.4183 20 12 20C9.61061 20 7.46589 18.9525 6 17.2916M9 17H6V17.2916M18.2002 4V6.94416M18.2002 6.94416V6.99993L15.2002 7M6 20V17.2916" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            Оновлено: 28.08.2024
                                        </div>
                                        <div class="blog-element-det read-time">
                                            <span class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 7V12L14.5 10.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                            6 хв <span>читання</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="pagination-cont">
                        <div class="pagination-block">
                            <a href="#" class="pagination-arrow pagination-item ">
                                <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M-3.76701e-05 6.53121C-3.76701e-05 6.68306 0.058001 6.83506 0.173931 6.95099L6.11143 12.8885C6.34344 13.1205 6.71913 13.1205 6.95099 12.8885C7.18285 12.6565 7.183 12.2808 6.95099 12.0489L1.43327 6.53121L6.95099 1.01349C7.183 0.781487 7.183 0.40579 6.95099 0.173931C6.71899 -0.0579281 6.34329 -0.0580769 6.11143 0.173931L0.173931 6.11143C0.058001 6.22736 -3.76701e-05 6.37936 -3.76701e-05 6.53121Z" fill="currentcolor"></path>
                                </svg>
                            </a>
                            <div class="padination-pages">
                                <a href="#" class="pagination-item dl5">1</a>
                                <a href="#" class="pagination-item dl6">2</a>
                                <a href="#" onclick="return false;" class="pagination-item active">3</a>
                                <a href="#" class="pagination-item dl6">4</a>
                                <a href="#" class="pagination-item dl6">5</a>
                                <span class="pagination-item pagination-sep">...</span>
                                <a href="#" class="pagination-item">5</a>
                            </div>
                            <a href="#" class="pagination-arrow pagination-item">
                                <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.12504 6.53121C7.12504 6.68306 7.067 6.83506 6.95107 6.95099L1.01357 12.8885C0.78156 13.1205 0.405865 13.1205 0.174006 12.8885C-0.0578535 12.6565 -0.058002 12.2808 0.174006 12.0489L5.69173 6.53121L0.174006 1.01349C-0.058002 0.781487 -0.058002 0.40579 0.174006 0.173931C0.406014 -0.0579281 0.781709 -0.0580769 1.01357 0.173931L6.95107 6.11143C7.067 6.22736 7.12504 6.37936 7.12504 6.53121Z" fill="currentcolor"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="blog-list-category">
                    <div class="blog-list-category-title-block">
                        <div class="blog-list-category-title">
                            Популярні категорії каталогу
                        </div>
                        <div class="blog-list-category-semititle">
                            Добірки товарів, про які ми пишемо у блозі
                        </div>
                    </div>
                    <div class="blog-list-category-block">
                        <a href="#" class="blog-category-element">
                            <div class="blog-category-element-img">
                                <img src="/bitrix/templates/stimma_new/images/imgnew/blcat1.jpg">
                            </div>
                            <div class="blog-category-element-name">
                                Сукні
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                        <a href="#" class="blog-category-element">
                            <div class="blog-category-element-img">
                                <img src="/bitrix/templates/stimma_new/images/imgnew/blcat1.jpg">
                            </div>
                            <div class="blog-category-element-name">
                                Костюми 
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                        <a href="#" class="blog-category-element">
                            <div class="blog-category-element-img">
                                <img src="/bitrix/templates/stimma_new/images/imgnew/blcat1.jpg">
                            </div>
                            <div class="blog-category-element-name">
                                Джинси 
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                        <a href="#" class="blog-category-element">
                            <div class="blog-category-element-img">
                                <img src="/bitrix/templates/stimma_new/images/imgnew/blcat1.jpg">
                            </div>
                            <div class="blog-category-element-name">
                                Трикотаж
                                <span class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 12H20M20 12L16 8M20 12L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

<?
$APPLICATION->IncludeComponent(
    "bitrix:news.list", 
    "blog_news_new",
    array(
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
