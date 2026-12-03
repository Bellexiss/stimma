<?php

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class BlogArticleConstructorAdmin
{
    const IBLOCK_ID = 28;
    const HIGHLOADBLOCK_ID = 30;
    const TAB_ID = 'blog_article_constructor';

    public static function onInit()
    {
        return [
            'TABSET' => 'BLOG_ARTICLE_CONSTRUCTOR',
            'GetTabs' => [
                'BlogArticleConstructorAdmin',
                'getTabs',
            ],
            'ShowTab' => [
                'BlogArticleConstructorAdmin',
                'showTab',
            ],
            'Action' => [
                'BlogArticleConstructorAdmin',
                'action',
            ],
            'Check' => [
                'BlogArticleConstructorAdmin',
                'check',
            ],
        ];
    }

    public static function getTabs(array $args)
    {
        if (!self::isArticleElement($args)) {
            return [];
        }

        return [
        [
            'DIV' => 'ua',
            'TAB' => 'Конструктор UA',
            'TITLE' => 'Украинская версия статьи',
            'SORT' => 500,
        ],
        [
            'DIV' => 'ru',
            'TAB' => 'Конструктор RU',
            'TITLE' => 'Русская версия статьи',
            'SORT' => 510,
        ],
    ];
    }

    public static function showTab(
        $tabName,
        array $args,
        $varsFromForm
    ) {
        if (!in_array($tabName, ['ua', 'ru'], true)) {
                return;
            }

        if (!self::isArticleElement($args)) {
            return;
        }
        $language = $tabName;
        $elementId = (int)($args['ID'] ?? 0);
        $sections = self::getSections($elementId,$language);

        ?>
        <link
    rel="stylesheet"
    href="/bitrix/php_interface/include/blog_article_constructor.css"
>
        <tr>
            <td colspan="2">
                <div
    id="blog-article-constructor-<?=htmlspecialcharsbx($language)?>"
    class="blog-article-constructor"
    data-element-id="<?=htmlspecialcharsbx($elementId)?>"
    data-language="<?=htmlspecialcharsbx($language)?>"
    data-sessid="<?=bitrix_sessid()?>"
>
                    <div class="blog-constructor__toolbar">
                        <button
    type="button"
    class="adm-btn blog-add-section"
>
    Добавить раздел
</button>
                    </div>

                    <div class="blog-sections">
                        <?php foreach ($sections as $section): ?>
                            <?php self::renderSection($section); ?>
                        <?php endforeach; ?>
                    </div>

                    <button
    type="button"
    class="adm-btn adm-btn-save blog-save-constructor"
>
    Сохранить конструктор
</button>

                    <span class="blog-constructor-status"></span>
                </div>
            </td>
        </tr>

        <?php if ($language === 'ua'): ?>
            <script>
                BX.ready(function () {
                    BX.loadScript(
                        '/bitrix/php_interface/include/blog_article_constructor.js',
                        function () {
                            console.log(
                                'Конструктор статьи: JS загружен'
                            );
                        }
                    );
                });
            </script>
        <?php endif; ?>
        <?php
    }

    public static function check(array $args)
    {
        return true;
    }

    public static function action(array $args)
    {
        return true;
    }

    private static function isArticleElement(array $args)
    {
        $iblockId = 0;

        if (isset($args['IBLOCK']['ID'])) {
            $iblockId = (int)$args['IBLOCK']['ID'];
        } elseif (isset($_REQUEST['IBLOCK_ID'])) {
            $iblockId = (int)$_REQUEST['IBLOCK_ID'];
        }

        return $iblockId === self::IBLOCK_ID;
    }

    private static function getHlEntity()
    {
        Loader::includeModule('highloadblock');

        $hlBlock = HighloadBlockTable::getById(
            self::HIGHLOADBLOCK_ID
        )->fetch();

        if (!$hlBlock) {
            throw new RuntimeException(
                'Highload-блок 30 не найден'
            );
        }

        $entity = HighloadBlockTable::compileEntity($hlBlock);

        return $entity->getDataClass();
    }

    private static function getSections(
    $elementId,
    $language
) {
    if ($elementId <= 0) {
        return [];
    }

    $entityClass = self::getHlEntity();

    $rows = $entityClass::getList([
        'filter' => [
            '=UF_ELEMENT_ID' => $elementId,
            '=UF_SECTION_ID' => 0,
            '=UF_TYPE' => 'section',
            '=UF_LANGUAGE' => $language,
        ],
        'order' => [
            'UF_SORT' => 'ASC',
            'ID' => 'ASC',
        ],
    ])->fetchAll();

    foreach ($rows as &$section) {
        $section['DATA'] = self::decodeData(
            $section['UF_DATA']
        );

        $section['BLOCKS'] = self::getBlocks(
            (int)$section['ID'],
            $elementId,
            $language
        );
    }

    return $rows;
}

    private static function getBlocks(
    $sectionId,
    $elementId,
    $language
) {
    $entityClass = self::getHlEntity();

    $rows = $entityClass::getList([
        'filter' => [
            '=UF_ELEMENT_ID' => $elementId,
            '=UF_SECTION_ID' => $sectionId,
            '=UF_LANGUAGE' => $language,
        ],
        'order' => [
            'UF_SORT' => 'ASC',
            'ID' => 'ASC',
        ],
    ])->fetchAll();

    foreach ($rows as &$block) {
        $block['DATA'] = self::decodeData(
            $block['UF_DATA']
        );
    }

    return $rows;
}

    private static function decodeData($data)
    {
        if (!$data) {
            return [];
        }

        $result = json_decode($data, true);

        return is_array($result) ? $result : [];
    }

    private static function renderSection(array $section)
    {
        $data = $section['DATA'];
        ?>
        <div
            class="blog-section"
            data-section-id="<?=intval($section['ID'])?>"
        >
            <div class="blog-section__header">
                <input
                    type="text"
                    class="adm-input blog-section__title"
                    value="<?=htmlspecialcharsbx($data['title'] ?? '')?>"
                    placeholder="Название раздела"
                >

                <button
                    type="button"
                    class="adm-btn blog-delete-section"
                >
                    Удалить раздел
                </button>
            </div>

            <div class="blog-section__blocks">
                <?php foreach ($section['BLOCKS'] as $block): ?>
                    <?php self::renderBlock($block); ?>
                <?php endforeach; ?>
            </div>

            <div class="blog-section__actions">
                <button
                    type="button"
                    class="adm-btn blog-add-block"
                    data-type="text"
                >
                    Добавить текст
                </button>

                <button
                    type="button"
                    class="adm-btn blog-add-block"
                    data-type="image"
                >
                    Добавить фото
                </button>
                <button
                    type="button"
                    class="adm-btn blog-add-block"
                    data-type="video"
                >
                    Добавить видео
                </button>
                <button
                    type="button"
                    class="adm-btn blog-add-block"
                    data-type="slider"
                >
                    Добавить слайдер
                </button>
            </div>
        </div>
        <?php
    }

    private static function renderBlock(array $block)
    {
        $data = $block['DATA'];
        $type = $block['UF_TYPE'];
        ?>
        <div
            class="blog-block"
            data-block-id="<?=intval($block['ID'])?>"
            data-type="<?=htmlspecialcharsbx($type)?>"
        >
            <div class="blog-block__header">
                <strong>
                    <?=htmlspecialcharsbx($type)?>
                </strong>

                <button
                    type="button"
                    class="adm-btn blog-delete-block"
                >
                    Удалить
                </button>
            </div>

            <?php if ($type === 'text'): ?>
                <textarea
                    class="blog-block__text"
                    rows="8"
                ><?=htmlspecialcharsbx($data['text'] ?? '')?></textarea>
            <?php endif; ?>

            <?php if ($type === 'image'): ?>
                <input
                    type="file"
                    class="blog-block__file"
                    accept="image/*"
                >

                <input
                    type="text"
                    class="adm-input blog-block__alt"
                    value="<?=htmlspecialcharsbx($data['alt'] ?? '')?>"
                    placeholder="Alt изображения"
                >
            <?php endif; ?>

            <?php if ($type === 'slider'): ?>
                <div class="blog-slider-files">
                    <input
                        type="file"
                        class="blog-block__file"
                        accept="image/*"
                        multiple
                    >
                </div>
            <?php endif; ?>

            <?php if ($type === 'video'): ?>
                <input
                    type="text"
                    class="adm-input blog-block__video-title"
                    value="<?=htmlspecialcharsbx(
                        $data['title'] ?? ''
                    )?>"
                    placeholder="Заголовок видео"
                >

                <br><br>

                <textarea
                    class="blog-block__video-caption"
                    rows="3"
                    placeholder="Подпись к видео"
                ><?=htmlspecialcharsbx(
                    $data['caption'] ?? ''
                )?></textarea>

                <br><br>

                <input
                    type="file"
                    class="blog-block__file"
                    accept="video/mp4,video/webm,video/ogg"
                >
            <?php endif; ?>
        </div>
        <?php
    }
}