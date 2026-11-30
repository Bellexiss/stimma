$(document).ready(function(){
	
	$(document).on('click','.set_blog_comment', function()
	{
		var comment = $('[name=blog_comment]').val();
		var blog_id = $('[name=blog_id]').val();
		if(comment != '' && blog_id != '')
		$.ajax({
				url: '/ajax/new/blog_comments.php',
				dataType: "json",
				type: "POST",
				data: {action:'add_comment',blog_id:blog_id,comment:comment},
				success: function(response)
				{
					$('.success_comment').show();
					$('[name=blog_comment]').val('');
				},
			});
			return false;
	});

	$(document).on('click','.set_like',function()
	{
		var cid = $(this).attr('data-id');
		var obj = this;
		$.ajax({
				url: '/ajax/new/blog_comments.php',
				dataType: "json",
				type: "POST",
				data: {action:'set_like',cid:cid},
				success: function(response)
				{
					$(obj).find('.comment_likes_cnt').text(response.cnt);
				},
			});
			return false;
	})
	
});



document.addEventListener('DOMContentLoaded', function () {
    var shareButtons = document.querySelectorAll(
        '.js-share'
    );

    var pageUrl = window.location.href;
    var pageTitle = document.title;

    shareButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            var type = button.getAttribute(
                'data-share'
            );

            if (type === 'copy') {
                copyLink();
            }

            if (type === 'instagram') {
                copyLink(function () {
                    window.open(
                        'https://www.instagram.com/',
                        '_blank',
                        'noopener,noreferrer'
                    );
                });
            }

            if (type === 'facebook') {
                var facebookUrl =
                    'https://www.facebook.com/sharer/sharer.php' +
                    '?u=' +
                    encodeURIComponent(pageUrl);

                window.open(
                    facebookUrl,
                    'facebook-share',
                    'width=600,height=500'
                );
            }

            if (type === 'telegram') {
                var telegramUrl =
                    'https://t.me/share/url' +
                    '?url=' +
                    encodeURIComponent(pageUrl) +
                    '&text=' +
                    encodeURIComponent(pageTitle);

                window.open(
                    telegramUrl,
                    'telegram-share',
                    'width=600,height=500'
                );
            }
        });
    });

    function copyLink(callback) {
        if (
            navigator.clipboard &&
            window.isSecureContext
        ) {
            navigator.clipboard.writeText(
                pageUrl
            ).then(function () {
                showMessage('Посилання скопійовано');

                if (callback) {
                    callback();
                }
            });

            return;
        }

        var textarea = document.createElement(
            'textarea'
        );

        textarea.value = pageUrl;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        textarea.remove();

        showMessage('Посилання скопійовано');

        if (callback) {
            callback();
        }
    }

    function showMessage(message) {
        var oldMessage = document.querySelector(
            '.share-copy-message'
        );

        if (oldMessage) {
            oldMessage.remove();
        }

        var messageNode = document.createElement(
            'div'
        );

        messageNode.className =
            'share-copy-message';

        messageNode.textContent = message;

        document.body.appendChild(messageNode);

        setTimeout(function () {
            messageNode.remove();
        }, 2500);
    }
});