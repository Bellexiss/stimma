console.log(
    'blog_article_constructor.js запущен'
);

var ajaxUrl = '/bitrix/tools/blog_article_constructor.php';

BX.ready(function () {
    console.log(
        'BX.ready сработал'
    );

    var roots = document.querySelectorAll(
        '.blog-article-constructor'
    );

    console.log(
        'Найдено конструкторов:',
        roots.length
    );

    roots.forEach(function (root) {
        initArticleConstructor(root);
    });
});

function initArticleConstructor(root) {

    console.log(
        'Инициализация конструктора:',
        root.getAttribute('data-language')
    );

    if (
        root.getAttribute(
            'data-constructor-initialized'
        ) === 'Y'
    ) {
        return;
    }

    root.setAttribute(
        'data-constructor-initialized',
        'Y'
    );
    var language = root.getAttribute('data-language');
    var elementId = root.getAttribute('data-element-id');
    var sessid = root.getAttribute('data-sessid');

    var sectionsNode = root.querySelector(
        '.blog-sections'
    );

    var addSectionButton = root.querySelector(
        '.blog-add-section'
    );

    var saveButton = root.querySelector(
        '.blog-save-constructor'
    );

    var statusNode = root.querySelector(
        '.blog-constructor-status'
    );

    if (!sectionsNode) {
        console.error('Не найден .blog-sections');
        return;
    }

    if (!addSectionButton) {
        console.error('Не найдена кнопка .blog-add-section');
        return;
    }

    addSectionButton.addEventListener(
        'click',
        function () {
            var section = BX.create('div', {
                attrs: {
                    'class': 'blog-section',
                    'data-section-id': 'new'
                },
                html:
                    '<div class="blog-section__header">' +
                        '<input type="text" ' +
                            'class="adm-input blog-section__title" ' +
                            'placeholder="Название раздела">' +

                        '<button type="button" ' +
                            'class="adm-btn blog-delete-section">' +
                            'Удалить раздел' +
                        '</button>' +
                    '</div>' +

                    '<div class="blog-section__blocks"></div>' +

                    '<div class="blog-section__actions">' +
                        '<button type="button" ' +
                            'class="adm-btn blog-add-block" ' +
                            'data-type="text">' +
                            'Добавить текст' +
                        '</button>' +

                        '<button type="button" ' +
                            'class="adm-btn blog-add-block" ' +
                            'data-type="image">' +
                            'Добавить фото' +
                        '</button>' +

                        '<button type="button" ' +
                            'class="adm-btn blog-add-block" ' +
                            'data-type="slider">' +
                            'Добавить слайдер' +
                        '</button>' +
                    '</div>'
            });

            sectionsNode.appendChild(section);
        }
    );

    root.addEventListener(
        'click',
        function (event) {
            var target = event.target;

            if (
                target.classList.contains(
                    'blog-delete-section'
                )
            ) {
                var section = target.closest(
                    '.blog-section'
                );

                if (section) {
                    section.remove();
                }

                return;
            }

            if (
                target.classList.contains(
                    'blog-delete-block'
                )
            ) {
                var block = target.closest(
                    '.blog-block'
                );

                if (block) {
                    block.remove();
                }

                return;
            }

            if (
                target.classList.contains(
                    'blog-add-block'
                )
            ) {
                var parentSection = target.closest(
                    '.blog-section'
                );

                if (parentSection) {
                    addBlock(
                        parentSection,
                        target.getAttribute('data-type')
                    );
                }
            }
        }
    );

    root.addEventListener(
        'change',
        function (event) {
            var input = event.target;

            if (
                !input.classList.contains(
                    'blog-block__file'
                )
            ) {
                return;
            }

            var block = input.closest(
                '.blog-block'
            );

            if (!block || !input.files.length) {
                return;
            }

            Array.prototype.forEach.call(
                input.files,
                function (file) {
                    var formData = new FormData();

                    formData.append('file', file);
                    formData.append('action', 'upload');
                    formData.append('language', language);
                    formData.append('element_id', elementId);
                    formData.append('sessid', sessid);

                    BX.ajax({
                        url: ajaxUrl,
                        method: 'POST',
                        data: formData,
                        preparePost: false,
                        dataType: 'json',
                        onsuccess: function (response) {
                            if (!response.success) {
                                alert(response.error);
                                return;
                            }

                            if (
                                block.getAttribute(
                                    'data-type'
                                ) === 'slider'
                            ) {
                                var slide = BX.create(
                                    'div',
                                    {
                                        attrs: {
                                            'class':
                                                'blog-slider-file',
                                            'data-file-id':
                                                response.file_id
                                        },
                                        text: response.name
                                    }
                                );

                                block.appendChild(slide);
                            } else {
                                block.setAttribute(
                                    'data-file-id',
                                    response.file_id
                                );
                            }
                        },
                        onfailure: function () {
                            alert(
                                'Ошибка загрузки изображения'
                            );
                        }
                    });
                }
            );
        }
    );

    if(saveButton)
    {
        saveButton.addEventListener(
            'click',
            function () {
                var result = [];

                sectionsNode.querySelectorAll(
                    '.blog-section'
                ).forEach(function (sectionNode) {
                    var titleNode = sectionNode.querySelector(
                        '.blog-section__title'
                    );

                    var title = titleNode
                        ? titleNode.value.trim()
                        : '';

                    if (!title) {
                        return;
                    }

                    var section = {
                        title: title,
                        code: makeCode(title),
                        blocks: []
                    };

                    sectionNode.querySelectorAll(
                        ':scope > .blog-section__blocks > .blog-block'
                    ).forEach(function (blockNode) {
                        var type = blockNode.getAttribute(
                            'data-type'
                        );

                        var blockData = {};

                        if (type === 'text') {
                            var textNode =
                                blockNode.querySelector(
                                    '.blog-block__text'
                                );

                            blockData.text = textNode
                                ? textNode.value
                                : '';
                        }

                        if (type === 'image') {
                            var altNode =
                                blockNode.querySelector(
                                    '.blog-block__alt'
                                );

                            blockData.file_id = parseInt(
                                blockNode.getAttribute(
                                    'data-file-id'
                                ) || 0,
                                10
                            );

                            blockData.alt = altNode
                                ? altNode.value
                                : '';
                        }

                        if (type === 'slider') {
                            blockData.slides = [];

                            blockNode.querySelectorAll(
                                '.blog-slider-file'
                            ).forEach(function (slideNode) {
                                blockData.slides.push({
                                    file_id: parseInt(
                                        slideNode.getAttribute(
                                            'data-file-id'
                                        ),
                                        10
                                    )
                                });
                            });
                        }


                        if (type === 'video') {
                            var videoTitleNode =
                                blockNode.querySelector(
                                    '.blog-block__video-title'
                                );

                            var videoCaptionNode =
                                blockNode.querySelector(
                                    '.blog-block__video-caption'
                                );

                            blockData.file_id = parseInt(
                                blockNode.getAttribute(
                                    'data-file-id'
                                ) || 0,
                                10
                            );

                            blockData.title = videoTitleNode
                                ? videoTitleNode.value
                                : '';

                            blockData.caption = videoCaptionNode
                                ? videoCaptionNode.value
                                : '';
                        }

                        

                        section.blocks.push({
                            type: type,
                            data: blockData
                        });
                    });

                    result.push(section);
                });

                BX.ajax({
                    url: ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'save',
                        language: language,
                        element_id: elementId,
                        sessid: sessid,
                        data: JSON.stringify(result)
                    },
                    dataType: 'json',
                    onsuccess: function (response) {
                        if (!response.success) {
                            statusNode.innerHTML =
                                '<span style="color:red">' +
                                response.error +
                                '</span>';

                            return;
                        }

                        statusNode.innerHTML =
                            '<span style="color:green">' +
                            'Сохранено' +
                            '</span>';
                    }
                });
            }
        );    
    }
    

    function addBlock(section, type) {
        var blocksNode = section.querySelector(
            '.blog-section__blocks'
        );

        var html = '';

        if (type === 'text') {
            html =
                '<textarea class="blog-block__text" ' +
                    'rows="8" ' +
                    'placeholder="Текст блока"></textarea>';
        }

        if (type === 'image') {
            html =
                '<input type="file" ' +
                    'class="blog-block__file" ' +
                    'accept="image/*">' +

                '<input type="text" ' +
                    'class="adm-input blog-block__alt" ' +
                    'placeholder="Alt изображения">';
        }

        if (type === 'slider') {
            html =
                '<input type="file" ' +
                    'class="blog-block__file" ' +
                    'accept="image/*" multiple>';
        }

        if (type === 'video') 
        {
            html =
                '<input type="text" ' +
                    'class="adm-input blog-block__video-title" ' +
                    'placeholder="Заголовок видео">' +

                '<br><br>' +

                '<textarea ' +
                    'class="blog-block__video-caption" ' +
                    'rows="3" ' +
                    'placeholder="Подпись к видео"></textarea>' +

                '<br><br>' +

                '<input type="file" ' +
                    'class="blog-block__file" ' +
                    'accept="video/mp4,video/webm,video/ogg">';
        }

        var block = BX.create('div', {
            attrs: {
                'class': 'blog-block',
                'data-block-id': 'new',
                'data-type': type
            },
            html:
                '<div class="blog-block__header">' +
                    '<strong>' + type + '</strong>' +

                    '<button type="button" ' +
                        'class="adm-btn blog-delete-block">' +
                        'Удалить' +
                    '</button>' +
                '</div>' +
                html
        });

        blocksNode.appendChild(block);
    }
}

function makeCode(value) {
    return value
        .toLowerCase()
        .replace(/[^a-zа-яё0-9\s-]/gi, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

BX.ready(function () {
    document.querySelectorAll(
        '.blog-article-constructor'
    ).forEach(function (root) {
        initArticleConstructor(root);
    });
});