class JsonForm {
    constructor(options = {}) {

        this.form = $(options.selector);
        this.inputs = options.inputs;
        this.url = options.url;
        this.buttonTitle = options.buttonTitle;
        if (!this.buttonTitle) this.buttonTitle = "Отправить";
        this.callback = false;
    }

    reset() {

        this.form.find(".form-result").html('');
        this.form.find(".form-result").addClass("d-none");

        for (let index in this.inputs) {

            const input = this.inputs[index];

            this.form.find("[data-errors='" + input.name + "']").html('');
            this.form.find("[data-errors='" + input.name + "']").addClass('d-none');

            this.form.find("[data-input='" + input.name + "']").removeClass('border');
            this.form.find("[data-input='" + input.name + "']").removeClass('border-top-0');
            this.form.find("[data-input='" + input.name + "']").removeClass('border-danger');
            this.form.find("[data-input='" + input.name + "']").removeClass('p-3');

            if(input.type == "hidden") continue;
            else if(input.type == "checkbox") {
                this.form.find("[data-input='" + input.name + "'] input[type='checkbox']").prop('checked', false);
            } else {
                this.form.find("[data-input='" + input.name + "'] input").val('');
            }
        }
    }

    getInputValue(name) {

        return this.form.find("input[name='" + name + "']").val();
    }

    setInputValue(name, value) {

        this.inputs[name].value = value;

        if(this.inputs[name].type == "checkbox") {

            this.form.find("input[data-name='" + name + "']").each(function() {

                var checkboxValue = $(this).val();
                if (value.includes(checkboxValue)) $(this).prop('checked', true);
            });

        } else this.form.find("input[data-name='" + name + "']").val(value);
    }

    init() {

        const _this = this;

        if(this.form.length > 0) {

            this.form.html('');

            let formHtml = '<form method="post" action="' + this.url + '">'
            formHtml += '<div class="form-result d-none"></div>';
            formHtml += '<div class="form-inputs">';
            for (let index in this.inputs) {

                const input = this.inputs[index];
                formHtml += _this.inputHtml(input);
            }
            formHtml += '<button class="btn btn-outline-success w-100 mt-3">' + this.buttonTitle + '</button>';
            formHtml += '</div>';
            formHtml += '</form>';

            _this.form.append(formHtml);
            console.log(_this.form);
            _this.form.find("form").on("submit", function(event) {
                event.preventDefault();

                var formData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: _this.url,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {

                        if(typeof response?.result !== "undefined") {

                            _this.form.find(".form-result").html(response.result.message);
                            _this.form.find(".form-result").removeClass("d-none");
                            _this.form.find(".form-result").removeClass("alert-danger");
                            if(response.result.success) _this.form.find(".form-result").addClass("alert alert-success");
                            else _this.form.find(".form-result").addClass("alert alert-danger");

                            if(_this.callback) _this.callback(response);

                        } else if(typeof response?.form !== "undefined") {

                            _this.processResponse(response.form);
                            if(_this.callback) _this.callback(response);
                        }
                    },
                    error: function(xhr, status, error) {

                        _this.form.find(".form-result").html('Ошибка: ' + error);
                        _this.form.find(".form-result").removeClass("d-none");
                        _this.form.find(".form-result").removeClass("alert-success");
                        _this.form.find(".form-result").addClass("alert alert-danger");
                    }
                });
            });
        }
    }

    processResponse(form) {

        if(form.process == true) {

            if(form.success) {

                this.form.find(".form-result").html(form.successMessage);
                this.form.find(".form-result").removeClass("d-none");
                this.form.find(".form-result").removeClass("alert-danger");
                this.form.find(".form-result").addClass("alert alert-success");

            } else {

                if(typeof form?.errors !== "undefined" && form.errors.length > 0) {

                    const message = form.errors.join("<br>");

                    this.form.find(".form-result").html(message);
                    this.form.find(".form-result").removeClass("d-none");
                    this.form.find(".form-result").removeClass("alert-success");
                    this.form.find(".form-result").addClass("alert alert-danger");

                } else {

                    this.form.find(".form-result").html('');
                    this.form.find(".form-result").addClass("d-none");
                }
            }

        } else {

            this.form.find(".form-result").html('');
            this.form.find(".form-result").addClass("d-none");
        }

        for (let index in form.inputs) {

            const input = form.inputs[index];
            if(typeof input?.errors !== "undefined" && input.errors.length > 0) {

                const message = input.errors.join("<br>");

                this.form.find("[data-errors='" + input.name + "']").html(message);
                this.form.find("[data-errors='" + input.name + "']").removeClass('d-none');

                this.form.find("[data-input='" + input.name + "']").addClass('border');
                this.form.find("[data-input='" + input.name + "']").addClass('border-top-0');
                this.form.find("[data-input='" + input.name + "']").addClass('border-danger');
                this.form.find("[data-input='" + input.name + "']").addClass('p-3');

            } else {

                this.form.find("[data-errors='" + input.name + "']").html('');
                this.form.find("[data-errors='" + input.name + "']").addClass('d-none');

                this.form.find("[data-input='" + input.name + "']").removeClass('border');
                this.form.find("[data-input='" + input.name + "']").removeClass('border-top-0');
                this.form.find("[data-input='" + input.name + "']").removeClass('border-danger');
                this.form.find("[data-input='" + input.name + "']").removeClass('p-3');

            }

        }
    }

    processResult(callback) {

        this.callback = callback;
    }

    inputHtml(input) {

        let html = '';

        if(input.type == 'hidden') {

            html = '<input type="' + input.type + '" data-name="' + input.name + '" class="form-control" id="' + input.name + '" name="' + input.name + '" value="' + input.value + '">';

        } else if(input.type == 'checkbox') {

            html = '<div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="' + input.name + '"></div>' +
                '<div class="mb-3 rounded-bottom" data-input="' + input.name + '">' +
                '<div class="form-label">' + input.title + '</div>' +
                this.checkboxEnums(input.name, input.enums) +
                '</div>';

        } else {

            html = '<div class="d-none alert alert-danger mb-0 border-danger border-bottom-0 rounded-0 rounded-top" data-errors="' + input.name + '"></div>' +
                '<div class="mb-3 rounded-bottom" data-input="' + input.name + '">' +
                '<label for="' + input.name + '" class="form-label">' + input.title + '</label>' +
                '<input' + (input.required == true ? ' required' : '') + ' type="' + input.type + '"' + (typeof input?.pattern !== "undefined" ? ' pattern="' + input.pattern + '"' : '') + ' data-name="' + input.name + '" class="form-control" id="' + input.name + '" name="' + input.name + '" value="' + input.value + '">' +
                '</div>';
        }

        return html;
    }

    checkboxEnums(code, values) {

        var inputs = '';
        for (let id in values) {

            inputs += '<div class="mb-2 form-check"><input id="check' + code + values[id].id + '" data-name="' + code + '" class="form-check-input" type="checkbox" name="' + code + '[]" value="' + values[id].id + '"><label class="form-check-label" for="check' + code + values[id].id + '">' + values[id].name + '</div>';
        }

        return inputs;
    }
}
