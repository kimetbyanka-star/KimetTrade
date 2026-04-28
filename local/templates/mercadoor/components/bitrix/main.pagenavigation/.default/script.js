function initAjaxPages() {

    $(".page-ajax").click(function() {

        const href = $(this).attr("href");
        const _this = $(this);

        $(".more-elements").html('<span class="spinner-border"></span><span class="p-2 pt-1 pb-1">Загрузка...</span>');

        $.ajax({
            type: "GET",
            url: href,
            success: function (data) {
                const selector = _this.data("list-selector");
                $(".bx-pagination").remove();
                $(selector).append(data);
                initAjaxPages();
            }
        });

        return false;
    });
}


$(document).ready(function() {

    initAjaxPages();
});