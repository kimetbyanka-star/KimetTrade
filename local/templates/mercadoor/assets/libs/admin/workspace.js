class Workspace {
    constructor(selector) {

        this.block = $(selector);
        this.forms = this.block.find('form');
    }

    init() {

        this.initHtmlEditor();
        this.initForms();
        this.initBtnActions();
    }

    initHtmlEditor() {

        this.block.find('.html-editor').each((index, element) => {

            $(element).summernote({
                tabsize: 2,
                height: 200
            });
        });
    }

    initForms() {

        this.forms.each((index, form) => {

            $(form).on('submit', (event) => {

                event.preventDefault();
                this.ajaxSubmitForm(event);
            });
        });
    }

    ajaxSubmitForm(event) {

        let form = $(event.target);
        let formData = new FormData(form[0]);
        let actionUrl = form.attr('action');

        var object = {};
        formData.forEach(function(value, key){
            object[key] = value;
        });

        $.ajax({
            url: actionUrl,
            type: 'POST',
            processData: false,
            data: JSON.stringify(object),
            contentType: "application/json",
            success: (response) => {

                if (response.status === 'success') {

                    if (form[0].successResult) form[0].successResult(response.data);

                } else {
                    alert('Ошибка: ' + response.message);
                }
            },
            error: (xhr, status, error) => {
                alert('Ошибка: ' + error);
            }
        });
    }

    initBtnActions() {

        this.block.find('.btn-action').each((index, button) => {

            $(button).on('click', (event) => {

                event.preventDefault();

                let form = $(button).data('form');
                if(form) {

                    let targetForm = this.block.find('form[name=' + form + ']');
                    if (targetForm.length) targetForm.submit();
                }
            });
        });
    }

}