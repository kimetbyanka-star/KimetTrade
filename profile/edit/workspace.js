class WorkspaceProfileEdit {
    constructor(selector) {

        this.block = $(selector);
        this.avatarImageInput = this.block.find('#avatarImageInput');
        this.avatarImageCrop = this.block.find('#avatarImageCrop');
        this.avatarImageCropModal = this.block.find('#avatarImageCropModal');
        this.avatarImageCropApplyBtn = this.block.find('#avatarImageCropApplyBtn');
        this.avatarImageLabel = this.block.find('#avatarImageLabel');

        this.imageUrl = null;
        this.initAvatarImageCrop = false;
    }

    init() {
        this.initAvatarImageBlock();
    }

    initAvatarImageBlock() {
        var _this = this;
        this.avatarImageInput.on('change', function () {
            _this.displayImage(this);
        });
        this.avatarImageCropApplyBtn.on('click', function () {
            var cropData = _this.avatarImageCrop.rcrop('getValues');
            var data = new FormData();
            data.append('x', cropData.x);
            data.append('y', cropData.y);
            data.append('width', cropData.width);
            data.append('height', cropData.height);
            data.append('imageUrl', _this.imageUrl);
            fetch('/profile/edit/ajax/images/set/', {
                method: 'POST',
                body: data
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) _this.avatarImageLabel.css({ background: "url('" + data.imageUrl + "') center center no-repeat" }).addClass('active');
                    _this.avatarImageCropModal.modal('hide');
                });
        });
    }

    displayImage(input) {

        var _this = this;

        if (input.files && input.files[0]) {

            var data = new FormData()
            data.append('image', input.files[0])

            fetch('/profile/edit/ajax/images/upload/', {
                method: 'POST',
                body: data
            })
                .then(response => response.json())
                .then(data => {

                    _this.imageUrl = data.imageUrl;

                    if(_this.initAvatarImageCrop) _this.avatarImageCrop.rcrop('destroy');

                    _this.avatarImageCrop.attr('src', _this.imageUrl).css({ maxWidth: '100%', height: '60vh'});
                    _this.avatarImageCropModal.modal('show');

                    _this.avatarImageCrop.rcrop({
                        minSize : [200,200],
                        preserveAspectRatio : true
                    });

                    _this.initAvatarImageCrop = true;

                })
                .catch(error => console.error(error));
        }
    }
}