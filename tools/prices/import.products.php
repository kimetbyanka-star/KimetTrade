<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИМПОРТ: ПРОДУКТЫ");

$step = trim($_REQUEST["step"]);

if($step) {
    ?>
    <div class="workspace-import-prices mb-4">
    </div>
    <hr />
    <a href="#" class="btn btn-danger btn-continue">Продолжить</a>
    <script type="text/javascript">
        class WorkspaceImportPrices {

            constructor(selector) {

                this.block = $(selector);
                this.tasksInited = new ReactiveValue(false);
                this.taskRunned = new ReactiveValue(false);
                this.tasks = [];
                this.currentStep = '<?=$step?>';
                this.numberItem = 1;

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
                $.get( "/tools/prices/ajax/get.tasks.php?step=" + this.currentStep, function( data ) {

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

                    if (item.done == false) allDone = false;
                    if (_this.taskRunned.value == false && item.done == false) {
                        _this.run(item);
                    }
                });

                <?php if(!array_key_exists("step", $_REQUEST)) { ?>if(allDone) _this.step();<?php } ?>
            }

            requestProcessData(item, data) {

                const _this = this;

                $.post(
                    "/tools/prices/ajax/run.tasks.php",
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
                            url: item.url,
                            xhrFields: {
                                withCredentials: true
                            }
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

        const workspace = new WorkspaceImportPrices('.workspace-import-prices');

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
        <div class="col">
            <div><a href="/tools/prices/import.products.php?step=magnit" class="btn btn-success m-2"  target="_blank">Импорт цен Магнит</a></div>
        </div>
    </div>
    <?php
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
