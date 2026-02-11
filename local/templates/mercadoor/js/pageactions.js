class PageActions {
    constructor(selector) {

        this.selectorActions = $(selector);
        this.checkboxes = null;
        var _this = this;

        var MutationObserver = window.MutationObserver || window.WebKitMutationObserver || window.MozMutationObserver;
        var observer = new MutationObserver(function (mutations) {

            mutations.forEach(function (mutation) {
                _this.init();
            });
        });

        if(this.selectorActions) {

            var target = this.selectorActions[0];
            if(target) observer.observe(target, {attributes: true});
        }
    }

    init() {

        var _this = this;

        this.selectorActions.each(function() {

            var _element = this;

            $.ajax({
                type: "POST",
                url: '/ajax/actions/init.php',
                data: { data: $(_element)[0].dataset.request },
                success: function (data) {

                    $(_element).html(data);
                    _this.afterLoadInit(_element);
                }
            });
        });
    }

    afterLoadInit(element) {

        this.checkboxes = this.selectorActions.find(".subscribe-checkboxes");

        this.tokenGenerateForm = $(element).find('#tokenGenerateForm');
        if(this.tokenGenerateForm.length > 0) this.initTokenGenerateForm();
        if(this.checkboxes.length > 0) this.initCheckboxes();
    }

    initCheckboxes() {

        var _this = this;

        this.checkboxes.find("input[type=checkbox]").change(function() {

            var isChecked = $(this).is(":checked");
            var checkbox = $(this);

            $.ajax({
                type: "POST",
                url: '/ajax/actions/subscribe.php',
                data: {
                    type: checkbox.data("type"),
                    id: checkbox.data("id"),
                    checked: isChecked ? 'Y' : 'N'
                },
                success: function (data) {
                    // Optionally handle success response
                }
            });
        });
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