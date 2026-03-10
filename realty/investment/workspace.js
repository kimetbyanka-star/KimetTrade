class WorkspaceRealty {
    constructor(selector) {

        this.block = $(selector);
        this.form = this.block.find('#formRealty');
        this.results = this.block.find('.results');
        this.resultsContent = this.block.find('.resultsContent');
        this.historyResults = this.block.find('.history-results');
    }

    init() {

        if(this.form.length > 0) this.initForm();
        if(this.historyResults.length > 0) this.loadHistory();
    }

    loadHistory() {

        var _this = this;

        $.ajax({
            url: '/realty/investment/ajax/history.php',
            success: function(response) {

                _this.historyResults.html(response);
            },
            error: function(xhr, status, error) {
            }
        });
    }

    initForm() {

        var _this = this;

        this.form.submit(function(e) {

            e.preventDefault();
            $.ajax({
                url: $(this).attr("action"),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {

                    _this.results.removeClass('invisible');
                    _this.resultsContent.html(response);
                    $('html, body').animate({ scrollTop: _this.results.offset().top }, 1000);
                },
                error: function(xhr, status, error) {
                }
            });

            return false;
        });
    }
}