class WorkspaceProfileSubscribe {
    constructor(selector) {

        this.block = $(selector);
        this.tokenGenerateForm = this.block.find('#tokenGenerateForm');
    }

    init() {
        this.initTokenGenerateForm();
    }

    initTokenGenerateForm() {

        var _this = this;

        this.tokenGenerateForm.submit(function(e) {

            e.preventDefault();
            $.ajax({
                url: $(this).attr("action"),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {

                    if(response.success) {

                        _this.tokenGenerateForm.find("input[name=token]").val(response.token);
                        _this.tokenGenerateForm.find("input[type=submit]").hide();

                    } else {

                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                }
            });

            return false;
        });
    }
}