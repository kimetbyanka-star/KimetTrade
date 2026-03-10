class ReactiveValue {
    constructor(initialValue) {
        this._value = initialValue;
        this._promise = null;
        this._resolve = null;
    }

    get value() {
        return this._value;
    }

    set value(newValue) {
        const oldValue = this._value;
        this._value = newValue;

        // Выполняем промис, если он есть
        if (this._resolve) {
            this._resolve({
                oldValue,
                newValue
            });
            this._resetPromise();
        }
    }

    // Ожидать следующего изменения
    nextChange() {
        if (this._promise) {
            return this._promise;
        }

        this._promise = new Promise(resolve => {
            this._resolve = resolve;
        });

        return this._promise;
    }

    _resetPromise() {
        this._promise = null;
        this._resolve = null;
    }
}