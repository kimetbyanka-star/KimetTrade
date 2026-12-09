class Comments {
    constructor(options = {}) {

        this.isAuthorized = options.isAuthorized || false;

        this.entityType = options.entityType || null;
        this.entityId = options.entityId || false;

        this.container = options.container || document.body;
        this.formNode = $(this.container).find(".block-comments-form");
        this.listNode = $(this.container).find(".block-comments-list");

        this.init();
    }

    init() {

        this.initList();

        const _this = this;

        if(_this.isAuthorized) {

            $(this.container).find(".comments-btn-add").each((index, button) => {
                $(button).on("click", (event) => {
                    event.preventDefault();
                    _this.createForm();
                    $(button).addClass("d-none");
                });
            });
        }
    }

    initList(parentCommentId = 0, callback = null) {
        this.loadList(parentCommentId, false, callback);
    }

    extraInitList(parentCommentId = 0, callback) {
        this.loadList(parentCommentId, true, callback);
    }

    loadList(parentCommentId = 0, extra = false, callback = null) {

        const _this = this;

        var commentNode = _this.listNode;
        if(parentCommentId > 0) commentNode = $(".comment-item[data-id=" + parentCommentId + "] .comment-item-children .comment-item-children-body");

        if(parentCommentId == 0 || commentNode.hasClass("d-none") || extra == true) {

            var formData = new FormData();
            formData.append('entityType', _this.listNode.data('entity-type'));
            formData.append('entityId', _this.listNode.data('entity-id'));
            formData.append('parentId', parentCommentId);

            $.ajax({
                type: "POST",
                url: '/ajax/comments/list/',
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {

                    if (response.success) {
                        _this.renderList(parentCommentId, response.comments, extra);
                        if(callback) callback();
                        $("[data-block=comments-count]").html(response.count);
                    } else {
                        _this.showAlert('Ошибка: ' + response.error, 'danger');
                    }
                },
                error: (xhr, status, error) => {
                    _this.showAlert('Ошибка: ' + error, 'danger');
                }
            });

        } else if(parentCommentId > 0 && extra == false) {

            commentNode.addClass("d-none");
        }
    }

    renderList(parentCommentId, comments, extra) {

        const _this = this;
        var commentNode = _this.listNode;
        if(parentCommentId > 0) {

            commentNode = $(".comment-item[data-id=" + parentCommentId + "] .comment-item-children .comment-item-children-body:first");
            commentNode.addClass("ms-3 ps-1");
            commentNode.removeClass("d-none");
        }

        if(comments.length > 0) {

            let html = '';

            comments.forEach(comment => {

                if($("#comment-item-" + comment.id).length == 0) {

                    const author = comment.author;
                    const likeActive = (comment.userRate == 1 ? ' active' : '');
                    const dislikeActive = (comment.userRate == -1 ? ' active' : '');
                    const groupActive = (comment.userRate == 0 ? ' active' : '');

                    html += `<div id="comment-item-${comment.id}" class="comment-item` + (extra ? ' bg-light rounded ps-2 pe-2' : '') + `" data-id="${comment.id}" data-author-id="${comment.author?.id}">
                            <div class="comment-item-body">
                                <div class="d-flex align-items-center comment-item-header">
                                    <div class="d-flex justify-content-center me-2 comment-item-rating">
                                        <div class="rating-group${groupActive}">
                                            <button class="btn-like${likeActive}" data-id="${comment.id}" data-rate="1">
                                                <i class="bi bi-hand-thumbs-up"></i>
                                            </button>
                                            <span class="rating-score">${comment.rating}</span>
                                            <button class="btn-dislike${dislikeActive}" data-id="${comment.id}" data-rate="-1">
                                                <i class="bi bi-hand-thumbs-down"></i>
                                            </button>
                                        </div>
                                    </div>                                
                                    <div class="d-flex align-items-center comment-item-author">`;

                                    if(comment.author?.avatar) {
                                        html += `<div class="comment-author-avatar">
                                                    <a href="/blog/user/${comment.author?.id}/"><img src="${comment.author?.avatar}" alt="${comment.author?.name}"></a>
                                                </div>`;
                                    }

                                    html += `<div class="comment-author-name">
                                            <a href="/blog/user/${comment.author?.id}/">${comment.author?.name}</a>
                                        </div>
                                    </div>
                                    <div class="comment-item-interval">
                                        ${comment.interval}
                                    </div>
                                </div>                                
                            </div>
                            <div class="comment-item-content mt-2 mb-1 ms-2">${comment.content}</div>`;

                    if(this.isAuthorized) {

                        html += `<div class="comment-item-actions">                                
                                <button class="btn btn-sm btn-link comment-reply">Ответить</button>
                                <!--<button class="btn btn-sm btn-link comment-edit">Редактировать</button>
                                <button class="btn btn-sm btn-link comment-hidden">Скрыть</button>-->
                            </div>
                            <div class="block-comments-form" data-id="${comment.id}" data-entity-type="${_this.entityType}" data-entity-id="${_this.entityId}">
                            </div>`;
                    }

                    html += `<div class="comment-item-children">`;

                    if (comment.cntChilds > 0) {

                        html += `<button class="btn btn-sm d-flex comment-toggle-children" data-id="${comment.id}">
                                    <span class="icon">
                                        <i class="bi bi-plus-lg"></i>
                                    </span>                                 
                                    <span class="title">Показать ответы (<span class="cnt">${comment.cntChilds}</span>)</span>
                                </button>`;
                    }

                    html += `<div class="comment-item-children-body d-none border-start border-start-1 border-success"></div></div>`
                    html += `</div>`;

                } else {

                    $("#comment-item-" + comment.id).removeClass("bg-light rounded ps-2 pe-2");
                }
            });

            if(extra == true && parentCommentId > 0) {

                commentNode.prepend(html);

            } else commentNode.append(html);

        } else if(parentCommentId == 0) {
            commentNode.append('<div class="no-comments">Нет комментариев</div>');
        }

        this.initListEvents();
    }

    expandList(open, target) {

        const title = target.find(".title");
        const icon = target.find(".icon i");
        const commentId = target.data("id");

        if(open) {

            this.initList(commentId, () => {
                title.addClass("d-none");
                icon.removeClass("bi-plus-lg").addClass("bi-dash-lg");

                const distance = parseInt(this.getGDistanceBetweenBlocks(this.listNode, target.parents(".comment-item-children:first")));
                if(this.isContentGOverflow(this.listNode)) {
                    target.parents(".comment-item-children:first").addClass("comment-item-children-start");
                    target.parents(".comment-item-children:first").css("margin-left", "-" + distance + "px");
                }
            });

        } else {

            target.parents(".comment-item-children:first").find(".comment-item-children-body:first").addClass("d-none");
            title.removeClass("d-none");
            icon.removeClass("bi-dash-lg").addClass("bi-plus-lg");
        }
    }

    getGDistanceBetweenBlocks(block1, block2) {
        var pos1 = block1.offset();
        var pos2 = block2.offset();

        // Расстояние по вертикали
        var distance = pos2.left - pos1.left;

        return distance;
    }

    isContentGOverflow(element) {
        var $el = $(element);
        return $el[0].scrollWidth > $el[0].clientWidth;
    }

    initListEvents() {

        const _this = this;

        this.listNode.find('.comment-item-rating .rating-group.active .btn-like, .comment-item-rating .rating-group.active .btn-dislike').each(function() {

            if ($(this).data("init") != true) {

                $(this).on('click', (e) => {

                    const target = $(e.currentTarget);
                    const commentId = target.data('id');
                    const rate = target.data('rate');

                    var formData = new FormData();
                    formData.append('id', commentId);
                    formData.append('rate', rate);

                    $.ajax({
                        type: "POST",
                        url: '/ajax/comments/actions/rate/',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: (response) => {

                            if (response.success) {
                                target.addClass("active");
                                target.parents(".rating-group:first").addClass("active");
                                target.parents(".rating-group:first").find(".rating-score").text(response.rating);
                            }
                        }
                    });
                });

                $(this).data("init", true);
            }
        });

        this.listNode.find('.comment-toggle-children').each(function() {

            if($(this).data("init") != true) {

                $(this).on('click', (e) => {

                    const target = $(e.currentTarget);
                    const title = $(e.currentTarget).find(".title");

                    _this.expandList(!title.hasClass("d-none"), target);
                });

                $(this).data("init", true);
            }
        });

        this.listNode.find('.comment-reply').each(function() {

            if($(this).data("init") != true) {

                $(this).on('click', (e) => {

                    const target = $(e.currentTarget);
                    const commentItem = target.closest('.comment-item');
                    const commentId = commentItem.data('id');

                    if(_this.isAuthorized) _this.createForm(commentId);
                    target.addClass("d-none");
                });

                $(this).data("init", true);
            }
        });
    }

    showAlert(message, type = 'success') {

        this.formNode.find(".alert").html(message);
        this.formNode.find(".alert").removeClass("d-none");
        this.formNode.find(".alert").removeClass("alert-success");
        this.formNode.find(".alert").removeClass("alert-danger");
        this.formNode.find(".alert").addClass("alert-" + type);

        setTimeout(() => {
            this.hideAlert();
        }, 5000);
    }

    hideAlert() {
        this.formNode.find(".alert").html('');
        this.formNode.find(".alert").addClass("d-none");
    }

    createForm(parentCommentId = 0) {

        $(".block-comments-form").html('');
        $(".comment-item-actions .btn").removeClass("d-none");
        $(".comments-btn-add").removeClass("d-none");

        const commentNode = $(".block-comments-form[data-id=" + parentCommentId + "]");
        commentNode.html('<div class="alert d-none"></div>');
        this.textareaEditor = $('<textarea>', {
            css: {
                width: '100%',
                height: '120px'
            }
        });

        commentNode.append(this.textareaEditor);

        sceditor.create(this.textareaEditor[0], {
            format: 'bbcode',
            style: '/local/templates/mercadoor/assets/libs/sceditor-3.2.1/minified/themes/content/custom.min.css',
            toolbar: 'bold,italic,strike,underline,emoticon|source',
            locale: 'ru-Ru',
            resizeEnabled: false,
            autofocus: true,
            emoticonsRoot: '/local/templates/mercadoor/assets/libs/sceditor-3.2.1/emoticons/',
            emoticons: {
                dropdown: {
                    ':)': 'bx_smile_smile.png',
                    ';)': 'bx_smile_wink.png',
                    ':D': 'bx_smile_biggrin.png',
                    '8-)': 'bx_smile_cool.png',
                    ':facepalm:': 'bx_smile_facepalm.png',
                    ':{}': 'bx_smile_kiss.png',
                    ':(': 'bx_smile_sad.png',
                    ':|': 'bx_smile_neutral.png',
                    ':oops:': 'bx_smile_redface.png',
                    ':cry:': 'bx_smile_cry.png',
                    ':evil:': 'bx_smile_evil.png',
                    ':o': 'bx_smile_eek.png',
                    ':/': 'bx_smile_confuse.png',
                    ':idea:': 'bx_smile_idea.png',
                    ':?:': 'bx_smile_question.png',
                    ':!:': 'bx_smile_exclaim.png',
                    ':like:': 'bx_smile_like.png',
                }
            }
        });

        commentNode.append($('<button>', {
            class: "btn btn-sm btn-outline-success btn-save mt-2 ms-3 mb-4",
            text: "Сохранить"
        }));

        commentNode.append($('<button>', {
            class: "btn btn-sm btn-outline-secondary btn-cancel mt-2 ms-3 mb-4",
            text: "Отменить"
        }));

        this.formNode = commentNode;

        this.initFormEvents(parentCommentId);

    }

    hideForm() {
        $(".block-comments-form").html('');
        $(".comment-item-actions .btn").removeClass("d-none");
        $(".comments-btn-add").removeClass("d-none");
    }

    initFormEvents(parentCommentId = 0) {

        const _this = this;
        const commentNode = $(".block-comments-form[data-id=" + parentCommentId + "]");

        const entityType = commentNode.data("entity-type");
        const entityId = commentNode.data("entity-id");

        commentNode.find(".btn-cancel").on("click", function() {

            _this.hideForm();
        });

        commentNode.find(".btn-save").on("click", function() {

            if (parentCommentId === 0 && _this.listNode.find(".comment-item").length === 0) {

                _this.listNode.html('');
                _this.saveComment(parentCommentId);

            } else {

                _this.initList(parentCommentId, function () {

                    _this.saveComment(parentCommentId);
                });
            }

        });
    }

    saveComment(parentCommentId = 0) {

        const _this = this;
        const commentNode = $(".block-comments-form[data-id=" + parentCommentId + "]");

        const entityType = commentNode.data("entity-type");
        const entityId = commentNode.data("entity-id");

        const instanceEditor = sceditor.instance(_this.textareaEditor[0]);

        var formData = new FormData();
        formData.append('entityType', entityType);
        formData.append('entityId', entityId);
        formData.append('parentId', parentCommentId);
        formData.append('content', instanceEditor.val());

        $.ajax({
            type: "POST",
            url: '/ajax/comments/actions/add/',
            data: formData,
            contentType: false,
            processData: false,
            success: (response) => {

                if (response.success) {

                    _this.extraInitList(parentCommentId);
                    _this.hideForm();
                } else {
                    _this.showAlert(response.message, 'danger');
                }
            },
            error: (xhr, status, error) => {
                _this.showAlert('Ошибка: ' + message, 'danger');
            }
        });
    }

}