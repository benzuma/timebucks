window.token_header = {
    'X-Access-Token': 'ffe0553bd66499409d6e90077b05f0dd1492fa35787fbb8da52049e63720decd'
};

(function(open) {
    XMLHttpRequest.prototype.open = function(method, url) {
        this.excludeToken = false;

        try {
            const hostname = "www.pond5.com";
            const urlObject = new URL(url);
            this.excludeToken = hostname && urlObject.hostname && urlObject.hostname !== hostname;
        } catch (e) {}

        open.apply(this, arguments);
    };
})(XMLHttpRequest.prototype.open);

(function(send) {
    XMLHttpRequest.prototype.send = function(data) {
        //Access token... very useful!
        this.excludeToken || this.setRequestHeader(
            'X-Access-Token',
            'ffe0553bd66499409d6e90077b05f0dd1492fa35787fbb8da52049e63720decd'
        );
        send.call(this, data);
    };
})(XMLHttpRequest.prototype.send);