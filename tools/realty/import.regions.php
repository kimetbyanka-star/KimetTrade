<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИМПОРТ: НАШ.ДОМ.РФ");

$step = intval($_REQUEST["step"]);
$order = intval($_REQUEST["order"]);
//if($step <= 0) $step = 1;

if($step) {
?>
<div class="workspace-import-realty mb-4">
</div>
<hr />
<a href="#" class="btn btn-danger btn-continue">Продолжить</a>
<script type="text/javascript">
    class WorkspaceImportRealty {

        constructor(selector) {

            this.block = $(selector);
            this.tasksInited = new ReactiveValue(false);
            this.taskRunned = new ReactiveValue(false);
            this.tasks = [];
            this.numberStep = <?=($step - 1)?>;
            this.numberItem = 1;
            this.order = <?=$order?>;

            $.ajaxSetup({
                cache: false
            });

            this.reactive();
        }

        reactive() {

            this.reactiveTasksInited();
            this.reactiveTaskRunned();
        }

        reactiveTasksInited() {

            const _this = this;
            this.tasksInited.nextChange().then(({ oldValue, newValue }) => {

                _this.runTasks();
                _this.reactiveTasksInited();
            });
        }

        reactiveTaskRunned() {

            const _this = this;
            this.taskRunned.nextChange().then(({ oldValue, newValue }) => {

                if(newValue == false) _this.runTasks();
                _this.reactiveTaskRunned();
            });
        }

        execute() {

            this.step();
        }

        step() {

            const _this = this;
            $.get( "/tools/realty/ajax/get.tasks.php?step=" + (++this.numberStep), function( data ) {

                if(data.tasks.length > 0) {

                    _this.tasks = data.tasks;
                    _this.tasksInited.value = true;
                    _this.numberItem = 1;
                }
            });
        }

        runTasks() {

            const _this = this;
            var allDone = true;

            this.tasks.forEach(function(item) {

                if(_this.order > 0) {

                    item.done = true;
                    _this.order--;
                    _this.numberItem++;

                } else {

                    if (item.done == false) allDone = false;
                    if (_this.taskRunned.value == false && item.done == false) {
                        _this.run(item);
                    }
                }
            });

            <?php if(!array_key_exists("step", $_REQUEST)) { ?>if(allDone) _this.step();<?php } ?>
        }

        requestProcessData(item, data) {

            const _this = this;

            $.post(
                "/tools/realty/ajax/run.tasks.php",
                {
                    step: item.step,
                    code: item.code,
                    data: JSON.stringify(data)
                }, null, "json").done(function(result) {

                    var taskDiv = _this.block.find("#task-" + item.code);
                    item.done = true;

                    if(result.success) {

                        taskDiv.find('.badge').removeClass("bg-secondary").addClass("bg-success");
                        taskDiv.find('.spinner').remove();

                    } else {

                        taskDiv.find('.badge').removeClass("bg-secondary").addClass("bg-danger");
                        taskDiv.find('.spinner').remove();
                        taskDiv.find('.result').removeClass("visually-hidden").html(result.errors.join("<br />"));
                    }

                    _this.numberItem++;

                    _this.sleep(500).then(function() {

                        _this.taskRunned.value = false;
                    });

                }).fail(function(jqXHR, textStatus, errorThrown) {

                    var taskDiv = _this.block.find("#task-" + item.code);

                    taskDiv.find('.badge').removeClass("bg-secondary").addClass("bg-danger");
                    taskDiv.find('.spinner').remove();
                    taskDiv.find('.result').removeClass("visually-hidden").html(textStatus);

                    _this.numberItem++;

                    _this.sleep(500).then(function() {

                        _this.taskRunned.value = false;
                    });

                });
        }

        run(item) {

            const _this = this;

            this.taskRunned.value = true;
            this.beforeRun(item);

            console.log("Run: " + item.code);

            if(item.method == "get") {

                if(item.url != null) {

                    $.get({
                        url: item.url
                    }).done(function (data) {

                        _this.requestProcessData(item, data);

                    }).fail(function (jqXHR, textStatus, errorThrown) {

                        var taskDiv = _this.block.find("#task-" + item.code);
                        item.done = true;

                        taskDiv.find('.badge').removeClass("bg-secondary").addClass("bg-danger");
                        taskDiv.find('.spinner').remove();

                        _this.sleep(1000 * 2).then(function () {

                            _this.taskRunned.value = false;
                        });
                    });

                } else {

                    _this.requestProcessData(item, null);
                }
            }
        }

        continue() {

            this.taskRunned.value = false;
            this.runTasks();
        }

        beforeRun(item) {

            var taskDiv = this.block.find("#task-" + item.code);

            if(taskDiv.length <= 0) {

                const itemHtml = '<div id="task-' + item.code + '" class="mb-2"><div class="clearfix"><div class="badge bg-secondary p-2">' + item.name + ' [' + this.numberItem + '/' + this.tasks.length + ']</div><div class="spinner spinner-border float-end" role="status"><span class="visually-hidden">Loading...</span></div></div><div class="result visually-hidden p-4" style="font-size: 80%;"></div></div>';
                this.block.append(itemHtml);
            }
        }

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    }

    const workspace = new WorkspaceImportRealty('.workspace-import-realty');

    $(document).ready(function () {

        workspace.execute();

        $(".btn-continue").click(function () {

            workspace.continue();
            return false;
        });
    });
</script>
<?php
} else {
?>
<div class="row">
    <div class="col-auto">Начать с номера</div>
    <div class="col-auto"><input type="text" name="order" class="form-control" value="0"></div>
</div>
<div class="row">
    <div class="col">
        <div><a href="/tools/realty/import.regions.php?step=3" class="btn btn-success m-2 plus-order"  target="_blank">Загрузить объекты</a></div>
        <div><a href="/tools/realty/import.regions.php?step=4" class="btn btn-success m-2 plus-order"  target="_blank">Загрузить статистику продаж</a></div>
        <div><a href="/tools/realty/import.regions.php?step=7" class="btn btn-success m-2 plus-order"  target="_blank">Загрузка квартир</a></div>
        <div>
            Перетащить файл Excel от сюда https://www.fedstat.ru/indicator/31452 -> /data/stats/realty.xls<br />
            И вызов скрипта robots/stats/realty.stats.php
        </div>
        <hr />
        <div><a href="/tools/realty/stats/stat.regions.php" class="btn btn-success m-2"  target="_blank">Пересчет статистики по городам</a></div>
        <div><a href="/tools/realty/stats/price.objects.save.php" class="btn btn-success m-2"  target="_blank">Сохранить средние цены</a></div>
        <div><a href="/tools/realty/import.regions.php?step=8" class="btn btn-success m-2 plus-order"  target="_blank">Пересчет сравнений</a></div>
        <div><a href="/realty/stats/?recalc=Y" class="btn btn-success m-2"  target="_blank">Пересчет "запасов" недвижимости</a></div>
    </div>
    <div class="col">
        <div><a href="/tools/realty/import.regions.php?step=1" class="btn btn-success m-2 plus-order" target="_blank">Загрузить регионы</a></div>
        <div><a href="/tools/realty/import.regions.php?step=2" class="btn btn-success m-2 plus-order"  target="_blank">Загрузить города</a></div>
        <div><a href="/tools/realty/import.regions.php?step=5" class="btn btn-success m-2 plus-order"  target="_blank">Загрузить застройщиков</a></div>
        <div><a href="/tools/realty/import.regions.php?step=6" class="btn btn-success m-2 plus-order"  target="_blank">Загрузка фото объектов</a></div>
        <div><a href="/tools/realty/clear.images.closed.objects.php" class="btn btn-success m-2 plus-order" target="_blank">Удаление старых фото объектов</a></div>
    </div>
</div>
<script type="text/javascript">

    $(".btn.plus-order").click(function() {

        const href = $(this).attr("href") + '&order=' + $("input[name=order]").val();
        window.open(href, '_blank');

        return false;
    });
</script>
<?php
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
