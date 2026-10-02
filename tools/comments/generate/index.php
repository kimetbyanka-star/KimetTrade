<?

use Kimet\Trade\Application;

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("КОММЕНТАРИИ: ГЕНЕРАЦИЯ");

include_once ($_SERVER["DOCUMENT_ROOT"]."/tools/comments/generate/config.inc.php");

$permission = \Kimet\Trade\Permissions::get("commentsGenerate");
if($permission->access()) {
?>
<div class="workspace-generate-comments">
<div class="block-form-generate-comments">
    <form method="POST" action="/tools/comments/generate/ajax/task/">
        <div class="form-group mb-3">
            <label for="region" class="pb-1">Сущности</label>
            <select class="form-control" id="entityTypes" name="entityTypes[]" multiple>
                <?php foreach ($arConfig['entityTypes'] as $entityType): ?>
                    <option value="<?= $entityType['id'] ?>"><?= $entityType['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group mb-3">
            <input type="checkbox" id="generateResponse" name="generateResponse" value="Y">
            <label for="generateResponse">Генерировать ответы</label>
        </div>
        <button type="submit" class="btn btn-primary mb-3">Сгенерировать</button>
    </form>
</div>
<hr />
<div class="block-result-generate-comments">
    <div class="tasks-completed">
    </div>
    <div class="tasks-form-result-comments">
    </div>
</div>
</div>
<script type="text/javascript">
    class WorkspaceGenerateComments {

        constructor(selector) {

            this.block = $(selector);
            this.tasksInited = new ReactiveValue(false);

            this.entityTypes = [];
            this.generateResponse = false;
        }

        init() {

            const _this = this;
            this.block.find('.block-form-generate-comments form').on('submit', function (e) {
                e.preventDefault();
                _this.entityTypes = $('#entityTypes').val();
                _this.generateResponse = $('#generateResponse').is(':checked') ? true : false;
                _this.reloadTask();
            });

            this.reactive();
        }

        initTaskTimer() {

            const _this = this;
            setInterval(function () {
                _this.reloadTask();
            }, 1000 * 60 * 60);
        }

        reloadTask() {

            this.tasksInited.value = false;
            this.getTask();
        }

        getTask() {

            this.block.find('.block-result-generate-comments .tasks-form-result-comments').html('<div class="mb-3">Идет генерация...</div>');

            $.ajax({
                url: '/tools/comments/generate/ajax/task/',
                method: 'POST',
                data: {
                    entityTypes: this.entityTypes,
                    generateResponse: this.generateResponse ? 'Y' : 'N'
                },
                success: function (response) {

                    this.processTaskResponse(response);

                }.bind(this),
                error: function (error) {
                    console.error('Error initializing task:', error);
                }
            });
        }

        processTaskResponse(response) {

            if(response.success) {

                var html = '';
                if(response.item && response.user && response.response) {
                    html += '<div class="task-item">';
                    html += '<h5>' + response.item.name + '</h5>';
                    html += '<p>URL: <a href="' + response.item.url + '" target="_blank">' + response.item.url + '</a></p>';
                    html += '<h5>Стиль пользователя: ' + response.user.style + '</h5>';
                    html += '<p><pre>' + response.user.styleDescription + '</pre></p>';
                    html += '<h5>Генерация ответа</h5>';
                    html += '<form method="POST" class="tasks-form-result-comment-commit" action="/tools/comments/generate/ajax/commit/">';
                    html += '<input type="hidden" name="entityType" value="' + response.item.entityType + '">';
                    html += '<input type="hidden" name="entityId" value="' + response.item.entityId + '">';
                    html += '<input type="hidden" name="userId" value="' + response.user.id + '">';
                    html += '<div class="form-group mt-2 mb-2">';
                    html += '<textarea class="form-control" name="comment" rows="7">' + response.response.content + '</textarea>';
                    html += '</div>';
                    html += '<button type="submit" class="btn btn-primary mb-3">Сохранить комментарий</button>';
                    html += '</form>';
                    //html += '<p>' + response.response.reasoning + '</p>';
                    html += '</div>';
                } else {
                    html = '<div class="alert alert-info">Нет доступных задач для генерации комментариев.</div>';
                }
                this.block.find('.block-result-generate-comments .tasks-form-result-comments').html(html);

                this.initTaskResponseEvents();

            } else {
                html = '<div class="alert alert-info">' + response.message + '</div>';
                this.block.find('.block-result-generate-comments .tasks-form-result-comments').html(html);
            }

            this.initTaskTimer();
            this.tasksInited.value = true;
        }

        initTaskResponseEvents() {

            const _this = this;

            this.block.find('.block-result-generate-comments .tasks-form-result-comment-commit').on('submit', function (e) {

                e.preventDefault();

                var form = $(this);
                var data = form.serialize();
                var action = form.attr('action');

                $.ajax({
                    url: action,
                    method: 'POST',
                    data: data,
                    success: function (response) {
                        if(response.success) {

                            _this.block.find('.block-result-generate-comments .tasks-form-result-comments').html('<div class="alert alert-success">Комментарий успешно сохранен.</div>');
                            _this.tasksInited.value = false;
                        }
                    }
                });
            });
        }

        reactive() {

            const _this = this;
            this.tasksInited.nextChange().then(({ oldValue, newValue }) => {

            });
        }
    }

    const workspace = new WorkspaceGenerateComments('.workspace-generate-comments');

    $(document).ready(function () {

        workspace.init();
    });
</script>
<?php
} else {
?>
    <div class="alert alert-warning">Доступ запрещен</div>
<?php
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");