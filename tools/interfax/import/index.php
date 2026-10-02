<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИНТЕРФАКС: ИМПОРТ");

?>
<div class="workspace-import-interfax">
</div>
<a href="#" class="btn btn-danger btn-continue mt-3 mb-2">Принудительно</a>
<script type="text/javascript">
    class WorkspaceImportRealty {

        constructor(selector) {

            this.block = $(selector);
        }

        execute() {

            this.stepListTimeout();
            this.stepDetailTimeout();
            this.processTimeout();
        }

        processTimeout() {

            this.process();

            setTimeout(() => {

                this.processTimeout();

            }, 1000);
        }

        stepListTimeout() {

            this.step("list");

            setTimeout(() => {

                this.stepListTimeout();

            }, 1000 * 60 * 30);
        }

        stepDetailTimeout() {

            if(this.block.find(".task.need-process").length == 0 &&
                this.block.find(".task.processed").length == 0)
                this.step("detail");

            setTimeout(() => {

                this.stepDetailTimeout();

            }, 1000 * 60);
        }

        process() {

            const _this = this;

            if(this.block.find(".task.processed").length) return;

            this.block.find(".task.need-process:first").each(function() {

                const taskBlock = $(this);
                taskBlock.removeClass("need-process").addClass("processed");

                $.get({
                    url: taskBlock.data("url"),
                    xhrFields: {
                        withCredentials: false  // не отправлять cookies
                    }
                }).done(function (data) {

                    $.post(
                        "/tools/interfax/import/ajax/run.tasks.php",
                        {
                            id: taskBlock.data("id"),
                            type: taskBlock.data("type"),
                            ticker: taskBlock.data("ticker"),
                            data: (taskBlock.data("type") == "list" ? JSON.stringify(data) : btoa(unescape(encodeURIComponent(data))))
                        }, null, "json").
                    done(function(result) {

                        taskBlock.removeClass("need-process");

                        if(result.success) taskBlock.find(".status").removeClass("bg-secondary").addClass("bg-success")
                        else taskBlock.find(".status").removeClass("bg-secondary").addClass("bg-danger").html(result.message)

                        taskBlock.removeClass("processed");

                    }).fail(function(jqXHR, textStatus, errorThrown) {

                        taskBlock.removeClass("need-process");
                        taskBlock.find(".status").removeClass("bg-secondary").addClass("bg-danger").html("Системная ошибка")

                        taskBlock.removeClass("processed");
                    });

                }).fail(function (jqXHR, textStatus, errorThrown) {

                    console.log(_this.loadUrlInIframe(taskBlock.data("url")));

                    taskBlock.removeClass("need-process");
                    taskBlock.find(".status").removeClass("bg-secondary").addClass("bg-danger").html("Блокировка")

                    taskBlock.removeClass("processed");
                });
            });
        }

        step(type) {

            const _this = this;
            $.get( "/tools/interfax/import/ajax/get.tasks.php?type=" + type, function( data ) {

                if(data.tasks.length > 0) {

                    _this.initTasks(data.tasks);
                }
            });
        }

        initTasks(tasks) {

            var html = '';
            tasks.forEach((task) => {

                html += this.initTask(task);
            });

            this.block.append(html);
        }

        initTask(task) {

            var html = '';
            html += '<div data-id="' + task.id + '" data-type="' + task.type + '" data-ticker="' + task.ticker + '" data-url="' + task.url + '" class="d-flex task need-process mt-1 mb-1 align-items-center">';
            html += '<div class="title">[' + task.datetime + '] ' + task.name + '</div>';
            html += '<div class="status bg-secondary text-white ms-3 p-1 ps-2 pe-2 rounded">Обработка</div>';
            html += '</div>';

            return html;
        }

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }

        loadUrlInIframe(url) {

            return new Promise((resolve, reject) => {
                // Создаём iframe
                const $iframe = $('<iframe>', {
                    src: url,
                    css: { display: 'none' } // или убери, если нужно видеть
                });

                // Ждём загрузки
                $iframe.on('load', function() {
                    try {
                        // Получаем документ внутри iframe
                        const iframeDoc = this.contentDocument || this.contentWindow.document;
                        const content = iframeDoc.documentElement.outerHTML;
                        resolve(content);
                    } catch (e) {
                        reject(e); // Обычно ошибка CORS
                    }
                });

                $iframe.on('error', reject);
                $('body').append($iframe);
            });
        }

    }

    const workspace = new WorkspaceImportRealty('.workspace-import-interfax');

    $(document).ready(function () {

        workspace.execute();

        $(".btn-continue").click(function () {

            workspace.step();
            return false;
        });
    });
</script>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
