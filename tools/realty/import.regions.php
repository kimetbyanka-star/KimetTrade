<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("not_show_nav_chain", "Y");
$APPLICATION->SetTitle("ИМПОРТ: НАШ.ДОМ.РФ");

$step = intval($_REQUEST["step"]);
if($step <= 0) $step = 1;

?>
<div class="workspace-import-realty mb-4">
</div>
<script type="text/javascript">
    class WorkspaceImportRealty {

        constructor(selector) {

            this.block = $(selector);
            this.tasksInited = new ReactiveValue(false);
            this.taskRunned = new ReactiveValue(false);
            this.tasks = [];
            this.numberStep = <?=($step - 1)?>;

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
                }
            });
        }

        runTasks() {

            const _this = this;
            var allDone = true;

            this.tasks.forEach(function(item) {

                if(item.done == false) allDone = false;
                if(_this.taskRunned.value == false && item.done == false) {
                    _this.run(item);
                }
            });

            if(allDone) _this.step();
        }

        run(item) {

            const _this = this;

            this.taskRunned.value = true;
            this.beforeRun(item);

            console.log("Run: " + item.code);

            if(item.method == "get") {

                $.get({
                    url: item.url
                }).done(function (data) {

                    $.post(
                        "/tools/realty/ajax/run.tasks.php",
                        {
                            step: item.step,
                            code: item.code,
                            data: JSON.stringify(data)
                        },
                        function(result){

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

                            _this.sleep(500).then(function() {

                                _this.taskRunned.value = false;
                            });
                        });

                }).fail(function (jqXHR, textStatus, errorThrown) {

                    var taskDiv = _this.block.find("#task-" + item.code);
                    item.done = true;

                    taskDiv.find('.badge').removeClass("bg-secondary").addClass("bg-danger");
                    taskDiv.find('.spinner').remove();

                    _this.sleep(200).then(function() {

                        _this.taskRunned.value = false;
                    });
                });

            }
        }

        beforeRun(item) {

            const itemHtml = '<div id="task-' + item.code + '" class="mb-2"><div class="clearfix"><div class="badge bg-secondary p-2">' + item.name + '</div><div class="spinner spinner-border float-end" role="status"><span class="visually-hidden">Loading...</span></div></div><div class="result visually-hidden p-4" style="font-size: 80%;"></div></div>';
            this.block.append(itemHtml);
        }

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    }

    $(document).ready(function () {
        const workspace = new WorkspaceImportRealty('.workspace-import-realty');
        workspace.execute();
    });
</script>
<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>
