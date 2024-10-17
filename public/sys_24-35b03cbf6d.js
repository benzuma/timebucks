!(function () {
    for (
        var t,
        e = function () { },
        n = [
            "assert",
            "clear",
            "count",
            "debug",
            "dir",
            "dirxml",
            "error",
            "exception",
            "group",
            "groupCollapsed",
            "groupEnd",
            "info",
            "log",
            "markTimeline",
            "profile",
            "profileEnd",
            "table",
            "time",
            "timeEnd",
            "timeline",
            "timelineEnd",
            "timeStamp",
            "trace",
            "warn",
        ],
        r = n.length,
        i = (window.console = window.console || {});
        r--;

    )
        i[(t = n[r])] || (i[t] = e);
})(),
    (window.p5LogError = function () {
        "undefined" != typeof console && "object" == typeof console.log ? Function.prototype.call.call(console.error, console, Array.prototype.slice.call(arguments)) : console.error.apply(console, arguments);
    }),
    (function () {
        var t,
            e = Object.prototype.hasOwnProperty,
            n = ("function" == typeof Symbol && Symbol.iterator) || "@@iterator";
        if ("object" != typeof regeneratorRuntime) {
            var r = (regeneratorRuntime = "undefined" == typeof exports ? {} : exports);
            r.wrap = f;
            var i = "suspendedStart",
                o = "suspendedYield",
                s = "executing",
                u = "completed",
                c = {},
                a = (h.prototype = p.prototype);
            (l.prototype = a.constructor = h),
                (h.constructor = l),
                (l.displayName = "GeneratorFunction"),
                (r.isGeneratorFunction = function (t) {
                    var e = "function" == typeof t && t.constructor;
                    return !!e && (e === l || "GeneratorFunction" === (e.displayName || e.name));
                }),
                (r.mark = function (t) {
                    return (t.__proto__ = h), (t.prototype = Object.create(a)), t;
                }),
                (r.async = function (t, e, n, r) {
                    return new Promise(function (i, o) {
                        var s = f(t, e, n, r),
                            u = a.bind(s.next),
                            c = a.bind(s.throw);
                        function a(t) {
                            try {
                                var e = this(t),
                                    n = e.value;
                            } catch (t) {
                                return o(t);
                            }
                            e.done ? i(n) : Promise.resolve(n).then(u, c);
                        }
                        u();
                    });
                }),
                (a[n] = function () {
                    return this;
                }),
                (a.toString = function () {
                    return "[object Generator]";
                }),
                (r.keys = function (t) {
                    var e = [];
                    for (var n in t) e.push(n);
                    return (
                        e.reverse(),
                        function n() {
                            for (; e.length;) {
                                var r = e.pop();
                                if (r in t) return (n.value = r), (n.done = !1), n;
                            }
                            return (n.done = !0), n;
                        }
                    );
                }),
                (r.values = m),
                (y.prototype = {
                    constructor: y,
                    reset: function () {
                        (this.prev = 0), (this.next = 0), (this.sent = t), (this.done = !1), (this.delegate = null), this.tryEntries.forEach(v);
                        for (var n, r = 0; e.call(this, (n = "t" + r)) || r < 20; ++r) this[n] = null;
                    },
                    stop: function () {
                        this.done = !0;
                        var t = this.tryEntries[0].completion;
                        if ("throw" === t.type) throw t.arg;
                        return this.rval;
                    },
                    dispatchException: function (t) {
                        if (this.done) throw t;
                        var n = this;
                        function r(e, r) {
                            return (s.type = "throw"), (s.arg = t), (n.next = e), !!r;
                        }
                        for (var i = this.tryEntries.length - 1; i >= 0; --i) {
                            var o = this.tryEntries[i],
                                s = o.completion;
                            if ("root" === o.tryLoc) return r("end");
                            if (o.tryLoc <= this.prev) {
                                var u = e.call(o, "catchLoc"),
                                    c = e.call(o, "finallyLoc");
                                if (u && c) {
                                    if (this.prev < o.catchLoc) return r(o.catchLoc, !0);
                                    if (this.prev < o.finallyLoc) return r(o.finallyLoc);
                                } else if (u) {
                                    if (this.prev < o.catchLoc) return r(o.catchLoc, !0);
                                } else {
                                    if (!c) throw new Error("try statement without catch or finally");
                                    if (this.prev < o.finallyLoc) return r(o.finallyLoc);
                                }
                            }
                        }
                    },
                    _findFinallyEntry: function (t) {
                        for (var n = this.tryEntries.length - 1; n >= 0; --n) {
                            var r = this.tryEntries[n];
                            if (r.tryLoc <= this.prev && e.call(r, "finallyLoc") && (r.finallyLoc === t || this.prev < r.finallyLoc)) return r;
                        }
                    },
                    abrupt: function (t, e) {
                        var n = this._findFinallyEntry(),
                            r = n ? n.completion : {};
                        return (r.type = t), (r.arg = e), n ? (this.next = n.finallyLoc) : this.complete(r), c;
                    },
                    complete: function (t) {
                        if ("throw" === t.type) throw t.arg;
                        return "break" === t.type || "continue" === t.type ? (this.next = t.arg) : "return" === t.type && ((this.rval = t.arg), (this.next = "end")), c;
                    },
                    finish: function (t) {
                        var e = this._findFinallyEntry(t);
                        return this.complete(e.completion);
                    },
                    catch: function (t) {
                        for (var e = this.tryEntries.length - 1; e >= 0; --e) {
                            var n = this.tryEntries[e];
                            if (n.tryLoc === t) {
                                var r = n.completion;
                                if ("throw" === r.type) {
                                    var i = r.arg;
                                    v(n, e);
                                }
                                return i;
                            }
                        }
                        throw new Error("illegal catch attempt");
                    },
                    delegateYield: function (t, e, n) {
                        return (this.delegate = { iterator: m(t), resultName: e, nextLoc: n }), c;
                    },
                });
        }
        function f(t, e, n, r) {
            return new p(t, e, n || null, r || []);
        }
        function l() { }
        function h() { }
        function p(e, n, r, a) {
            var f = n ? Object.create(n.prototype) : this,
                l = new y(a),
                h = i;
            function p(n, a) {
                if (h === s) throw new Error("Generator is already running");
                if (h === u) return g();
                for (; ;) {
                    var f = l.delegate;
                    if (f) {
                        try {
                            var p = f.iterator[n](a);
                            (n = "next"), (a = t);
                        } catch (t) {
                            (l.delegate = null), (n = "throw"), (a = t);
                            continue;
                        }
                        if (!p.done) return (h = o), p;
                        (l[f.resultName] = p.value), (l.next = f.nextLoc), (l.delegate = null);
                    }
                    if ("next" === n) {
                        if (h === i && void 0 !== a) throw new TypeError("attempt to send " + JSON.stringify(a) + " to newborn generator");
                        h === o ? (l.sent = a) : delete l.sent;
                    } else if ("throw" === n) {
                        if (h === i) throw ((h = u), a);
                        l.dispatchException(a) && ((n = "next"), (a = t));
                    } else "return" === n && l.abrupt("return", a);
                    h = s;
                    try {
                        var d = e.call(r, l);
                        h = l.done ? u : o;
                        p = { value: d, done: l.done };
                        if (d !== c) return p;
                        l.delegate && "next" === n && (a = t);
                    } catch (t) {
                        (h = u), "next" === n ? l.dispatchException(t) : (a = t);
                    }
                }
            }
            return (f.next = p.bind(f, "next")), (f.throw = p.bind(f, "throw")), (f.return = p.bind(f, "return")), f;
        }
        function d(t) {
            var e = { tryLoc: t[0] };
            1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2]), this.tryEntries.push(e);
        }
        function v(t, e) {
            var n = t.completion || {};
            (n.type = 0 === e ? "normal" : "return"), delete n.arg, (t.completion = n);
        }
        function y(t) {
            (this.tryEntries = [{ tryLoc: "root" }]), t.forEach(d, this), this.reset();
        }
        function m(r) {
            if (r) {
                var i = r[n];
                if (i) return i.call(r);
                if ("function" == typeof r.next) return r;
                if (!isNaN(r.length)) {
                    var o = -1;
                    function s() {
                        for (; ++o < r.length;) if (e.call(r, o)) return (s.value = r[o]), (s.done = !1), s;
                        return (s.value = t), (s.done = !0), s;
                    }
                    return (s.next = s);
                }
            }
            return { next: g };
        }
        function g() {
            return { value: t, done: !0 };
        }
    })(),
    (function () {
        function t(t, e) {
            return (e || "") + " (SystemJS Error#" + t + " https://git.io/JvFET#" + t + ")";
        }
        function e(t, e) {
            if ((-1 !== t.indexOf("\\") && (t = t.replace(/\\/g, "/")), "/" === t[0] && "/" === t[1])) return e.slice(0, e.indexOf(":") + 1) + t;
            if (("." === t[0] && ("/" === t[1] || ("." === t[1] && ("/" === t[2] || (2 === t.length && (t += "/")))) || (1 === t.length && (t += "/")))) || "/" === t[0]) {
                var n,
                    r = e.slice(0, e.indexOf(":") + 1);
                if (((n = "/" === e[r.length + 1] ? ("file:" !== r ? (n = e.slice(r.length + 2)).slice(n.indexOf("/") + 1) : e.slice(8)) : e.slice(r.length + ("/" === e[r.length]))), "/" === t[0]))
                    return e.slice(0, e.length - n.length - 1) + t;
                for (var i = n.slice(0, n.lastIndexOf("/") + 1) + t, o = [], s = -1, u = 0; i.length > u; u++)
                    -1 !== s
                        ? "/" === i[u] && (o.push(i.slice(s, u + 1)), (s = -1))
                        : "." === i[u]
                            ? "." !== i[u + 1] || ("/" !== i[u + 2] && u + 2 !== i.length)
                                ? "/" === i[u + 1] || u + 1 === i.length
                                    ? (u += 1)
                                    : (s = u)
                                : (o.pop(), (u += 2))
                            : (s = u);
                return -1 !== s && o.push(i.slice(s)), e.slice(0, e.length - n.length) + o.join("");
            }
        }
        function n(t, n) {
            return e(t, n) || (-1 !== t.indexOf(":") ? t : e("./" + t, n));
        }
        function r(t, e) {
            for (var n in e) t[n] = e[n];
            return t;
        }
        function i(t, n, r, i, o) {
            for (var s in t) {
                var a = e(s, r) || s,
                    f = t[s];
                if ("string" == typeof f) {
                    var l = c(i, e(f, r) || f, o);
                    l ? (n[a] = l) : u("W1", s, f, "bare specifier did not resolve");
                }
            }
        }
        function o(t, e) {
            if (e[t]) return t;
            var n = t.length;
            do {
                var r = t.slice(0, n + 1);
                if (r in e) return r;
            } while (-1 !== (n = t.lastIndexOf("/", n - 1)));
        }
        function s(t, e) {
            var n = o(t, e);
            if (n) {
                var r = e[n];
                if (null === r) return;
                if (n.length >= t.length || "/" === r[r.length - 1]) return r + t.slice(n.length);
                u("W2", n, r, "should have a trailing '/'");
            }
        }
        function u(e, n, r, i) {
            console.warn(t(e, "Package target " + i + ", resolving target '" + r + "' for " + n));
        }
        function c(t, e, n) {
            for (var r = t.scopes, i = n && o(n, r); i;) {
                var u = s(e, r[i]);
                if (u) return u;
                i = o(i.slice(0, i.lastIndexOf("/")), r);
            }
            return s(e, t.imports) || (-1 !== e.indexOf(":") && e);
        }
        function a() {
            this[P] = {};
        }
        function f(t) {
            return t.id;
        }
        function l(t, e, n) {
            if ((t.onload(n, e.id, e.d && e.d.map(f)), n)) throw n;
        }
        function h(t, e) {
            m && [].forEach.call(document.querySelectorAll('script[type="systemjs-importmap"]' + e), t);
        }
        function p() {
            [].forEach.call(document.querySelectorAll("script[type=systemjs-module]"), function (t) {
                t.src && System.import("import:" === t.src.slice(0, 7) ? t.src.slice(7) : n(t.src, d));
            });
        }
        var d,
            v = "undefined" != typeof Symbol,
            y = "undefined" != typeof self,
            m = "undefined" != typeof document,
            g = y ? self : global;
        if (m) {
            var w = document.querySelector("base[href]");
            w && (d = w.href);
        }
        if (!d && "undefined" != typeof location) {
            var b = (d = location.href.split("#")[0].split("?")[0]).lastIndexOf("/");
            -1 !== b && (d = d.slice(0, b + 1));
        }
        var x,
            E = v && Symbol.toStringTag,
            P = v ? Symbol() : "@",
            S = a.prototype;
        (S.import = function (e, n) {
            var r = this;
            return Promise.resolve(r.prepareImport())
                .then(function () {
                    return r.resolve(e, n);
                })
                .then(function (e) {
                    var n = (function e(n, r, i) {
                        var o = n[P][r];
                        if (o) return o;
                        var s = [],
                            u = Object.create(null);
                        E && Object.defineProperty(u, E, { value: "Module" });
                        var c = Promise.resolve()
                            .then(function () {
                                return n.instantiate(r, i);
                            })
                            .then(function (e) {
                                if (!e) throw Error(t(2, "Module " + r + " did not instantiate"));
                                var i = e[1](
                                    function (t, e) {
                                        o.h = !0;
                                        var n = !1;
                                        if ("object" != typeof t) (t in u && u[t] === e) || ((u[t] = e), (n = !0));
                                        else {
                                            for (var r in t) (e = t[r]), (r in u && u[r] === e) || ((u[r] = e), (n = !0));
                                            t.__esModule && (u.__esModule = t.__esModule);
                                        }
                                        if (n) for (var i = 0; s.length > i; i++) s[i](u);
                                        return e;
                                    },
                                    2 === e[1].length
                                        ? {
                                            import: function (t) {
                                                return n.import(t, r);
                                            },
                                            meta: n.createContext(r),
                                        }
                                        : void 0
                                );
                                return (o.e = i.execute || function () { }), [e[0], i.setters || []];
                            }),
                            a = (c = c.catch(function (t) {
                                l(n, o, t);
                            })).then(function (t) {
                                return Promise.all(
                                    t[0].map(function (i, o) {
                                        var s = t[1][o];
                                        return Promise.resolve(n.resolve(i, r)).then(function (t) {
                                            var i = e(n, t, r);
                                            return Promise.resolve(i.I).then(function () {
                                                return s && (i.i.push(s), (!i.h && i.I) || s(i.n)), i;
                                            });
                                        });
                                    })
                                ).then(function (t) {
                                    o.d = t;
                                });
                            });
                        return (
                            a.catch(function (t) {
                                (o.e = null), (o.er = t);
                            }),
                            (o = n[P][r] = { id: r, i: s, n: u, I: c, L: a, h: !1, d: void 0, e: void 0, er: void 0, E: void 0, C: void 0 })
                        );
                    })(r, e);
                    return (
                        n.C ||
                        (function (t, e) {
                            return (e.C = (function t(e, n, r) {
                                if (!r[n.id])
                                    return (
                                        (r[n.id] = !0),
                                        Promise.resolve(n.L).then(function () {
                                            return Promise.all(
                                                n.d.map(function (n) {
                                                    return t(e, n, r);
                                                })
                                            );
                                        })
                                    );
                            })(t, e, {})
                                .then(function () {
                                    return (function t(e, n, r) {
                                        function i() {
                                            try {
                                                var t = n.e.call(O);
                                                if (t)
                                                    return (
                                                        (t = t.then(
                                                            function () {
                                                                (n.C = n.n), (n.E = null), l(e, n, null);
                                                            },
                                                            function (t) {
                                                                l(e, n, t);
                                                            }
                                                        )),
                                                        (n.E = n.E || t)
                                                    );
                                                (n.C = n.n), l(e, n, null);
                                            } catch (t) {
                                                (n.er = t), l(e, n, t);
                                            } finally {
                                                (n.L = n.I = void 0), (n.e = null);
                                            }
                                        }
                                        if (!r[n.id]) {
                                            if (((r[n.id] = !0), !n.e)) {
                                                if (n.er) throw n.er;
                                                return n.E ? n.E : void 0;
                                            }
                                            var o;
                                            return (
                                                n.d.forEach(function (i) {
                                                    try {
                                                        (s = t(e, i, r)) &&
                                                            (s.catch(function (t) {
                                                                l(e, n, t);
                                                            }),
                                                                (o = o || []).push(s));
                                                    } catch (t) {
                                                        l(e, n, t);
                                                    }
                                                    var s;
                                                }),
                                                o ? Promise.all(o).then(i) : i()
                                            );
                                        }
                                    })(t, e, {});
                                })
                                .then(function () {
                                    return e.n;
                                }));
                        })(r, n)
                    );
                });
        }),
            (S.createContext = function (t) {
                return { url: t };
            }),
            (S.onload = function () { }),
            (S.register = function (t, e) {
                x = [t, e];
            }),
            (S.getRegister = function () {
                var t = x;
                return (x = void 0), t;
            });
        var O = Object.freeze(Object.create(null));
        g.System = new a();
        var _ = v ? Symbol() : "#",
            j = v ? Symbol() : "$";
        h(function (t) {
            t._t = fetch(t.src).then(function (t) {
                return t.text();
            });
        }, "[src]"),
            (S.prepareImport = function () {
                var e = this;
                return (
                    e[j] ||
                    ((e[_] = { imports: {}, scopes: {} }),
                        (e[j] = Promise.resolve()),
                        h(function (o) {
                            e[j] = e[j].then(function () {
                                return (
                                    o._t ||
                                    (o.src &&
                                        fetch(o.src).then(function (t) {
                                            return t.text();
                                        })) ||
                                    Promise.resolve(o.innerHTML)
                                )
                                    .then(function (e) {
                                        try {
                                            return JSON.parse(e);
                                        } catch (e) {
                                            throw Error(t(1, "systemjs-importmap contains invalid JSON"));
                                        }
                                    })
                                    .then(function (t) {
                                        e[_] = (function (t, e, o) {
                                            var s = { imports: r({}, o.imports), scopes: r({}, o.scopes) };
                                            if ((t.imports && i(t.imports, s.imports, e, o, null), t.scopes))
                                                for (var u in t.scopes) {
                                                    var c = n(u, e);
                                                    i(t.scopes[u], s.scopes[c] || (s.scopes[c] = {}), e, o, c);
                                                }
                                            return s;
                                        })(t, o.src || d, e[_]);
                                    });
                            });
                        }, "")),
                    e[j]
                );
            }),
            (S.resolve = function (n, r) {
                return (
                    c(this[_], e(n, (r = r || d)) || n, r) ||
                    (function (e, n) {
                        throw Error(t(8, "Unable to resolve bare specifier '" + e + (n ? "' from " + n : "'")));
                    })(n, r)
                );
            });
        var L,
            T,
            q = S.register;
        (S.register = function (t, e) {
            q.call(this, t, e);
        }),
            (S.createScript = function (t) {
                var e = document.createElement("script");
                return (e.charset = "utf-8"), (e.async = !0), (e.crossOrigin = "anonymous"), (e.src = t), e;
            }),
            (S.instantiate = function (e, n) {
                var r = this;
                return new Promise(function (i, o) {
                    var s = S.createScript(e);
                    s.addEventListener("error", function () {
                        o(Error(t(3, "Error loading " + e + (n ? " from " + n : ""))));
                    }),
                        s.addEventListener("load", function () {
                            document.head.removeChild(s), L === e ? o(T) : i(r.getRegister());
                        }),
                        document.head.appendChild(s);
                });
            }),
            m &&
            (window.addEventListener("error", function (t) {
                (L = t.filename), (T = t.error);
            }),
                window.addEventListener("DOMContentLoaded", p),
                p()),
            y &&
            "function" == typeof importScripts &&
            (S.instantiate = function (t) {
                var e = this;
                return Promise.resolve().then(function () {
                    return importScripts(t), e.getRegister();
                });
            }),
            (function (t) {
                function e(e) {
                    return !t.hasOwnProperty(e) || (!isNaN(e) && t.length > e) || (a && t[e] && "undefined" != typeof window && t[e].parent === window);
                }
                var n,
                    r,
                    i,
                    o = System.constructor.prototype,
                    s = o.import;
                o.import = function (o, u) {
                    return (
                        (function () {
                            for (var o in ((n = r = void 0), t)) e(o) || (n ? r || (r = o) : (n = o), (i = o));
                        })(),
                        s.call(this, o, u)
                    );
                };
                var u = [
                    [],
                    function () {
                        return {};
                    },
                ],
                    c = o.getRegister;
                o.getRegister = function () {
                    var o = c.call(this);
                    if (o) return o;
                    var s,
                        a = (function () {
                            var o,
                                s = 0;
                            for (var u in t)
                                if (!e(u)) {
                                    if ((0 === s && u !== n) || (1 === s && u !== r)) return u;
                                    s++, (o = u);
                                }
                            if (o !== i) return o;
                        })();
                    if (!a) return u;
                    try {
                        s = t[a];
                    } catch (t) {
                        return u;
                    }
                    return [
                        [],
                        function (t) {
                            return {
                                execute: function () {
                                    t({ default: s, __useDefault: !0 });
                                },
                            };
                        },
                    ];
                };
                var a = "undefined" != typeof navigator && -1 !== navigator.userAgent.indexOf("Trident");
            })("undefined" != typeof self ? self : global),
            (function (e) {
                var n = ("undefined" != typeof self ? self : global).System.constructor.prototype,
                    r = n.instantiate;
                (n.shouldFetch = function (t) {
                    var e = t.split("?")[0].split("#")[0];
                    return e.slice(e.lastIndexOf(".")).match(/\.(css|html|json|wasm)$/);
                }),
                    (n.fetch = function (t) {
                        return fetch(t);
                    }),
                    (n.instantiate = function (e, n) {
                        var i = this;
                        return this.shouldFetch(e)
                            ? this.fetch(e).then(function (r) {
                                if (!r.ok) throw Error(t(7, r.status + " " + r.statusText + ", loading " + e + (n ? " from " + n : "")));
                                var o = r.headers.get("content-type");
                                if (o.match(/^(text|application)\/(x-)?javascript(;|$)/))
                                    return r.text().then(function (t) {
                                        return (0, eval)(t), i.getRegister();
                                    });
                                if (o.match(/^application\/json(;|$)/))
                                    return r.text().then(function (t) {
                                        return [
                                            [],
                                            function (e) {
                                                return {
                                                    execute: function () {
                                                        e("default", JSON.parse(t));
                                                    },
                                                };
                                            },
                                        ];
                                    });
                                if (o.match(/^text\/css(;|$)/))
                                    return r.text().then(function (t) {
                                        return [
                                            [],
                                            function (e) {
                                                return {
                                                    execute: function () {
                                                        var n = new CSSStyleSheet();
                                                        n.replaceSync(t), e("default", n);
                                                    },
                                                };
                                            },
                                        ];
                                    });
                                if (o.match(/^application\/wasm(;|$)/))
                                    return (WebAssembly.compileStreaming ? WebAssembly.compileStreaming(r) : r.arrayBuffer().then(WebAssembly.compile)).then(function (t) {
                                        var e = [],
                                            n = [],
                                            r = {};
                                        return (
                                            WebAssembly.Module.imports &&
                                            WebAssembly.Module.imports(t).forEach(function (t) {
                                                var i = t.module;
                                                -1 === e.indexOf(i) &&
                                                    (e.push(i),
                                                        n.push(function (t) {
                                                            r[i] = t;
                                                        }));
                                            }),
                                            [
                                                e,
                                                function (e) {
                                                    return {
                                                        setters: n,
                                                        execute: function () {
                                                            return WebAssembly.instantiate(t, r).then(function (t) {
                                                                e(t.exports);
                                                            });
                                                        },
                                                    };
                                                },
                                            ]
                                        );
                                    });
                                throw Error(t(4, 'Unknown module type "' + o + '"'));
                            })
                            : r.apply(this, arguments);
                    });
            })();
        var I = "undefined" != typeof Symbol && Symbol.toStringTag;
        (S.get = function (t) {
            var e = this[P][t];
            if (e && null === e.e && !e.E) return e.er ? null : e.n;
        }),
            (S.set = function (e, n) {
                try {
                    new URL(e);
                } catch (n) {
                    console.warn(Error(t("W3", '"' + e + '" is not a valid URL to set in the module registry')));
                }
                var r;
                I && "Module" === n[I] ? (r = n) : ((r = Object.assign(Object.create(null), n)), I && Object.defineProperty(r, I, { value: "Module" }));
                var i = Promise.resolve(r),
                    o = this[P][e] || (this[P][e] = { id: e, i: [], h: !1, d: [], e: null, er: void 0, E: void 0 });
                return !o.e && !o.E && (Object.assign(o, { n: r, I: void 0, L: void 0, C: i }), r);
            }),
            (S.has = function (t) {
                return !!this[P][t];
            }),
            (S.delete = function (t) {
                var e = this[P],
                    n = e[t];
                if (!n || null !== n.e || n.E) return !1;
                var r = n.i;
                return (
                    n.d &&
                    n.d.forEach(function (t) {
                        var e = t.i.indexOf(n);
                        -1 !== e && t.i.splice(e, 1);
                    }),
                    delete e[t],
                    function () {
                        var n = e[t];
                        if (!n || !r || null !== n.e || n.E) return !1;
                        r.forEach(function (t) {
                            n.i.push(t), t(n.n);
                        }),
                            (r = null);
                    }
                );
            });
        var R = "undefined" != typeof Symbol && Symbol.iterator;
        S.entries = function () {
            var t,
                e,
                n = this,
                r = Object.keys(n[P]),
                i = 0,
                o = {
                    next: function () {
                        for (; void 0 !== (e = r[i++]) && void 0 === (t = n.get(e)););
                        return { done: void 0 === e, value: void 0 !== e && [e, t] };
                    },
                };
            return (
                (o[R] = function () {
                    return this;
                }),
                o
            );
        };
    })(),
    (function (t) {
        function e(t) {
            t.registerRegistry = Object.create(null);
        }
        var n = ("undefined" != typeof self ? self : global).System;
        e(n);
        var r,
            i = n.constructor.prototype,
            o = n.constructor,
            s = function () {
                o.call(this), e(this);
            };
        (s.prototype = i), (n.constructor = s);
        var u = i.register;
        i.register = function (t, e, n) {
            if ("string" != typeof t) return u.apply(this, arguments);
            var i = [e, n];
            return (
                (this.registerRegistry[t] = i),
                r ||
                ((r = i),
                    Promise.resolve().then(function () {
                        r = null;
                    })),
                u.apply(this, arguments)
            );
        };
        var c = i.resolve;
        i.resolve = function (t, e) {
            try {
                return c.call(this, t, e);
            } catch (e) {
                if (t in this.registerRegistry) return t;
                throw e;
            }
        };
        var a = i.instantiate;
        i.instantiate = function (t, e) {
            var n = this.registerRegistry[t];
            return n ? ((this.registerRegistry[t] = null), n) : a.call(this, t, e);
        };
        var f = i.getRegister;
        i.getRegister = function () {
            var t = f.call(this),
                e = r || t;
            return (r = null), e;
        };
    })(),
    (function (t) {
        const { System: e } = t,
            n = e.constructor.prototype,
            { resolve: r } = n;
        n.resolve = function (t, n) {
            return void 0 === n && (n = P5._site_js_cdn), r.bind(e)(t, n);
        };
    })("undefined" != typeof self ? self : global),
    (function (t, e) {
        "use strict";
        "function" == typeof define && define.amd ? define(["exports"], e) : "object" == typeof exports && e(exports);
        var n = {};
        (t.PubSub = n), e(n);
    })(("object" == typeof window && window) || this, function (t) {
        "use strict";
        var e = {},
            n = -1;
        function r(t) {
            var e;
            for (e in t) if (t.hasOwnProperty(e)) return !0;
            return !1;
        }
        function i(t, e, n) {
            try {
                t(e, n);
            } catch (t) {
                setTimeout(
                    (function (t) {
                        return function () {
                            throw t;
                        };
                    })(t),
                    0
                );
            }
        }
        function o(t, e, n) {
            t(e, n);
        }
        function s(t, n, r, s) {
            var u,
                c = e[n],
                a = s ? o : i;
            if (e.hasOwnProperty(n)) for (u in c) c.hasOwnProperty(u) && a(c[u], t, r);
        }
        function u(t, n, i, o) {
            var u = (function (t, e, n) {
                return function () {
                    var r = String(t),
                        i = r.lastIndexOf(".");
                    for (s(t, t, e, n); -1 !== i;) (i = (r = r.substr(0, i)).lastIndexOf(".")), s(t, r, e, n);
                };
            })(t, n, o),
                c = (function (t) {
                    for (var n = String(t), i = Boolean(e.hasOwnProperty(n) && r(e[n])), o = n.lastIndexOf("."); !i && -1 !== o;) (o = (n = n.substr(0, o)).lastIndexOf(".")), (i = Boolean(e.hasOwnProperty(n) && r(e[n])));
                    return i;
                })(t);
            return !!c && (!0 === i ? u() : setTimeout(u, 0), !0);
        }
        (t.publish = function (e, n) {
            return u(e, n, !1, t.immediateExceptions);
        }),
            (t.publishSync = function (e, n) {
                return u(e, n, !0, t.immediateExceptions);
            }),
            (t.subscribe = function (t, r) {
                if ("function" != typeof r) return !1;
                e.hasOwnProperty(t) || (e[t] = {});
                var i = "uid_" + String(++n);
                return (e[t][i] = r), i;
            }),
            (t.clearAllSubscriptions = function () {
                e = {};
            }),
            (t.clearSubscriptions = function (t) {
                var n;
                for (n in e) e.hasOwnProperty(n) && 0 === n.indexOf(t) && delete e[n];
            }),
            (t.unsubscribe = function (t) {
                var n,
                    r,
                    i,
                    o = "string" == typeof t && e.hasOwnProperty(t),
                    s = !o && "string" == typeof t,
                    u = "function" == typeof t,
                    c = !1;
                if (!o) {
                    for (n in e)
                        if (e.hasOwnProperty(n)) {
                            if (((r = e[n]), s && r[t])) {
                                delete r[t], (c = t);
                                break;
                            }
                            if (u) for (i in r) r.hasOwnProperty(i) && r[i] === t && (delete r[i], (c = !0));
                        }
                    return c;
                }
                delete e[t];
            });
    }),
    System.register("libs/pubsub.js", [], function (t) {
        return {
            setters: [],
            execute: function () {
                t("default", window.PubSub);
            },
        };
    }),
    (function (t, e, n) {
        var r = window.matchMedia;
        "undefined" != typeof module && module.exports
            ? (module.exports = n(r))
            : "function" == typeof define && define.amd
                ? define(function () {
                    return (e[t] = n(r));
                })
                : (e[t] = n(r));
    })("enquire", this, function (t) {
        "use strict";
        function e(t, e) {
            for (var n = 0, r = t.length; n < r && !1 !== e(t[n], n); n++);
        }
        function n(t) {
            return "function" == typeof t;
        }
        function r(t) {
            (this.options = t), !t.deferSetup && this.setup();
        }
        function i(e, n) {
            (this.query = e), (this.isUnconditional = n), (this.handlers = []), (this.mql = t(e));
            var r = this;
            (this.listener = function (t) {
                (r.mql = t), r.assess();
            }),
                this.mql.addListener(this.listener);
        }
        function o() {
            if (!t) throw new Error("matchMedia not present, legacy browsers require a polyfill");
            (this.queries = {}), (this.browserIsIncapable = !t("only all").matches);
        }
        return (
            (r.prototype = {
                setup: function () {
                    this.options.setup && this.options.setup(), (this.initialised = !0);
                },
                on: function () {
                    !this.initialised && this.setup(), this.options.match && this.options.match();
                },
                off: function () {
                    this.options.unmatch && this.options.unmatch();
                },
                destroy: function () {
                    this.options.destroy ? this.options.destroy() : this.off();
                },
                equals: function (t) {
                    return this.options === t || this.options.match === t;
                },
            }),
            (i.prototype = {
                addHandler: function (t) {
                    var e = new r(t);
                    this.handlers.push(e), this.matches() && e.on();
                },
                removeHandler: function (t) {
                    var n = this.handlers;
                    e(n, function (e, r) {
                        if (e.equals(t)) return e.destroy(), !n.splice(r, 1);
                    });
                },
                matches: function () {
                    return this.mql.matches || this.isUnconditional;
                },
                clear: function () {
                    e(this.handlers, function (t) {
                        t.destroy();
                    }),
                        this.mql.removeListener(this.listener),
                        (this.handlers.length = 0);
                },
                assess: function () {
                    var t = this.matches() ? "on" : "off";
                    e(this.handlers, function (e) {
                        e[t]();
                    });
                },
            }),
            (o.prototype = {
                register: function (t, r, o) {
                    var s,
                        u = this.queries,
                        c = o && this.browserIsIncapable;
                    return (
                        u[t] || (u[t] = new i(t, c)),
                        n(r) && (r = { match: r }),
                        (s = r),
                        "[object Array]" !== Object.prototype.toString.apply(s) && (r = [r]),
                        e(r, function (e) {
                            n(e) && (e = { match: e }), u[t].addHandler(e);
                        }),
                        this
                    );
                },
                unregister: function (t, e) {
                    var n = this.queries[t];
                    return n && (e ? n.removeHandler(e) : (n.clear(), delete this.queries[t])), this;
                },
            }),
            new o()
        );
    }),
    System.register("libs/enquire.js", [], function (t) {
        return {
            setters: [],
            execute: function () {
                t("default", window.enquire);
            },
        };
    }),
    System.register(P5._site_js_cdn + "js/decorators/enquire-decorator.js", ["libs/enquire.js", "../utils/type.js"], function (t, e) {
        "use strict";
        var n, r, i, o, s;
        return {
            setters: [
                function (t) {
                    n = t.default;
                },
                function (t) {
                    r = t.isArray;
                },
            ],
            execute: function () {
                (i = []),
                    (o = []),
                    (s = {
                        register(t, e, s) {
                            return (
                                (t = (function (t) {
                                    return t.replace(/(max\-width:\s*?)(\d+\.?\d+)(em)/i, (t, e, n, r) => `${e}${parseFloat(n) - 0.125}${r}`);
                                })(t)),
                                (r(e) ? e : [e]).forEach((e) => {
                                    e.namespace && (-1 === i.indexOf(t) && i.push(t), o.push(e));
                                }),
                                n.register(t, e, s),
                                this
                            );
                        },
                        unregister() {
                            return n.unregister(...arguments), this;
                        },
                        unregisterNamespace(t) {
                            return (
                                o
                                    .filter((e) => e.namespace === t)
                                    .forEach((t) => {
                                        i.forEach((e) => {
                                            n.unregister(e, t);
                                        });
                                    }),
                                (o = o.filter((e) => e.namespace !== t)),
                                this
                            );
                        },
                    }),
                    t("default", s);
            },
        };
    }),
    (P5._ptd = []),
    (P5._ptdlang = "en_US"),
    (P5._ptdmodules = ""),
    (P5.T_modules = []),
    (P5.T_in_progress = !1),
    (P5.T_init = function (t) {
        t.split(",").forEach((t) => {
            const e = t.trim();
            -1 == P5.T_modules.indexOf(e) && P5.T_modules.push(e);
        });
    });
const fetchTranslations = async ({ modules: t }) => {
    try {
        P5.T_in_progress = !0;
        const e = await fetch(`${P5._lpp}/ajax/translation/legacy?modules=${t}&jsseq=${P5._jsseq}.js`);
        if (!e.ok) throw new Error(`HTTP error! status: ${e.status}`);
        const { lang: n, translations: r } = await e.json();
        (P5._ptdlang = n),
            Object.entries(r).forEach((t) => {
                const [e, n] = t;
                P5._ptd[e] = n;
            });
    } catch (t) {
        console.error("Failed to load translations:", t);
    }
};
(P5.T = function (t) {
    if (!P5.T_in_progress) {
        let t = "",
            e = "";
        P5.T_modules.sort().forEach((n) => {
            (t = t + e + n), (e = ",");
        }),
            fetchTranslations({ modules: t });
    }
    t = P5.T_translate(t);
    for (let e = 1; e < arguments.length; e++) t = t.split(`{${e - 1}}`).join(arguments[e]);
    return t;
}),
    (P5.T_translate = function (t) {
        return void 0 !== P5._ptd[t] && (t = P5._ptd[t]), t;
    }),
    P5.T_init("header"),
    P5.T_init("jscommon");
