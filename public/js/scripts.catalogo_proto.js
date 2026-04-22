/*! ScrollMagic v2.0.7 | (c) 2019 Jan Paepke (@janpaepke) | license & info: http://scrollmagic.io */
!(function (e, t) {
    "function" == typeof define && define.amd
        ? define(t)
        : "object" == typeof exports
            ? (module.exports = t())
            : (e.ScrollMagic = t());
})(this, function () {
    "use strict";
    var _ = function () { };
    ((_.version = "2.0.7"),
        window.addEventListener("mousewheel", function () { }));
    var P = "data-scrollmagic-pin-spacer";
    _.Controller = function (e) {
        var n,
            r,
            i = "REVERSE",
            t = "PAUSED",
            o = z.defaults,
            s = this,
            a = R.extend({}, o, e),
            l = [],
            c = !1,
            f = 0,
            u = t,
            d = !0,
            h = 0,
            p = !0,
            g = function () {
                0 < a.refreshInterval &&
                    (r = window.setTimeout(E, a.refreshInterval));
            },
            v = function () {
                return a.vertical
                    ? R.get.scrollTop(a.container)
                    : R.get.scrollLeft(a.container);
            },
            m = function () {
                return a.vertical
                    ? R.get.height(a.container)
                    : R.get.width(a.container);
            },
            w = (this._setScrollPos = function (e) {
                a.vertical
                    ? d
                        ? window.scrollTo(R.get.scrollLeft(), e)
                        : (a.container.scrollTop = e)
                    : d
                        ? window.scrollTo(e, R.get.scrollTop())
                        : (a.container.scrollLeft = e);
            }),
            y = function () {
                if (p && c) {
                    var e = R.type.Array(c) ? c : l.slice(0);
                    c = !1;
                    var t = f,
                        n = (f = s.scrollPos()) - t;
                    (0 !== n && (u = 0 < n ? "FORWARD" : i),
                        u === i && e.reverse(),
                        e.forEach(function (e, t) {
                            e.update(!0);
                        }));
                }
            },
            S = function () {
                n = R.rAF(y);
            },
            b = function (e) {
                ("resize" == e.type && ((h = m()), (u = t)),
                    !0 !== c && ((c = !0), S()));
            },
            E = function () {
                if (!d && h != m()) {
                    var t;
                    try {
                        t = new Event("resize", {
                            bubbles: !1,
                            cancelable: !1,
                        });
                    } catch (e) {
                        (t = document.createEvent("Event")).initEvent(
                            "resize",
                            !1,
                            !1,
                        );
                    }
                    a.container.dispatchEvent(t);
                }
                (l.forEach(function (e, t) {
                    e.refresh();
                }),
                    g());
            };
        this._options = a;
        var x = function (e) {
            if (e.length <= 1) return e;
            var t = e.slice(0);
            return (
                t.sort(function (e, t) {
                    return e.scrollOffset() > t.scrollOffset() ? 1 : -1;
                }),
                t
            );
        };
        return (
            (this.addScene = function (e) {
                if (R.type.Array(e))
                    e.forEach(function (e, t) {
                        s.addScene(e);
                    });
                else if (e instanceof _.Scene)
                    if (e.controller() !== s) e.addTo(s);
                    else if (l.indexOf(e) < 0)
                        for (var t in (l.push(e),
                            (l = x(l)),
                            e.on("shift.controller_sort", function () {
                                l = x(l);
                            }),
                            a.globalSceneOptions))
                            e[t] && e[t].call(e, a.globalSceneOptions[t]);
                return s;
            }),
            (this.removeScene = function (e) {
                if (R.type.Array(e))
                    e.forEach(function (e, t) {
                        s.removeScene(e);
                    });
                else {
                    var t = l.indexOf(e);
                    -1 < t &&
                        (e.off("shift.controller_sort"),
                            l.splice(t, 1),
                            e.remove());
                }
                return s;
            }),
            (this.updateScene = function (e, n) {
                return (
                    R.type.Array(e)
                        ? e.forEach(function (e, t) {
                            s.updateScene(e, n);
                        })
                        : n
                            ? e.update(!0)
                            : !0 !== c &&
                            e instanceof _.Scene &&
                            (-1 == (c = c || []).indexOf(e) && c.push(e),
                                (c = x(c)),
                                S()),
                    s
                );
            }),
            (this.update = function (e) {
                return (b({ type: "resize" }), e && y(), s);
            }),
            (this.scrollTo = function (e, t) {
                if (R.type.Number(e)) w.call(a.container, e, t);
                else if (e instanceof _.Scene)
                    e.controller() === s && s.scrollTo(e.scrollOffset(), t);
                else if (R.type.Function(e)) w = e;
                else {
                    var n = R.get.elements(e)[0];
                    if (n) {
                        for (; n.parentNode.hasAttribute(P);) n = n.parentNode;
                        var r = a.vertical ? "top" : "left",
                            i = R.get.offset(a.container),
                            o = R.get.offset(n);
                        (d || (i[r] -= s.scrollPos()),
                            s.scrollTo(o[r] - i[r], t));
                    }
                }
                return s;
            }),
            (this.scrollPos = function (e) {
                return arguments.length
                    ? (R.type.Function(e) && (v = e), s)
                    : v.call(s);
            }),
            (this.info = function (e) {
                var t = {
                    size: h,
                    vertical: a.vertical,
                    scrollPos: f,
                    scrollDirection: u,
                    container: a.container,
                    isDocument: d,
                };
                return arguments.length ? (void 0 !== t[e] ? t[e] : void 0) : t;
            }),
            (this.loglevel = function (e) {
                return s;
            }),
            (this.enabled = function (e) {
                return arguments.length
                    ? (p != e && ((p = !!e), s.updateScene(l, !0)), s)
                    : p;
            }),
            (this.destroy = function (e) {
                window.clearTimeout(r);
                for (var t = l.length; t--;) l[t].destroy(e);
                return (
                    a.container.removeEventListener("resize", b),
                    a.container.removeEventListener("scroll", b),
                    R.cAF(n),
                    null
                );
            }),
            (function () {
                for (var e in a) o.hasOwnProperty(e) || delete a[e];
                if (
                    ((a.container = R.get.elements(a.container)[0]),
                        !a.container)
                )
                    throw "ScrollMagic.Controller init failed.";
                ((d =
                    a.container === window ||
                    a.container === document.body ||
                    !document.body.contains(a.container)) &&
                    (a.container = window),
                    (h = m()),
                    a.container.addEventListener("resize", b),
                    a.container.addEventListener("scroll", b));
                var t = parseInt(a.refreshInterval, 10);
                ((a.refreshInterval = R.type.Number(t) ? t : o.refreshInterval),
                    g());
            })(),
            s
        );
    };
    var z = {
        defaults: {
            container: window,
            vertical: !0,
            globalSceneOptions: {},
            loglevel: 2,
            refreshInterval: 100,
        },
    };
    ((_.Controller.addOption = function (e, t) {
        z.defaults[e] = t;
    }),
        (_.Controller.extend = function (e) {
            var t = this;
            ((_.Controller = function () {
                return (
                    t.apply(this, arguments),
                    (this.$super = R.extend({}, this)),
                    e.apply(this, arguments) || this
                );
            }),
                R.extend(_.Controller, t),
                (_.Controller.prototype = t.prototype),
                (_.Controller.prototype.constructor = _.Controller));
        }),
        (_.Scene = function (e) {
            var n,
                l,
                c = "BEFORE",
                f = "DURING",
                u = "AFTER",
                r = D.defaults,
                d = this,
                h = R.extend({}, r, e),
                p = c,
                g = 0,
                a = { start: 0, end: 0 },
                v = 0,
                i = !0,
                s = {};
            ((this.on = function (e, i) {
                return (
                    R.type.Function(i) &&
                    (e = e.trim().split(" ")).forEach(function (e) {
                        var t = e.split("."),
                            n = t[0],
                            r = t[1];
                        "*" != n &&
                            (s[n] || (s[n] = []),
                                s[n].push({ namespace: r || "", callback: i }));
                    }),
                    d
                );
            }),
                (this.off = function (e, o) {
                    return (
                        e &&
                        (e = e.trim().split(" ")).forEach(function (e, t) {
                            var n = e.split("."),
                                r = n[0],
                                i = n[1] || "";
                            ("*" === r ? Object.keys(s) : [r]).forEach(
                                function (e) {
                                    for (
                                        var t = s[e] || [], n = t.length;
                                        n--;
                                    ) {
                                        var r = t[n];
                                        !r ||
                                            (i !== r.namespace &&
                                                "*" !== i) ||
                                            (o && o != r.callback) ||
                                            t.splice(n, 1);
                                    }
                                    t.length || delete s[e];
                                },
                            );
                        }),
                        d
                    );
                }),
                (this.trigger = function (e, n) {
                    if (e) {
                        var t = e.trim().split("."),
                            r = t[0],
                            i = t[1],
                            o = s[r];
                        o &&
                            o.forEach(function (e, t) {
                                (i && i !== e.namespace) ||
                                    e.callback.call(
                                        d,
                                        new _.Event(r, e.namespace, d, n),
                                    );
                            });
                    }
                    return d;
                }),
                d
                    .on("change.internal", function (e) {
                        "loglevel" !== e.what &&
                            "tweenChanges" !== e.what &&
                            ("triggerElement" === e.what
                                ? y()
                                : "reverse" === e.what && d.update());
                    })
                    .on("shift.internal", function (e) {
                        (t(), d.update());
                    }),
                (this.addTo = function (e) {
                    return (
                        e instanceof _.Controller &&
                        l != e &&
                        (l && l.removeScene(d),
                            (l = e),
                            E(),
                            o(!0),
                            y(!0),
                            t(),
                            l.info("container").addEventListener("resize", S),
                            e.addScene(d),
                            d.trigger("add", { controller: l }),
                            d.update()),
                        d
                    );
                }),
                (this.enabled = function (e) {
                    return arguments.length
                        ? (i != e && ((i = !!e), d.update(!0)), d)
                        : i;
                }),
                (this.remove = function () {
                    if (l) {
                        l.info("container").removeEventListener("resize", S);
                        var e = l;
                        ((l = void 0), e.removeScene(d), d.trigger("remove"));
                    }
                    return d;
                }),
                (this.destroy = function (e) {
                    return (
                        d.trigger("destroy", { reset: e }),
                        d.remove(),
                        d.off("*.*"),
                        null
                    );
                }),
                (this.update = function (e) {
                    if (l)
                        if (e)
                            if (l.enabled() && i) {
                                var t,
                                    n = l.info("scrollPos");
                                ((t =
                                    0 < h.duration
                                        ? (n - a.start) / (a.end - a.start)
                                        : n >= a.start
                                            ? 1
                                            : 0),
                                    d.trigger("update", {
                                        startPos: a.start,
                                        endPos: a.end,
                                        scrollPos: n,
                                    }),
                                    d.progress(t));
                            } else m && p === f && C(!0);
                        else l.updateScene(d, !1);
                    return d;
                }),
                (this.refresh = function () {
                    return (o(), y(), d);
                }),
                (this.progress = function (e) {
                    if (arguments.length) {
                        var t = !1,
                            n = p,
                            r = l ? l.info("scrollDirection") : "PAUSED",
                            i = h.reverse || g <= e;
                        if (
                            (0 === h.duration
                                ? ((t = g != e),
                                    (p = 0 === (g = e < 1 && i ? 0 : 1) ? c : f))
                                : e < 0 && p !== c && i
                                    ? ((p = c), (t = !(g = 0)))
                                    : 0 <= e && e < 1 && i
                                        ? ((g = e), (p = f), (t = !0))
                                        : 1 <= e && p !== u
                                            ? ((g = 1), (p = u), (t = !0))
                                            : p !== f || i || C(),
                                t)
                        ) {
                            var o = {
                                progress: g,
                                state: p,
                                scrollDirection: r,
                            },
                                s = p != n,
                                a = function (e) {
                                    d.trigger(e, o);
                                };
                            (s &&
                                n !== f &&
                                (a("enter"), a(n === c ? "start" : "end")),
                                a("progress"),
                                s &&
                                p !== f &&
                                (a(p === c ? "start" : "end"), a("leave")));
                        }
                        return d;
                    }
                    return g;
                }));
            var m,
                w,
                t = function () {
                    ((a = { start: v + h.offset }),
                        l &&
                        h.triggerElement &&
                        (a.start -= l.info("size") * h.triggerHook),
                        (a.end = a.start + h.duration));
                },
                o = function (e) {
                    if (n) {
                        var t = "duration";
                        x(t, n.call(d)) &&
                            !e &&
                            (d.trigger("change", { what: t, newval: h[t] }),
                                d.trigger("shift", { reason: t }));
                    }
                },
                y = function (e) {
                    var t = 0,
                        n = h.triggerElement;
                    if (l && (n || 0 < v)) {
                        if (n)
                            if (n.parentNode) {
                                for (
                                    var r = l.info(),
                                    i = R.get.offset(r.container),
                                    o = r.vertical ? "top" : "left";
                                    n.parentNode.hasAttribute(P);
                                )
                                    n = n.parentNode;
                                var s = R.get.offset(n);
                                (r.isDocument || (i[o] -= l.scrollPos()),
                                    (t = s[o] - i[o]));
                            } else d.triggerElement(void 0);
                        var a = t != v;
                        ((v = t),
                            a &&
                            !e &&
                            d.trigger("shift", {
                                reason: "triggerElementPosition",
                            }));
                    }
                },
                S = function (e) {
                    0 < h.triggerHook &&
                        d.trigger("shift", { reason: "containerResize" });
                },
                b = R.extend(D.validate, {
                    duration: function (t) {
                        if (R.type.String(t) && t.match(/^(\.|\d)*\d+%$/)) {
                            var e = parseFloat(t) / 100;
                            t = function () {
                                return l ? l.info("size") * e : 0;
                            };
                        }
                        if (R.type.Function(t)) {
                            n = t;
                            try {
                                t = parseFloat(n.call(d));
                            } catch (e) {
                                t = -1;
                            }
                        }
                        if (((t = parseFloat(t)), !R.type.Number(t) || t < 0))
                            throw (n && (n = void 0), 0);
                        return t;
                    },
                }),
                E = function (e) {
                    (e = arguments.length ? [e] : Object.keys(b)).forEach(
                        function (t, e) {
                            var n;
                            if (b[t])
                                try {
                                    n = b[t](h[t]);
                                } catch (e) {
                                    n = r[t];
                                } finally {
                                    h[t] = n;
                                }
                        },
                    );
                },
                x = function (e, t) {
                    var n = !1,
                        r = h[e];
                    return (
                        h[e] != t && ((h[e] = t), E(e), (n = r != h[e])),
                        n
                    );
                },
                z = function (t) {
                    d[t] ||
                        (d[t] = function (e) {
                            return arguments.length
                                ? ("duration" === t && (n = void 0),
                                    x(t, e) &&
                                    (d.trigger("change", {
                                        what: t,
                                        newval: h[t],
                                    }),
                                        -1 < D.shifts.indexOf(t) &&
                                        d.trigger("shift", { reason: t })),
                                    d)
                                : h[t];
                        });
                };
            ((this.controller = function () {
                return l;
            }),
                (this.state = function () {
                    return p;
                }),
                (this.scrollOffset = function () {
                    return a.start;
                }),
                (this.triggerPosition = function () {
                    var e = h.offset;
                    return (
                        l &&
                        (h.triggerElement
                            ? (e += v)
                            : (e += l.info("size") * d.triggerHook())),
                        e
                    );
                }),
                d
                    .on("shift.internal", function (e) {
                        var t = "duration" === e.reason;
                        (((p === u && t) || (p === f && 0 === h.duration)) &&
                            C(),
                            t && F());
                    })
                    .on("progress.internal", function (e) {
                        C();
                    })
                    .on("add.internal", function (e) {
                        F();
                    })
                    .on("destroy.internal", function (e) {
                        d.removePin(e.reset);
                    }));
            var C = function (e) {
                if (m && l) {
                    var t = l.info(),
                        n = w.spacer.firstChild;
                    if (e || p !== f) {
                        var r = {
                            position: w.inFlow
                                ? "relative"
                                : "absolute",
                            top: 0,
                            left: 0,
                        },
                            i = R.css(n, "position") != r.position;
                        (w.pushFollowers
                            ? 0 < h.duration &&
                            (p === u &&
                                0 ===
                                parseFloat(R.css(w.spacer, "padding-top"))
                                ? (i = !0)
                                : p === c &&
                                0 ===
                                parseFloat(
                                    R.css(
                                        w.spacer,
                                        "padding-bottom",
                                    ),
                                ) &&
                                (i = !0))
                            : (r[t.vertical ? "top" : "left"] =
                                h.duration * g),
                            R.css(n, r),
                            i && F());
                    } else {
                        "fixed" != R.css(n, "position") &&
                            (R.css(n, { position: "fixed" }), F());
                        var o = R.get.offset(w.spacer, !0),
                            s =
                                h.reverse || 0 === h.duration
                                    ? t.scrollPos - a.start
                                    : Math.round(g * h.duration * 10) / 10;
                        ((o[t.vertical ? "top" : "left"] += s),
                            R.css(w.spacer.firstChild, {
                                top: o.top,
                                left: o.left,
                            }));
                    }
                }
            },
                F = function () {
                    if (m && l && w.inFlow) {
                        var e = p === f,
                            t = l.info("vertical"),
                            n = w.spacer.firstChild,
                            r = R.isMarginCollapseType(
                                R.css(w.spacer, "display"),
                            ),
                            i = {};
                        (w.relSize.width || w.relSize.autoFullWidth
                            ? e
                                ? R.css(m, { width: R.get.width(w.spacer) })
                                : R.css(m, { width: "100%" })
                            : ((i["min-width"] = R.get.width(
                                t ? m : n,
                                !0,
                                !0,
                            )),
                                (i.width = e ? i["min-width"] : "auto")),
                            w.relSize.height
                                ? e
                                    ? R.css(m, {
                                        height:
                                            R.get.height(w.spacer) -
                                            (w.pushFollowers
                                                ? h.duration
                                                : 0),
                                    })
                                    : R.css(m, { height: "100%" })
                                : ((i["min-height"] = R.get.height(
                                    t ? n : m,
                                    !0,
                                    !r,
                                )),
                                    (i.height = e ? i["min-height"] : "auto")),
                            w.pushFollowers &&
                            ((i["padding" + (t ? "Top" : "Left")] =
                                h.duration * g),
                                (i["padding" + (t ? "Bottom" : "Right")] =
                                    h.duration * (1 - g))),
                            R.css(w.spacer, i));
                    }
                },
                L = function () {
                    l && m && p === f && !l.info("isDocument") && C();
                },
                T = function () {
                    l &&
                        m &&
                        p === f &&
                        (((w.relSize.width || w.relSize.autoFullWidth) &&
                            R.get.width(window) !=
                            R.get.width(w.spacer.parentNode)) ||
                            (w.relSize.height &&
                                R.get.height(window) !=
                                R.get.height(w.spacer.parentNode))) &&
                        F();
                },
                A = function (e) {
                    l &&
                        m &&
                        p === f &&
                        !l.info("isDocument") &&
                        (e.preventDefault(),
                            l._setScrollPos(
                                l.info("scrollPos") -
                                ((e.wheelDelta ||
                                    e[
                                    l.info("vertical")
                                        ? "wheelDeltaY"
                                        : "wheelDeltaX"
                                    ]) / 3 || 30 * -e.detail),
                            ));
                };
            ((this.setPin = function (e, t) {
                if (
                    ((t = R.extend(
                        {},
                        {
                            pushFollowers: !0,
                            spacerClass: "scrollmagic-pin-spacer",
                        },
                        t,
                    )),
                        !(e = R.get.elements(e)[0]))
                )
                    return d;
                if ("fixed" === R.css(e, "position")) return d;
                if (m) {
                    if (m === e) return d;
                    d.removePin();
                }
                var n = (m = e).parentNode.style.display,
                    r = [
                        "top",
                        "left",
                        "bottom",
                        "right",
                        "margin",
                        "marginLeft",
                        "marginRight",
                        "marginTop",
                        "marginBottom",
                    ];
                m.parentNode.style.display = "none";
                var i = "absolute" != R.css(m, "position"),
                    o = R.css(m, r.concat(["display"])),
                    s = R.css(m, ["width", "height"]);
                ((m.parentNode.style.display = n),
                    !i && t.pushFollowers && (t.pushFollowers = !1));
                var a = m.parentNode.insertBefore(
                    document.createElement("div"),
                    m,
                ),
                    l = R.extend(o, {
                        position: i ? "relative" : "absolute",
                        boxSizing: "content-box",
                        mozBoxSizing: "content-box",
                        webkitBoxSizing: "content-box",
                    });
                if (
                    (i || R.extend(l, R.css(m, ["width", "height"])),
                        R.css(a, l),
                        a.setAttribute(P, ""),
                        R.addClass(a, t.spacerClass),
                        (w = {
                            spacer: a,
                            relSize: {
                                width: "%" === s.width.slice(-1),
                                height: "%" === s.height.slice(-1),
                                autoFullWidth:
                                    "auto" === s.width &&
                                    i &&
                                    R.isMarginCollapseType(o.display),
                            },
                            pushFollowers: t.pushFollowers,
                            inFlow: i,
                        }),
                        !m.___origStyle)
                ) {
                    m.___origStyle = {};
                    var c = m.style;
                    r.concat([
                        "width",
                        "height",
                        "position",
                        "boxSizing",
                        "mozBoxSizing",
                        "webkitBoxSizing",
                    ]).forEach(function (e) {
                        m.___origStyle[e] = c[e] || "";
                    });
                }
                return (
                    w.relSize.width && R.css(a, { width: s.width }),
                    w.relSize.height && R.css(a, { height: s.height }),
                    a.appendChild(m),
                    R.css(m, {
                        position: i ? "relative" : "absolute",
                        margin: "auto",
                        top: "auto",
                        left: "auto",
                        bottom: "auto",
                        right: "auto",
                    }),
                    (w.relSize.width || w.relSize.autoFullWidth) &&
                    R.css(m, {
                        boxSizing: "border-box",
                        mozBoxSizing: "border-box",
                        webkitBoxSizing: "border-box",
                    }),
                    window.addEventListener("scroll", L),
                    window.addEventListener("resize", L),
                    window.addEventListener("resize", T),
                    m.addEventListener("mousewheel", A),
                    m.addEventListener("DOMMouseScroll", A),
                    C(),
                    d
                );
            }),
                (this.removePin = function (e) {
                    if (m) {
                        if ((p === f && C(!0), e || !l)) {
                            var t = w.spacer.firstChild;
                            if (t.hasAttribute(P)) {
                                var n = w.spacer.style,
                                    r = {};
                                ([
                                    "margin",
                                    "marginLeft",
                                    "marginRight",
                                    "marginTop",
                                    "marginBottom",
                                ].forEach(function (e) {
                                    r[e] = n[e] || "";
                                }),
                                    R.css(t, r));
                            }
                            (w.spacer.parentNode.insertBefore(t, w.spacer),
                                w.spacer.parentNode.removeChild(w.spacer),
                                m.parentNode.hasAttribute(P) ||
                                (R.css(m, m.___origStyle),
                                    delete m.___origStyle));
                        }
                        (window.removeEventListener("scroll", L),
                            window.removeEventListener("resize", L),
                            window.removeEventListener("resize", T),
                            m.removeEventListener("mousewheel", A),
                            m.removeEventListener("DOMMouseScroll", A),
                            (m = void 0));
                    }
                    return d;
                }));
            var N,
                O = [];
            return (
                d.on("destroy.internal", function (e) {
                    d.removeClassToggle(e.reset);
                }),
                (this.setClassToggle = function (e, t) {
                    var n = R.get.elements(e);
                    return (
                        0 !== n.length &&
                        R.type.String(t) &&
                        (0 < O.length && d.removeClassToggle(),
                            (N = t),
                            (O = n),
                            d.on(
                                "enter.internal_class leave.internal_class",
                                function (e) {
                                    var n =
                                        "enter" === e.type
                                            ? R.addClass
                                            : R.removeClass;
                                    O.forEach(function (e, t) {
                                        n(e, N);
                                    });
                                },
                            )),
                        d
                    );
                }),
                (this.removeClassToggle = function (e) {
                    return (
                        e &&
                        O.forEach(function (e, t) {
                            R.removeClass(e, N);
                        }),
                        d.off("start.internal_class end.internal_class"),
                        (N = void 0),
                        (O = []),
                        d
                    );
                }),
                (function () {
                    for (var e in h) r.hasOwnProperty(e) || delete h[e];
                    for (var t in r) z(t);
                    E();
                })(),
                d
            );
        }));
    var D = {
        defaults: {
            duration: 0,
            offset: 0,
            triggerElement: void 0,
            triggerHook: 0.5,
            reverse: !0,
            loglevel: 2,
        },
        validate: {
            offset: function (e) {
                if (((e = parseFloat(e)), !R.type.Number(e))) throw 0;
                return e;
            },
            triggerElement: function (e) {
                if ((e = e || void 0)) {
                    var t = R.get.elements(e)[0];
                    if (!t || !t.parentNode) throw 0;
                    e = t;
                }
                return e;
            },
            triggerHook: function (e) {
                var t = { onCenter: 0.5, onEnter: 1, onLeave: 0 };
                if (R.type.Number(e))
                    e = Math.max(0, Math.min(parseFloat(e), 1));
                else {
                    if (!(e in t)) throw 0;
                    e = t[e];
                }
                return e;
            },
            reverse: function (e) {
                return !!e;
            },
        },
        shifts: ["duration", "offset", "triggerHook"],
    };
    ((_.Scene.addOption = function (e, t, n, r) {
        e in D.defaults ||
            ((D.defaults[e] = t), (D.validate[e] = n), r && D.shifts.push(e));
    }),
        (_.Scene.extend = function (e) {
            var t = this;
            ((_.Scene = function () {
                return (
                    t.apply(this, arguments),
                    (this.$super = R.extend({}, this)),
                    e.apply(this, arguments) || this
                );
            }),
                R.extend(_.Scene, t),
                (_.Scene.prototype = t.prototype),
                (_.Scene.prototype.constructor = _.Scene));
        }),
        (_.Event = function (e, t, n, r) {
            for (var i in (r = r || {})) this[i] = r[i];
            return (
                (this.type = e),
                (this.target = this.currentTarget = n),
                (this.namespace = t || ""),
                (this.timeStamp = this.timestamp = Date.now()),
                this
            );
        }));
    var R = (_._util = (function (s) {
        var n,
            e = {},
            a = function (e) {
                return parseFloat(e) || 0;
            },
            l = function (e) {
                return e.currentStyle ? e.currentStyle : s.getComputedStyle(e);
            },
            r = function (e, t, n, r) {
                if ((t = t === document ? s : t) === s) r = !1;
                else if (!u.DomElement(t)) return 0;
                e = e.charAt(0).toUpperCase() + e.substr(1).toLowerCase();
                var i =
                    (n
                        ? t["offset" + e] || t["outer" + e]
                        : t["client" + e] || t["inner" + e]) || 0;
                if (n && r) {
                    var o = l(t);
                    i +=
                        "Height" === e
                            ? a(o.marginTop) + a(o.marginBottom)
                            : a(o.marginLeft) + a(o.marginRight);
                }
                return i;
            },
            c = function (e) {
                return e
                    .replace(/^[^a-z]+([a-z])/g, "$1")
                    .replace(/-([a-z])/g, function (e) {
                        return e[1].toUpperCase();
                    });
            };
        ((e.extend = function (e) {
            for (e = e || {}, n = 1; n < arguments.length; n++)
                if (arguments[n])
                    for (var t in arguments[n])
                        arguments[n].hasOwnProperty(t) &&
                            (e[t] = arguments[n][t]);
            return e;
        }),
            (e.isMarginCollapseType = function (e) {
                return (
                    -1 <
                    [
                        "block",
                        "flex",
                        "list-item",
                        "table",
                        "-webkit-box",
                    ].indexOf(e)
                );
            }));
        var i = 0,
            t = ["ms", "moz", "webkit", "o"],
            o = s.requestAnimationFrame,
            f = s.cancelAnimationFrame;
        for (n = 0; !o && n < 4; ++n)
            ((o = s[t[n] + "RequestAnimationFrame"]),
                (f =
                    s[t[n] + "CancelAnimationFrame"] ||
                    s[t[n] + "CancelRequestAnimationFrame"]));
        (o ||
            (o = function (e) {
                var t = new Date().getTime(),
                    n = Math.max(0, 16 - (t - i)),
                    r = s.setTimeout(function () {
                        e(t + n);
                    }, n);
                return ((i = t + n), r);
            }),
            f ||
            (f = function (e) {
                s.clearTimeout(e);
            }),
            (e.rAF = o.bind(s)),
            (e.cAF = f.bind(s)));
        var u = (e.type = function (e) {
            return Object.prototype.toString
                .call(e)
                .replace(/^\[object (.+)\]$/, "$1")
                .toLowerCase();
        });
        ((u.String = function (e) {
            return "string" === u(e);
        }),
            (u.Function = function (e) {
                return "function" === u(e);
            }),
            (u.Array = function (e) {
                return Array.isArray(e);
            }),
            (u.Number = function (e) {
                return !u.Array(e) && 0 <= e - parseFloat(e) + 1;
            }),
            (u.DomElement = function (e) {
                return "object" == typeof HTMLElement ||
                    "function" == typeof HTMLElement
                    ? e instanceof HTMLElement || e instanceof SVGElement
                    : e &&
                    "object" == typeof e &&
                    null !== e &&
                    1 === e.nodeType &&
                    "string" == typeof e.nodeName;
            }));
        var d = (e.get = {});
        return (
            (d.elements = function (e) {
                var t = [];
                if (u.String(e))
                    try {
                        e = document.querySelectorAll(e);
                    } catch (e) {
                        return t;
                    }
                if ("nodelist" === u(e) || u.Array(e) || e instanceof NodeList)
                    for (var n = 0, r = (t.length = e.length); n < r; n++) {
                        var i = e[n];
                        t[n] = u.DomElement(i) ? i : d.elements(i);
                    }
                else
                    (u.DomElement(e) || e === document || e === s) && (t = [e]);
                return t;
            }),
            (d.scrollTop = function (e) {
                return e && "number" == typeof e.scrollTop
                    ? e.scrollTop
                    : s.pageYOffset || 0;
            }),
            (d.scrollLeft = function (e) {
                return e && "number" == typeof e.scrollLeft
                    ? e.scrollLeft
                    : s.pageXOffset || 0;
            }),
            (d.width = function (e, t, n) {
                return r("width", e, t, n);
            }),
            (d.height = function (e, t, n) {
                return r("height", e, t, n);
            }),
            (d.offset = function (e, t) {
                var n = { top: 0, left: 0 };
                if (e && e.getBoundingClientRect) {
                    var r = e.getBoundingClientRect();
                    ((n.top = r.top),
                        (n.left = r.left),
                        t ||
                        ((n.top += d.scrollTop()),
                            (n.left += d.scrollLeft())));
                }
                return n;
            }),
            (e.addClass = function (e, t) {
                t &&
                    (e.classList
                        ? e.classList.add(t)
                        : (e.className += " " + t));
            }),
            (e.removeClass = function (e, t) {
                t &&
                    (e.classList
                        ? e.classList.remove(t)
                        : (e.className = e.className.replace(
                            RegExp(
                                "(^|\\b)" +
                                t.split(" ").join("|") +
                                "(\\b|$)",
                                "gi",
                            ),
                            " ",
                        )));
            }),
            (e.css = function (e, t) {
                if (u.String(t)) return l(e)[c(t)];
                if (u.Array(t)) {
                    var n = {},
                        r = l(e);
                    return (
                        t.forEach(function (e, t) {
                            n[e] = r[c(e)];
                        }),
                        n
                    );
                }
                for (var i in t) {
                    var o = t[i];
                    (o == parseFloat(o) && (o += "px"), (e.style[c(i)] = o));
                }
            }),
            e
        );
    })(window || {}));
    return _;
});
/*! Hammer.JS - v2.0.8 - 2016-04-23
 * http://hammerjs.github.io/
 *
 * Copyright (c) 2016 Jorik Tangelder;
 * Licensed under the MIT license */
!(function (a, b, c, d) {
    "use strict";
    function e(a, b, c) {
        return setTimeout(j(a, c), b);
    }
    function f(a, b, c) {
        return Array.isArray(a) ? (g(a, c[b], c), !0) : !1;
    }
    function g(a, b, c) {
        var e;
        if (a)
            if (a.forEach) a.forEach(b, c);
            else if (a.length !== d)
                for (e = 0; e < a.length;) (b.call(c, a[e], e, a), e++);
            else for (e in a) a.hasOwnProperty(e) && b.call(c, a[e], e, a);
    }
    function h(b, c, d) {
        var e = "DEPRECATED METHOD: " + c + "\n" + d + " AT \n";
        return function () {
            var c = new Error("get-stack-trace"),
                d =
                    c && c.stack
                        ? c.stack
                            .replace(/^[^\(]+?[\n$]/gm, "")
                            .replace(/^\s+at\s+/gm, "")
                            .replace(
                                /^Object.<anonymous>\s*\(/gm,
                                "{anonymous}()@",
                            )
                        : "Unknown Stack Trace",
                f = a.console && (a.console.warn || a.console.log);
            return (f && f.call(a.console, e, d), b.apply(this, arguments));
        };
    }
    function i(a, b, c) {
        var d,
            e = b.prototype;
        ((d = a.prototype = Object.create(e)),
            (d.constructor = a),
            (d._super = e),
            c && la(d, c));
    }
    function j(a, b) {
        return function () {
            return a.apply(b, arguments);
        };
    }
    function k(a, b) {
        return typeof a == oa ? a.apply(b ? b[0] || d : d, b) : a;
    }
    function l(a, b) {
        return a === d ? b : a;
    }
    function m(a, b, c) {
        g(q(b), function (b) {
            a.addEventListener(b, c, !1);
        });
    }
    function n(a, b, c) {
        g(q(b), function (b) {
            a.removeEventListener(b, c, !1);
        });
    }
    function o(a, b) {
        for (; a;) {
            if (a == b) return !0;
            a = a.parentNode;
        }
        return !1;
    }
    function p(a, b) {
        return a.indexOf(b) > -1;
    }
    function q(a) {
        return a.trim().split(/\s+/g);
    }
    function r(a, b, c) {
        if (a.indexOf && !c) return a.indexOf(b);
        for (var d = 0; d < a.length;) {
            if ((c && a[d][c] == b) || (!c && a[d] === b)) return d;
            d++;
        }
        return -1;
    }
    function s(a) {
        return Array.prototype.slice.call(a, 0);
    }
    function t(a, b, c) {
        for (var d = [], e = [], f = 0; f < a.length;) {
            var g = b ? a[f][b] : a[f];
            (r(e, g) < 0 && d.push(a[f]), (e[f] = g), f++);
        }
        return (
            c &&
            (d = b
                ? d.sort(function (a, c) {
                    return a[b] > c[b];
                })
                : d.sort()),
            d
        );
    }
    function u(a, b) {
        for (
            var c, e, f = b[0].toUpperCase() + b.slice(1), g = 0;
            g < ma.length;
        ) {
            if (((c = ma[g]), (e = c ? c + f : b), e in a)) return e;
            g++;
        }
        return d;
    }
    function v() {
        return ua++;
    }
    function w(b) {
        var c = b.ownerDocument || b;
        return c.defaultView || c.parentWindow || a;
    }
    function x(a, b) {
        var c = this;
        ((this.manager = a),
            (this.callback = b),
            (this.element = a.element),
            (this.target = a.options.inputTarget),
            (this.domHandler = function (b) {
                k(a.options.enable, [a]) && c.handler(b);
            }),
            this.init());
    }
    function y(a) {
        var b,
            c = a.options.inputClass;
        return new (b = c ? c : xa ? M : ya ? P : wa ? R : L)(a, z);
    }
    function z(a, b, c) {
        var d = c.pointers.length,
            e = c.changedPointers.length,
            f = b & Ea && d - e === 0,
            g = b & (Ga | Ha) && d - e === 0;
        ((c.isFirst = !!f),
            (c.isFinal = !!g),
            f && (a.session = {}),
            (c.eventType = b),
            A(a, c),
            a.emit("hammer.input", c),
            a.recognize(c),
            (a.session.prevInput = c));
    }
    function A(a, b) {
        var c = a.session,
            d = b.pointers,
            e = d.length;
        (c.firstInput || (c.firstInput = D(b)),
            e > 1 && !c.firstMultiple
                ? (c.firstMultiple = D(b))
                : 1 === e && (c.firstMultiple = !1));
        var f = c.firstInput,
            g = c.firstMultiple,
            h = g ? g.center : f.center,
            i = (b.center = E(d));
        ((b.timeStamp = ra()),
            (b.deltaTime = b.timeStamp - f.timeStamp),
            (b.angle = I(h, i)),
            (b.distance = H(h, i)),
            B(c, b),
            (b.offsetDirection = G(b.deltaX, b.deltaY)));
        var j = F(b.deltaTime, b.deltaX, b.deltaY);
        ((b.overallVelocityX = j.x),
            (b.overallVelocityY = j.y),
            (b.overallVelocity = qa(j.x) > qa(j.y) ? j.x : j.y),
            (b.scale = g ? K(g.pointers, d) : 1),
            (b.rotation = g ? J(g.pointers, d) : 0),
            (b.maxPointers = c.prevInput
                ? b.pointers.length > c.prevInput.maxPointers
                    ? b.pointers.length
                    : c.prevInput.maxPointers
                : b.pointers.length),
            C(c, b));
        var k = a.element;
        (o(b.srcEvent.target, k) && (k = b.srcEvent.target), (b.target = k));
    }
    function B(a, b) {
        var c = b.center,
            d = a.offsetDelta || {},
            e = a.prevDelta || {},
            f = a.prevInput || {};
        ((b.eventType !== Ea && f.eventType !== Ga) ||
            ((e = a.prevDelta = { x: f.deltaX || 0, y: f.deltaY || 0 }),
                (d = a.offsetDelta = { x: c.x, y: c.y })),
            (b.deltaX = e.x + (c.x - d.x)),
            (b.deltaY = e.y + (c.y - d.y)));
    }
    function C(a, b) {
        var c,
            e,
            f,
            g,
            h = a.lastInterval || b,
            i = b.timeStamp - h.timeStamp;
        if (b.eventType != Ha && (i > Da || h.velocity === d)) {
            var j = b.deltaX - h.deltaX,
                k = b.deltaY - h.deltaY,
                l = F(i, j, k);
            ((e = l.x),
                (f = l.y),
                (c = qa(l.x) > qa(l.y) ? l.x : l.y),
                (g = G(j, k)),
                (a.lastInterval = b));
        } else
            ((c = h.velocity),
                (e = h.velocityX),
                (f = h.velocityY),
                (g = h.direction));
        ((b.velocity = c),
            (b.velocityX = e),
            (b.velocityY = f),
            (b.direction = g));
    }
    function D(a) {
        for (var b = [], c = 0; c < a.pointers.length;)
            ((b[c] = {
                clientX: pa(a.pointers[c].clientX),
                clientY: pa(a.pointers[c].clientY),
            }),
                c++);
        return {
            timeStamp: ra(),
            pointers: b,
            center: E(b),
            deltaX: a.deltaX,
            deltaY: a.deltaY,
        };
    }
    function E(a) {
        var b = a.length;
        if (1 === b) return { x: pa(a[0].clientX), y: pa(a[0].clientY) };
        for (var c = 0, d = 0, e = 0; b > e;)
            ((c += a[e].clientX), (d += a[e].clientY), e++);
        return { x: pa(c / b), y: pa(d / b) };
    }
    function F(a, b, c) {
        return { x: b / a || 0, y: c / a || 0 };
    }
    function G(a, b) {
        return a === b
            ? Ia
            : qa(a) >= qa(b)
                ? 0 > a
                    ? Ja
                    : Ka
                : 0 > b
                    ? La
                    : Ma;
    }
    function H(a, b, c) {
        c || (c = Qa);
        var d = b[c[0]] - a[c[0]],
            e = b[c[1]] - a[c[1]];
        return Math.sqrt(d * d + e * e);
    }
    function I(a, b, c) {
        c || (c = Qa);
        var d = b[c[0]] - a[c[0]],
            e = b[c[1]] - a[c[1]];
        return (180 * Math.atan2(e, d)) / Math.PI;
    }
    function J(a, b) {
        return I(b[1], b[0], Ra) + I(a[1], a[0], Ra);
    }
    function K(a, b) {
        return H(b[0], b[1], Ra) / H(a[0], a[1], Ra);
    }
    function L() {
        ((this.evEl = Ta),
            (this.evWin = Ua),
            (this.pressed = !1),
            x.apply(this, arguments));
    }
    function M() {
        ((this.evEl = Xa),
            (this.evWin = Ya),
            x.apply(this, arguments),
            (this.store = this.manager.session.pointerEvents = []));
    }
    function N() {
        ((this.evTarget = $a),
            (this.evWin = _a),
            (this.started = !1),
            x.apply(this, arguments));
    }
    function O(a, b) {
        var c = s(a.touches),
            d = s(a.changedTouches);
        return (
            b & (Ga | Ha) && (c = t(c.concat(d), "identifier", !0)),
            [c, d]
        );
    }
    function P() {
        ((this.evTarget = bb), (this.targetIds = {}), x.apply(this, arguments));
    }
    function Q(a, b) {
        var c = s(a.touches),
            d = this.targetIds;
        if (b & (Ea | Fa) && 1 === c.length)
            return ((d[c[0].identifier] = !0), [c, c]);
        var e,
            f,
            g = s(a.changedTouches),
            h = [],
            i = this.target;
        if (
            ((f = c.filter(function (a) {
                return o(a.target, i);
            })),
                b === Ea)
        )
            for (e = 0; e < f.length;) ((d[f[e].identifier] = !0), e++);
        for (e = 0; e < g.length;)
            (d[g[e].identifier] && h.push(g[e]),
                b & (Ga | Ha) && delete d[g[e].identifier],
                e++);
        return h.length ? [t(f.concat(h), "identifier", !0), h] : void 0;
    }
    function R() {
        x.apply(this, arguments);
        var a = j(this.handler, this);
        ((this.touch = new P(this.manager, a)),
            (this.mouse = new L(this.manager, a)),
            (this.primaryTouch = null),
            (this.lastTouches = []));
    }
    function S(a, b) {
        a & Ea
            ? ((this.primaryTouch = b.changedPointers[0].identifier),
                T.call(this, b))
            : a & (Ga | Ha) && T.call(this, b);
    }
    function T(a) {
        var b = a.changedPointers[0];
        if (b.identifier === this.primaryTouch) {
            var c = { x: b.clientX, y: b.clientY };
            this.lastTouches.push(c);
            var d = this.lastTouches,
                e = function () {
                    var a = d.indexOf(c);
                    a > -1 && d.splice(a, 1);
                };
            setTimeout(e, cb);
        }
    }
    function U(a) {
        for (
            var b = a.srcEvent.clientX, c = a.srcEvent.clientY, d = 0;
            d < this.lastTouches.length;
            d++
        ) {
            var e = this.lastTouches[d],
                f = Math.abs(b - e.x),
                g = Math.abs(c - e.y);
            if (db >= f && db >= g) return !0;
        }
        return !1;
    }
    function V(a, b) {
        ((this.manager = a), this.set(b));
    }
    function W(a) {
        if (p(a, jb)) return jb;
        var b = p(a, kb),
            c = p(a, lb);
        return b && c ? jb : b || c ? (b ? kb : lb) : p(a, ib) ? ib : hb;
    }
    function X() {
        if (!fb) return !1;
        var b = {},
            c = a.CSS && a.CSS.supports;
        return (
            [
                "auto",
                "manipulation",
                "pan-y",
                "pan-x",
                "pan-x pan-y",
                "none",
            ].forEach(function (d) {
                b[d] = c ? a.CSS.supports("touch-action", d) : !0;
            }),
            b
        );
    }
    function Y(a) {
        ((this.options = la({}, this.defaults, a || {})),
            (this.id = v()),
            (this.manager = null),
            (this.options.enable = l(this.options.enable, !0)),
            (this.state = nb),
            (this.simultaneous = {}),
            (this.requireFail = []));
    }
    function Z(a) {
        return a & sb
            ? "cancel"
            : a & qb
                ? "end"
                : a & pb
                    ? "move"
                    : a & ob
                        ? "start"
                        : "";
    }
    function $(a) {
        return a == Ma
            ? "down"
            : a == La
                ? "up"
                : a == Ja
                    ? "left"
                    : a == Ka
                        ? "right"
                        : "";
    }
    function _(a, b) {
        var c = b.manager;
        return c ? c.get(a) : a;
    }
    function aa() {
        Y.apply(this, arguments);
    }
    function ba() {
        (aa.apply(this, arguments), (this.pX = null), (this.pY = null));
    }
    function ca() {
        aa.apply(this, arguments);
    }
    function da() {
        (Y.apply(this, arguments), (this._timer = null), (this._input = null));
    }
    function ea() {
        aa.apply(this, arguments);
    }
    function fa() {
        aa.apply(this, arguments);
    }
    function ga() {
        (Y.apply(this, arguments),
            (this.pTime = !1),
            (this.pCenter = !1),
            (this._timer = null),
            (this._input = null),
            (this.count = 0));
    }
    function ha(a, b) {
        return (
            (b = b || {}),
            (b.recognizers = l(b.recognizers, ha.defaults.preset)),
            new ia(a, b)
        );
    }
    function ia(a, b) {
        ((this.options = la({}, ha.defaults, b || {})),
            (this.options.inputTarget = this.options.inputTarget || a),
            (this.handlers = {}),
            (this.session = {}),
            (this.recognizers = []),
            (this.oldCssProps = {}),
            (this.element = a),
            (this.input = y(this)),
            (this.touchAction = new V(this, this.options.touchAction)),
            ja(this, !0),
            g(
                this.options.recognizers,
                function (a) {
                    var b = this.add(new a[0](a[1]));
                    (a[2] && b.recognizeWith(a[2]),
                        a[3] && b.requireFailure(a[3]));
                },
                this,
            ));
    }
    function ja(a, b) {
        var c = a.element;
        if (c.style) {
            var d;
            (g(a.options.cssProps, function (e, f) {
                ((d = u(c.style, f)),
                    b
                        ? ((a.oldCssProps[d] = c.style[d]), (c.style[d] = e))
                        : (c.style[d] = a.oldCssProps[d] || ""));
            }),
                b || (a.oldCssProps = {}));
        }
    }
    function ka(a, c) {
        var d = b.createEvent("Event");
        (d.initEvent(a, !0, !0), (d.gesture = c), c.target.dispatchEvent(d));
    }
    var la,
        ma = ["", "webkit", "Moz", "MS", "ms", "o"],
        na = b.createElement("div"),
        oa = "function",
        pa = Math.round,
        qa = Math.abs,
        ra = Date.now;
    la =
        "function" != typeof Object.assign
            ? function (a) {
                if (a === d || null === a)
                    throw new TypeError(
                        "Cannot convert undefined or null to object",
                    );
                for (var b = Object(a), c = 1; c < arguments.length; c++) {
                    var e = arguments[c];
                    if (e !== d && null !== e)
                        for (var f in e) e.hasOwnProperty(f) && (b[f] = e[f]);
                }
                return b;
            }
            : Object.assign;
    var sa = h(
        function (a, b, c) {
            for (var e = Object.keys(b), f = 0; f < e.length;)
                ((!c || (c && a[e[f]] === d)) && (a[e[f]] = b[e[f]]), f++);
            return a;
        },
        "extend",
        "Use `assign`.",
    ),
        ta = h(
            function (a, b) {
                return sa(a, b, !0);
            },
            "merge",
            "Use `assign`.",
        ),
        ua = 1,
        va = /mobile|tablet|ip(ad|hone|od)|android/i,
        wa = "ontouchstart" in a,
        xa = u(a, "PointerEvent") !== d,
        ya = wa && va.test(navigator.userAgent),
        za = "touch",
        Aa = "pen",
        Ba = "mouse",
        Ca = "kinect",
        Da = 25,
        Ea = 1,
        Fa = 2,
        Ga = 4,
        Ha = 8,
        Ia = 1,
        Ja = 2,
        Ka = 4,
        La = 8,
        Ma = 16,
        Na = Ja | Ka,
        Oa = La | Ma,
        Pa = Na | Oa,
        Qa = ["x", "y"],
        Ra = ["clientX", "clientY"];
    x.prototype = {
        handler: function () { },
        init: function () {
            (this.evEl && m(this.element, this.evEl, this.domHandler),
                this.evTarget && m(this.target, this.evTarget, this.domHandler),
                this.evWin && m(w(this.element), this.evWin, this.domHandler));
        },
        destroy: function () {
            (this.evEl && n(this.element, this.evEl, this.domHandler),
                this.evTarget && n(this.target, this.evTarget, this.domHandler),
                this.evWin && n(w(this.element), this.evWin, this.domHandler));
        },
    };
    var Sa = { mousedown: Ea, mousemove: Fa, mouseup: Ga },
        Ta = "mousedown",
        Ua = "mousemove mouseup";
    i(L, x, {
        handler: function (a) {
            var b = Sa[a.type];
            (b & Ea && 0 === a.button && (this.pressed = !0),
                b & Fa && 1 !== a.which && (b = Ga),
                this.pressed &&
                (b & Ga && (this.pressed = !1),
                    this.callback(this.manager, b, {
                        pointers: [a],
                        changedPointers: [a],
                        pointerType: Ba,
                        srcEvent: a,
                    })));
        },
    });
    var Va = {
        pointerdown: Ea,
        pointermove: Fa,
        pointerup: Ga,
        pointercancel: Ha,
        pointerout: Ha,
    },
        Wa = { 2: za, 3: Aa, 4: Ba, 5: Ca },
        Xa = "pointerdown",
        Ya = "pointermove pointerup pointercancel";
    (a.MSPointerEvent &&
        !a.PointerEvent &&
        ((Xa = "MSPointerDown"),
            (Ya = "MSPointerMove MSPointerUp MSPointerCancel")),
        i(M, x, {
            handler: function (a) {
                var b = this.store,
                    c = !1,
                    d = a.type.toLowerCase().replace("ms", ""),
                    e = Va[d],
                    f = Wa[a.pointerType] || a.pointerType,
                    g = f == za,
                    h = r(b, a.pointerId, "pointerId");
                (e & Ea && (0 === a.button || g)
                    ? 0 > h && (b.push(a), (h = b.length - 1))
                    : e & (Ga | Ha) && (c = !0),
                    0 > h ||
                    ((b[h] = a),
                        this.callback(this.manager, e, {
                            pointers: b,
                            changedPointers: [a],
                            pointerType: f,
                            srcEvent: a,
                        }),
                        c && b.splice(h, 1)));
            },
        }));
    var Za = { touchstart: Ea, touchmove: Fa, touchend: Ga, touchcancel: Ha },
        $a = "touchstart",
        _a = "touchstart touchmove touchend touchcancel";
    i(N, x, {
        handler: function (a) {
            var b = Za[a.type];
            if ((b === Ea && (this.started = !0), this.started)) {
                var c = O.call(this, a, b);
                (b & (Ga | Ha) &&
                    c[0].length - c[1].length === 0 &&
                    (this.started = !1),
                    this.callback(this.manager, b, {
                        pointers: c[0],
                        changedPointers: c[1],
                        pointerType: za,
                        srcEvent: a,
                    }));
            }
        },
    });
    var ab = { touchstart: Ea, touchmove: Fa, touchend: Ga, touchcancel: Ha },
        bb = "touchstart touchmove touchend touchcancel";
    i(P, x, {
        handler: function (a) {
            var b = ab[a.type],
                c = Q.call(this, a, b);
            c &&
                this.callback(this.manager, b, {
                    pointers: c[0],
                    changedPointers: c[1],
                    pointerType: za,
                    srcEvent: a,
                });
        },
    });
    var cb = 2500,
        db = 25;
    i(R, x, {
        handler: function (a, b, c) {
            var d = c.pointerType == za,
                e = c.pointerType == Ba;
            if (
                !(
                    e &&
                    c.sourceCapabilities &&
                    c.sourceCapabilities.firesTouchEvents
                )
            ) {
                if (d) S.call(this, b, c);
                else if (e && U.call(this, c)) return;
                this.callback(a, b, c);
            }
        },
        destroy: function () {
            (this.touch.destroy(), this.mouse.destroy());
        },
    });
    var eb = u(na.style, "touchAction"),
        fb = eb !== d,
        gb = "compute",
        hb = "auto",
        ib = "manipulation",
        jb = "none",
        kb = "pan-x",
        lb = "pan-y",
        mb = X();
    V.prototype = {
        set: function (a) {
            (a == gb && (a = this.compute()),
                fb &&
                this.manager.element.style &&
                mb[a] &&
                (this.manager.element.style[eb] = a),
                (this.actions = a.toLowerCase().trim()));
        },
        update: function () {
            this.set(this.manager.options.touchAction);
        },
        compute: function () {
            var a = [];
            return (
                g(this.manager.recognizers, function (b) {
                    k(b.options.enable, [b]) &&
                        (a = a.concat(b.getTouchAction()));
                }),
                W(a.join(" "))
            );
        },
        preventDefaults: function (a) {
            var b = a.srcEvent,
                c = a.offsetDirection;
            if (this.manager.session.prevented) return void b.preventDefault();
            var d = this.actions,
                e = p(d, jb) && !mb[jb],
                f = p(d, lb) && !mb[lb],
                g = p(d, kb) && !mb[kb];
            if (e) {
                var h = 1 === a.pointers.length,
                    i = a.distance < 2,
                    j = a.deltaTime < 250;
                if (h && i && j) return;
            }
            return g && f
                ? void 0
                : e || (f && c & Na) || (g && c & Oa)
                    ? this.preventSrc(b)
                    : void 0;
        },
        preventSrc: function (a) {
            ((this.manager.session.prevented = !0), a.preventDefault());
        },
    };
    var nb = 1,
        ob = 2,
        pb = 4,
        qb = 8,
        rb = qb,
        sb = 16,
        tb = 32;
    ((Y.prototype = {
        defaults: {},
        set: function (a) {
            return (
                la(this.options, a),
                this.manager && this.manager.touchAction.update(),
                this
            );
        },
        recognizeWith: function (a) {
            if (f(a, "recognizeWith", this)) return this;
            var b = this.simultaneous;
            return (
                (a = _(a, this)),
                b[a.id] || ((b[a.id] = a), a.recognizeWith(this)),
                this
            );
        },
        dropRecognizeWith: function (a) {
            return f(a, "dropRecognizeWith", this)
                ? this
                : ((a = _(a, this)), delete this.simultaneous[a.id], this);
        },
        requireFailure: function (a) {
            if (f(a, "requireFailure", this)) return this;
            var b = this.requireFail;
            return (
                (a = _(a, this)),
                -1 === r(b, a) && (b.push(a), a.requireFailure(this)),
                this
            );
        },
        dropRequireFailure: function (a) {
            if (f(a, "dropRequireFailure", this)) return this;
            a = _(a, this);
            var b = r(this.requireFail, a);
            return (b > -1 && this.requireFail.splice(b, 1), this);
        },
        hasRequireFailures: function () {
            return this.requireFail.length > 0;
        },
        canRecognizeWith: function (a) {
            return !!this.simultaneous[a.id];
        },
        emit: function (a) {
            function b(b) {
                c.manager.emit(b, a);
            }
            var c = this,
                d = this.state;
            (qb > d && b(c.options.event + Z(d)),
                b(c.options.event),
                a.additionalEvent && b(a.additionalEvent),
                d >= qb && b(c.options.event + Z(d)));
        },
        tryEmit: function (a) {
            return this.canEmit() ? this.emit(a) : void (this.state = tb);
        },
        canEmit: function () {
            for (var a = 0; a < this.requireFail.length;) {
                if (!(this.requireFail[a].state & (tb | nb))) return !1;
                a++;
            }
            return !0;
        },
        recognize: function (a) {
            var b = la({}, a);
            return k(this.options.enable, [this, b])
                ? (this.state & (rb | sb | tb) && (this.state = nb),
                    (this.state = this.process(b)),
                    void (this.state & (ob | pb | qb | sb) && this.tryEmit(b)))
                : (this.reset(), void (this.state = tb));
        },
        process: function (a) { },
        getTouchAction: function () { },
        reset: function () { },
    }),
        i(aa, Y, {
            defaults: { pointers: 1 },
            attrTest: function (a) {
                var b = this.options.pointers;
                return 0 === b || a.pointers.length === b;
            },
            process: function (a) {
                var b = this.state,
                    c = a.eventType,
                    d = b & (ob | pb),
                    e = this.attrTest(a);
                return d && (c & Ha || !e)
                    ? b | sb
                    : d || e
                        ? c & Ga
                            ? b | qb
                            : b & ob
                                ? b | pb
                                : ob
                        : tb;
            },
        }),
        i(ba, aa, {
            defaults: {
                event: "pan",
                threshold: 10,
                pointers: 1,
                direction: Pa,
            },
            getTouchAction: function () {
                var a = this.options.direction,
                    b = [];
                return (a & Na && b.push(lb), a & Oa && b.push(kb), b);
            },
            directionTest: function (a) {
                var b = this.options,
                    c = !0,
                    d = a.distance,
                    e = a.direction,
                    f = a.deltaX,
                    g = a.deltaY;
                return (
                    e & b.direction ||
                    (b.direction & Na
                        ? ((e = 0 === f ? Ia : 0 > f ? Ja : Ka),
                            (c = f != this.pX),
                            (d = Math.abs(a.deltaX)))
                        : ((e = 0 === g ? Ia : 0 > g ? La : Ma),
                            (c = g != this.pY),
                            (d = Math.abs(a.deltaY)))),
                    (a.direction = e),
                    c && d > b.threshold && e & b.direction
                );
            },
            attrTest: function (a) {
                return (
                    aa.prototype.attrTest.call(this, a) &&
                    (this.state & ob ||
                        (!(this.state & ob) && this.directionTest(a)))
                );
            },
            emit: function (a) {
                ((this.pX = a.deltaX), (this.pY = a.deltaY));
                var b = $(a.direction);
                (b && (a.additionalEvent = this.options.event + b),
                    this._super.emit.call(this, a));
            },
        }),
        i(ca, aa, {
            defaults: { event: "pinch", threshold: 0, pointers: 2 },
            getTouchAction: function () {
                return [jb];
            },
            attrTest: function (a) {
                return (
                    this._super.attrTest.call(this, a) &&
                    (Math.abs(a.scale - 1) > this.options.threshold ||
                        this.state & ob)
                );
            },
            emit: function (a) {
                if (1 !== a.scale) {
                    var b = a.scale < 1 ? "in" : "out";
                    a.additionalEvent = this.options.event + b;
                }
                this._super.emit.call(this, a);
            },
        }),
        i(da, Y, {
            defaults: { event: "press", pointers: 1, time: 251, threshold: 9 },
            getTouchAction: function () {
                return [hb];
            },
            process: function (a) {
                var b = this.options,
                    c = a.pointers.length === b.pointers,
                    d = a.distance < b.threshold,
                    f = a.deltaTime > b.time;
                if (
                    ((this._input = a),
                        !d || !c || (a.eventType & (Ga | Ha) && !f))
                )
                    this.reset();
                else if (a.eventType & Ea)
                    (this.reset(),
                        (this._timer = e(
                            function () {
                                ((this.state = rb), this.tryEmit());
                            },
                            b.time,
                            this,
                        )));
                else if (a.eventType & Ga) return rb;
                return tb;
            },
            reset: function () {
                clearTimeout(this._timer);
            },
            emit: function (a) {
                this.state === rb &&
                    (a && a.eventType & Ga
                        ? this.manager.emit(this.options.event + "up", a)
                        : ((this._input.timeStamp = ra()),
                            this.manager.emit(this.options.event, this._input)));
            },
        }),
        i(ea, aa, {
            defaults: { event: "rotate", threshold: 0, pointers: 2 },
            getTouchAction: function () {
                return [jb];
            },
            attrTest: function (a) {
                return (
                    this._super.attrTest.call(this, a) &&
                    (Math.abs(a.rotation) > this.options.threshold ||
                        this.state & ob)
                );
            },
        }),
        i(fa, aa, {
            defaults: {
                event: "swipe",
                threshold: 10,
                velocity: 0.3,
                direction: Na | Oa,
                pointers: 1,
            },
            getTouchAction: function () {
                return ba.prototype.getTouchAction.call(this);
            },
            attrTest: function (a) {
                var b,
                    c = this.options.direction;
                return (
                    c & (Na | Oa)
                        ? (b = a.overallVelocity)
                        : c & Na
                            ? (b = a.overallVelocityX)
                            : c & Oa && (b = a.overallVelocityY),
                    this._super.attrTest.call(this, a) &&
                    c & a.offsetDirection &&
                    a.distance > this.options.threshold &&
                    a.maxPointers == this.options.pointers &&
                    qa(b) > this.options.velocity &&
                    a.eventType & Ga
                );
            },
            emit: function (a) {
                var b = $(a.offsetDirection);
                (b && this.manager.emit(this.options.event + b, a),
                    this.manager.emit(this.options.event, a));
            },
        }),
        i(ga, Y, {
            defaults: {
                event: "tap",
                pointers: 1,
                taps: 1,
                interval: 300,
                time: 250,
                threshold: 9,
                posThreshold: 10,
            },
            getTouchAction: function () {
                return [ib];
            },
            process: function (a) {
                var b = this.options,
                    c = a.pointers.length === b.pointers,
                    d = a.distance < b.threshold,
                    f = a.deltaTime < b.time;
                if ((this.reset(), a.eventType & Ea && 0 === this.count))
                    return this.failTimeout();
                if (d && f && c) {
                    if (a.eventType != Ga) return this.failTimeout();
                    var g = this.pTime
                        ? a.timeStamp - this.pTime < b.interval
                        : !0,
                        h =
                            !this.pCenter ||
                            H(this.pCenter, a.center) < b.posThreshold;
                    ((this.pTime = a.timeStamp),
                        (this.pCenter = a.center),
                        h && g ? (this.count += 1) : (this.count = 1),
                        (this._input = a));
                    var i = this.count % b.taps;
                    if (0 === i)
                        return this.hasRequireFailures()
                            ? ((this._timer = e(
                                function () {
                                    ((this.state = rb), this.tryEmit());
                                },
                                b.interval,
                                this,
                            )),
                                ob)
                            : rb;
                }
                return tb;
            },
            failTimeout: function () {
                return (
                    (this._timer = e(
                        function () {
                            this.state = tb;
                        },
                        this.options.interval,
                        this,
                    )),
                    tb
                );
            },
            reset: function () {
                clearTimeout(this._timer);
            },
            emit: function () {
                this.state == rb &&
                    ((this._input.tapCount = this.count),
                        this.manager.emit(this.options.event, this._input));
            },
        }),
        (ha.VERSION = "2.0.8"),
        (ha.defaults = {
            domEvents: !1,
            touchAction: gb,
            enable: !0,
            inputTarget: null,
            inputClass: null,
            preset: [
                [ea, { enable: !1 }],
                [ca, { enable: !1 }, ["rotate"]],
                [fa, { direction: Na }],
                [ba, { direction: Na }, ["swipe"]],
                [ga],
                [ga, { event: "doubletap", taps: 2 }, ["tap"]],
                [da],
            ],
            cssProps: {
                userSelect: "none",
                touchSelect: "none",
                touchCallout: "none",
                contentZooming: "none",
                userDrag: "none",
                tapHighlightColor: "rgba(0,0,0,0)",
            },
        }));
    var ub = 1,
        vb = 2;
    ((ia.prototype = {
        set: function (a) {
            return (
                la(this.options, a),
                a.touchAction && this.touchAction.update(),
                a.inputTarget &&
                (this.input.destroy(),
                    (this.input.target = a.inputTarget),
                    this.input.init()),
                this
            );
        },
        stop: function (a) {
            this.session.stopped = a ? vb : ub;
        },
        recognize: function (a) {
            var b = this.session;
            if (!b.stopped) {
                this.touchAction.preventDefaults(a);
                var c,
                    d = this.recognizers,
                    e = b.curRecognizer;
                (!e || (e && e.state & rb)) && (e = b.curRecognizer = null);
                for (var f = 0; f < d.length;)
                    ((c = d[f]),
                        b.stopped === vb ||
                            (e && c != e && !c.canRecognizeWith(e))
                            ? c.reset()
                            : c.recognize(a),
                        !e &&
                        c.state & (ob | pb | qb) &&
                        (e = b.curRecognizer = c),
                        f++);
            }
        },
        get: function (a) {
            if (a instanceof Y) return a;
            for (var b = this.recognizers, c = 0; c < b.length; c++)
                if (b[c].options.event == a) return b[c];
            return null;
        },
        add: function (a) {
            if (f(a, "add", this)) return this;
            var b = this.get(a.options.event);
            return (
                b && this.remove(b),
                this.recognizers.push(a),
                (a.manager = this),
                this.touchAction.update(),
                a
            );
        },
        remove: function (a) {
            if (f(a, "remove", this)) return this;
            if ((a = this.get(a))) {
                var b = this.recognizers,
                    c = r(b, a);
                -1 !== c && (b.splice(c, 1), this.touchAction.update());
            }
            return this;
        },
        on: function (a, b) {
            if (a !== d && b !== d) {
                var c = this.handlers;
                return (
                    g(q(a), function (a) {
                        ((c[a] = c[a] || []), c[a].push(b));
                    }),
                    this
                );
            }
        },
        off: function (a, b) {
            if (a !== d) {
                var c = this.handlers;
                return (
                    g(q(a), function (a) {
                        b ? c[a] && c[a].splice(r(c[a], b), 1) : delete c[a];
                    }),
                    this
                );
            }
        },
        emit: function (a, b) {
            this.options.domEvents && ka(a, b);
            var c = this.handlers[a] && this.handlers[a].slice();
            if (c && c.length) {
                ((b.type = a),
                    (b.preventDefault = function () {
                        b.srcEvent.preventDefault();
                    }));
                for (var d = 0; d < c.length;) (c[d](b), d++);
            }
        },
        destroy: function () {
            (this.element && ja(this, !1),
                (this.handlers = {}),
                (this.session = {}),
                this.input.destroy(),
                (this.element = null));
        },
    }),
        la(ha, {
            INPUT_START: Ea,
            INPUT_MOVE: Fa,
            INPUT_END: Ga,
            INPUT_CANCEL: Ha,
            STATE_POSSIBLE: nb,
            STATE_BEGAN: ob,
            STATE_CHANGED: pb,
            STATE_ENDED: qb,
            STATE_RECOGNIZED: rb,
            STATE_CANCELLED: sb,
            STATE_FAILED: tb,
            DIRECTION_NONE: Ia,
            DIRECTION_LEFT: Ja,
            DIRECTION_RIGHT: Ka,
            DIRECTION_UP: La,
            DIRECTION_DOWN: Ma,
            DIRECTION_HORIZONTAL: Na,
            DIRECTION_VERTICAL: Oa,
            DIRECTION_ALL: Pa,
            Manager: ia,
            Input: x,
            TouchAction: V,
            TouchInput: P,
            MouseInput: L,
            PointerEventInput: M,
            TouchMouseInput: R,
            SingleTouchInput: N,
            Recognizer: Y,
            AttrRecognizer: aa,
            Tap: ga,
            Pan: ba,
            Swipe: fa,
            Pinch: ca,
            Rotate: ea,
            Press: da,
            on: m,
            off: n,
            each: g,
            merge: ta,
            extend: sa,
            assign: la,
            inherit: i,
            bindFn: j,
            prefixed: u,
        }));
    var wb =
        "undefined" != typeof a ? a : "undefined" != typeof self ? self : {};
    ((wb.Hammer = ha),
        "function" == typeof define && define.amd
            ? define(function () {
                return ha;
            })
            : "undefined" != typeof module && module.exports
                ? (module.exports = ha)
                : (a[c] = ha));
})(window, document, "Hammer");
//# sourceMappingURL=hammer.min.js.map
("use strict");
function _classCallCheck(instance, Constructor) {
    if (!(instance instanceof Constructor)) {
        throw new TypeError("Cannot call a class as a function");
    }
}
function _defineProperties(target, props) {
    for (var i = 0; i < props.length; i++) {
        var descriptor = props[i];
        descriptor.enumerable = descriptor.enumerable || false;
        descriptor.configurable = true;
        if ("value" in descriptor) descriptor.writable = true;
        Object.defineProperty(target, descriptor.key, descriptor);
    }
}
function _createClass(Constructor, protoProps, staticProps) {
    if (protoProps) _defineProperties(Constructor.prototype, protoProps);
    if (staticProps) _defineProperties(Constructor, staticProps);
    return Constructor;
}
function _defineProperty(obj, key, value) {
    if (key in obj) {
        Object.defineProperty(obj, key, {
            value: value,
            enumerable: true,
            configurable: true,
            writable: true,
        });
    } else {
        obj[key] = value;
    }
    return obj;
}
var Account = (function () {
    function Account() {
        _classCallCheck(this, Account);
    }
    _createClass(Account, null, [
        {
            key: "recover_submit",
            value: function recover_submit() {
                if (util.isEmail(this.ui.recover.input_mail.val())) {
                    var _this = this;
                    var data = { email: this.ui.recover.input_mail.val() };
                    $.ajax({
                        type: "POST",
                        url: "/api/recuperar",
                        data: data,
                        success: function success(response) {
                            if (response == "\xA1Gracias!") {
                                hide(
                                    _this.ui.recover.form.add(
                                        _this.ui.recover.error_message,
                                    ),
                                );
                                show(_this.ui.recover.success_message);
                            } else {
                                show(_this.ui.recover.error_message);
                            }
                        },
                    });
                }
            },
        },
        {
            key: "address_card",
            value: function address_card(address) {
                return '\n                <div class="catalogo-content__order-user__content-info address" id="address-id-'
                    .concat(
                        address.id,
                        '">\n                    <div class="catalogo-content__order-user__content-info__body catalogo-content__order-user__content-info__container">\n                        <p class="catalogo-content__order-user__content-info__title" data-address-name>',
                    )
                    .concat(
                        address.nombre,
                        '</p>\n                        <p class="catalogo-content__order-user__content-info__subtitle" data-address-city-state>',
                    )
                    .concat(address.ciudad, ", ")
                    .concat(
                        address.estado,
                        '</p>\n                        <div class="catalogo-content__order-user__content-info__content">\n                            <p data-address-address>',
                    )
                    .concat(address.direccion, "<br>Col. ")
                    .concat(address.col, ", CP ")
                    .concat(
                        address.cp,
                        "</p>\n                            <p data-address-contact><span>Contacto:</span> ",
                    )
                    .concat(
                        address.nombre_contacto,
                        "</p>\n                            <p data-address-tel><span>Tel\xE9fono:</span> ",
                    )
                    .concat(
                        address.tel,
                        '</p>\n                        </div>\n                    </div>\n                    <div class="catalogo-content__order-user__content-info__footer catalogo-content__order-user__content-info__container">\n                        <div class="catalogo-content__order-user__content-info__footer-controls text-blue">\n                            <div class="catalogo-content__order-user__content-info__footer-controls--crud">\n                                <span class="catalogo-content__order-user__content-info__footer-control--crud btn-edit-order" data-action="edit" data-id="',
                    )
                    .concat(
                        address.id,
                        '">Editar</span>\n                                /\n                                <span class="catalogo-content__order-user__content-info__footer-control--crud btn-remove-address" data-id="',
                    )
                    .concat(
                        address.id,
                        '">Eliminar</span>\n                            </div>\n                            <div class="catalogo-content__order-user__content-info__footer-controls--default">\n                                <div class="d-flex flex-align-center">\n                                    <input class="catalogo-content__order-user__content-info__footer-control--default" type="checkbox" name="default" id="default-',
                    )
                    .concat(address.id, '" data-id="')
                    .concat(
                        address.id,
                        '" value="address-id-encoded" checked>\n                                    <label class="catalogo-content__order-user__content-info__footer-control--default" for="default-',
                    )
                    .concat(
                        address.id,
                        '">Direcci\xF3n<br>predeterminada</label>\n                                </div>\n                            </div>\n                        </div>\n                    </div>\n                </div> \n            ',
                    );
            },
        },
        {
            key: "get_address",
            value: function get_address(id) {
                $.ajax({
                    type: "POST",
                    url: "/api/obtener-direccion",
                    data: { id: id },
                    success: function success(response) {
                        if (response) {
                            var Json = JSON.parse(response);
                            var form = $("#form-address-data")[0];
                            form.nombre.value = Json.nombre;
                            form.nombre_contacto.value = Json.contacto;
                            form.tel.value = Json.tel;
                            form.estado.value = Json.estado;
                            form.otro_estado.value = Json.otro_estado;
                            form.cp.value = Json.cp;
                            form.ciudad.value = Json.ciudad;
                            form.col.value = Json.colonia;
                            form.direccion.value = Json.direccion;
                            form.direccion_num_ext.value = Json.num_ext;
                            form.direccion_num_int.value = Json.num_int;
                            $("#form-address-data-estado").attr(
                                "data-edo",
                                Json.estado,
                            );
                        }
                    },
                });
            },
        },
        {
            key: "edit_address",
            value: function edit_address(data) {
                $.ajax({
                    type: "post",
                    url: "/api/actualizar-direccion",
                    data: data,
                    success: function success(response) {
                        var address = $("#address-id-" + data.id);
                        address
                            .find(
                                ".catalogo-content__order-user__content-info__title",
                            )
                            .text(data.nombre);
                        address
                            .find(
                                ".catalogo-content__order-user__content-info__subtitle",
                            )
                            .text(data.ciudad + ", " + data.estado);
                        address
                            .find("p[data-address-address]")
                            .html(
                                ""
                                    .concat(data.direccion, "<br> Col. ")
                                    .concat(data.col, " CP ")
                                    .concat(data.cp, " "),
                            );
                        address
                            .find("p[data-address-contact]")
                            .html(
                                "<span>Contacto:</span> ".concat(
                                    data.nombre_contacto,
                                ),
                            );
                        address
                            .find("p[data-address-tel]")
                            .html(
                                "<span>Tel\xE9fono:</span> ".concat(data.tel),
                            );
                        $("#catalogo-cart-select-address")
                            .find('option[value="' + data.id + '"]')
                            .text(data.nombre);
                    },
                });
            },
        },
        {
            key: "delete_address",
            value: function delete_address(id) {
                $.ajax({
                    type: "POST",
                    url: "/api/eliminar-direccion",
                    data: { id: id },
                    success: function success(response) {
                        $("#catalogo-cart-select-address")
                            .find('option[value="' + id + '"]')
                            .remove();
                        $("#address-id-" + id).remove();
                        if (isEmpty($("#catalogo-cart-select-address"))) {
                            hide(
                                Cart.ui.button_submit
                                    .add(Cart.ui.step2)
                                    .add(Cart.ui.confirm_header),
                            );
                            show(
                                Account.ui.address.section_empty.add(
                                    $("#catalogo-cart-button-to-step-2"),
                                ),
                            );
                            Cart.set_step2_action("new_address");
                        }
                        Account.ui.address.button_remove
                            .off("click")
                            .click(function () {
                                Account.delete_address($(this).attr("data-id"));
                            });
                    },
                });
            },
        },
        {
            key: "add_address",
            value: function add_address(data) {
                var _this = this;
                $.ajax({
                    type: "post",
                    url: "/api/nueva-direccion",
                    data: data,
                    success: function success(response) {
                        data.id = response;
                        var card = _this.address_card(data);
                        $("#profile-addresses")
                            .find("input")
                            .prop("checked", false);
                        $("#address-container").prepend(card);
                        $("<option></option>")
                            .text(data.nombre)
                            .val(data.id)
                            .prop("selected", "true")
                            .prependTo("#catalogo-cart-select-address");
                        hide(_this.ui.address.section_empty);
                        Cart.set_step2_action("select_address");
                        _this.ui.address.buttons_new_edit = $(
                            ".btn-new-address, .btn-edit-order",
                        );
                        _this.ui.address.button_remove = $(
                            ".btn-remove-address",
                        );
                        _this.ui.address.buttons_new_edit
                            .off("click")
                            .click(function () {
                                var action = $(this).data("action");
                                var id = $(this).data("id");
                                UI.show_address_form(action, false, id);
                            });
                        _this.ui.address.button_remove
                            .off("click")
                            .click(function () {
                                _this.delete_address($(this).attr("data-id"));
                            });
                    },
                });
            },
        },
        {
            key: "set_default_address",
            value: function set_default_address(address) {
                $(".address").find("input").prop("checked", false);
                var id = address.attr("data-id");
                $.ajax({
                    type: "POST",
                    url: "/api/activar-direccion",
                    data: { id: id },
                    success: function success(response) {
                        $("#catalogo-cart-select-address").val(id);
                        address.prop("checked", true);
                    },
                });
            },
        },
    ]);
    return Account;
})();
_defineProperty(Account, "ui", {
    login: {
        section: $("#catalogo-login"),
        main_section: $("#catalogo-login-main"),
        form: $("#form-login"),
        button_to_recover: $("#form-login-button-to-recover"),
        button_to_register: $(".form-login-button-to-register"),
    },
    recover: {
        section: $("#catalogo-recover"),
        close_button: $("#recover-button-close"),
        form: $("#form-recover"),
        step_1: $("#form-recover-step-1"),
        step_2: $("#form-recover-step-2"),
        text_mail: $(".form-recover-email-text"),
        input_mail: $("#form-recover-email-input"),
        label_mail_error: $("#form-recover-email-label-error"),
        button_to_step_1: $("#form-recover-button-to-step-1"),
        button_to_step_2: $("#form-recover-button-to-step-2"),
        button_to_login: $("#form-recover-button-to-login"),
        success_message: $("#form-recover-success"),
        error_message: $("#form-recover-error"),
    },
    register: {
        section: $("#catalogo-register"),
        close_button: $(
            "#register-button-close, #form-register-button-to-login",
        ),
        form: $("#form-register"),
    },
    address: {
        section: $("#profile-addresses"),
        buttons_new_edit: $(".btn-new-address, .btn-edit-order"),
        button_close: $("#address-data-button-close"),
        button_remove: $(".btn-remove-address"),
        section_header: $("#address-data").find(
            ".catalogo-content__order-user__content-item__header-text",
        ),
        section_header_new: $("#address-data-text-new"),
        section_header_edit: $("#address-data-text-edit"),
        edit_section: $("#address-data"),
        section_empty: $(".empty-address-msg"),
        form: $("#form-address-data"),
        button_submit: $("#form-address-data-button"),
        default_checkbox: $(
            ".catalogo-content__order-user__content-info__footer-control--default",
        ),
    },
    order: {
        section: $("#profile-orders"),
        buttons_show: $("#btn-new-order, #catalogo-cart-btn"),
        button_new: $("#btn-new-order"),
        button_hide_success: $(".btn-new-order"),
    },
    user_toolbar_item: $(
        ".catalogo-toolbar__item.user-data, .catalogo-content__order-user__profile-header__info-location",
    ),
    user_content_item: $(".catalogo-content__order-user__content-item"),
});
_defineProperty(Account, "login_validate", {
    rules: {
        email: { required: true, email: true },
        password: { required: true, minlength: 6 },
    },
    messages: {
        email: { required: "Campo requerido", email: "Email inv\xE1lido" },
        password: {
            required: "Campo requerido",
            minlength: "Debe contener al menos 6 caracteres",
        },
    },
    errorPlacement: function errorPlacement(error, element) {
        error.insertAfter($(element).parent());
    },
});
_defineProperty(Account, "register_validate", {
    rules: {
        name: { required: true, minlength: 2 },
        email: { required: true, email: true },
        password: { required: true, minlength: 6 },
        repassword: {
            required: true,
            minlength: 6,
            equalTo: "#form-register-password-input",
        },
    },
    messages: {
        name: { required: "Campo requerido", minlength: "Nombre inv\xE1lido" },
        email: { required: "Campo requerido", email: "Email inv\xE1lido" },
        password: {
            required: "Campo requerido",
            minlength: "Debe contener al menos 6 caracteres",
        },
        repassword: {
            required: "Campo requerido",
            minlength: "Debe contener al menos 6 caracteres",
            equalTo: "Las contrase\xF1as deben coincidir",
        },
    },
    errorPlacement: function errorPlacement(error, element) {
        error.insertAfter($(element).parent());
    },
});
_defineProperty(Account, "address_validate", {
    rules: {
        nombre: "required",
        nombre_contacto: "required",
        tel: { digits: true, required: true, minlength: 10 },
        estado: "required",
        cp: { required: true, minlength: 5, maxlength: 5, digits: true },
        ciudad: "required",
        col: "required",
        direccion: "required",
        direccion_num_ext: "required",
    },
    messages: {
        nombre: "Campo requerido",
        nombre_contacto: "Campo requerido",
        tel: {
            digits: "Formato de tel\xE9fono inv\xE1lido",
            required: "Campo requerido",
            minlength: "Ingresa tu n\xFAmero a 10 d\xEDgitos",
        },
        estado: "Campo requerido",
        cp: {
            required: "Campo requerido",
            minlength: "Formato de c\xF3digo postal inv\xE1lido",
            maxlength: "Formato de c\xF3digo postal inv\xE1lido",
            digits: "Formato de c\xF3digo postal inv\xE1lido",
        },
        ciudad: "Campo requerido",
        col: "Campo requerido",
        direccion: "Campo requerido",
        direccion_num_ext: "Campo requerido",
    },
    submitHandler: function submitHandler(form) {
        var action = $("#form-address-data-button").attr("data-action");
        var data = {
            id: $("#form-address-data-button").attr("data-id"),
            nombre: form.nombre.value,
            nombre_contacto: form.nombre_contacto.value,
            tel: form.tel.value,
            estado: form.estado.value,
            otro_estado: form.otro_estado.value,
            cp: form.cp.value,
            ciudad: form.ciudad.value,
            col: form.col.value,
            direccion: form.direccion.value,
            num_ext: form.direccion_num_ext.value,
            num_int: form.direccion_num_int.value,
        };
        if (action == "add") {
            Account.add_address(data);
        }
        if (action == "edit") {
            Account.edit_address(data);
        }
        UI.clean_address_form();
        if ($("#form-address-data-button").data("return-to") == "cart") {
            UI.show_cart();
            UI.show_cart_confirmation();
            Account.ui.user_toolbar_item.removeClass("active");
            $('[data-user="catalogo-cart"]').addClass("active");
        } else {
            UI.show_addresses();
            Account.ui.user_toolbar_item.removeClass("active");
            $('[data-user="profile-addresses"]').addClass("active");
        }
    },
});

("use strict");
function _classCallCheck(instance, Constructor) {
    if (!(instance instanceof Constructor)) {
        throw new TypeError("Cannot call a class as a function");
    }
}
function _defineProperties(target, props) {
    for (var i = 0; i < props.length; i++) {
        var descriptor = props[i];
        descriptor.enumerable = descriptor.enumerable || false;
        descriptor.configurable = true;
        if ("value" in descriptor) descriptor.writable = true;
        Object.defineProperty(target, descriptor.key, descriptor);
    }
}
function _createClass(Constructor, protoProps, staticProps) {
    if (protoProps) _defineProperties(Constructor.prototype, protoProps);
    if (staticProps) _defineProperties(Constructor, staticProps);
    return Constructor;
}
function _defineProperty(obj, key, value) {
    if (key in obj) {
        Object.defineProperty(obj, key, {
            value: value,
            enumerable: true,
            configurable: true,
            writable: true,
        });
    } else {
        obj[key] = value;
    }
    return obj;
}
var Cart = (function () {
    function Cart() {
        _classCallCheck(this, Cart);
    }
    _createClass(Cart, null, [
        {
            key: "set_step2_action",
            value: function set_step2_action(action) {
                $("#catalogo-cart-button-to-step-2").attr(
                    "data-action",
                    action,
                );
            },
        },
        {
            key: "go_to_step2_action",
            value: function go_to_step2_action(action) {
                if (action == "new_address") UI.show_address_form("add", true);
                if (action == "select_address") UI.show_cart_confirmation();
            },
        },
        {
            key: "product_card",
            value: function product_card(product) {
                var first_image = product.image.split(",")[0];
                var separator = first_image.lastIndexOf(".");
                var image = first_image.substr(0, separator).concat("_thumb");
                var extension = first_image.substr(separator);
                var data_attrs = 'data-desc="'
                    .concat(product.descripcion, '" data-categoria="')
                    .concat(product.category, '" data-image="')
                    .concat(product.image, '" data-name="')
                    .concat(product.name, '" data-id="')
                    .concat(product.id, '" data-type="')
                    .concat(product.type, '" data-unidad="')
                    .concat(product.unidad, '"');
                return '<div class="catalogo-content__order-products__item" data-id="'
                    .concat(
                        product.id,
                        '">\n                        <div class="catalogo-content__order-products__item-content">\n                            <div class="catalogo-content__order-products__item-image-container lb-button" ',
                    )
                    .concat(
                        data_attrs,
                        '>\n                                <img src="/assets/img/catalogo/',
                    )
                    .concat(product.id, "/")
                    .concat(image)
                    .concat(
                        extension,
                        '" alt="Grupo Cr\xEDo" class="catalogo-content__order-products__item-image">\n                            </div>\n                            <div class="catalogo-content__order-products__item-info">\n                                <div class="catalogo-content__order-products__item-top">\n                                    <p class="catalogo-content__order-products__item-title lb-button" ',
                    )
                    .concat(data_attrs, ">")
                    .concat(
                        product.name,
                        '</p>\n                                    <div class="catalogo-content__order-products__item-remove cursor-pointer" data-id="',
                    )
                    .concat(
                        product.id,
                        '">\n                                        <span class="icon icon-remove-gray"></span>    \n                                    </div>\n                                </div>\n                                <div class="catalogo-content__order-products__item-bottom">\n                                    <p class="catalogo-content__order-products__item-bottom-text">',
                    )
                    .concat(
                        product.unidad,
                        '</p>\n                                    <div class="catalogo-content__order-products__item-controls">\n                                        <div class="catalogo-content__order-products__item-control cursor-pointer" data-action="minus" data-id="',
                    )
                    .concat(
                        product.id,
                        '">\n                                            <span class="icon icon-minus"></span>\n                                        </div>\n                                        <input class="catalogo-content__order-products__item-controls-input" type="number" name="qty" id="product-',
                    )
                    .concat(product.id, '-qty" value="')
                    .concat(
                        product.cantidad,
                        '">\n                                        <div class="catalogo-content__order-products__item-control cursor-pointer" data-action="plus" data-id="',
                    )
                    .concat(
                        product.id,
                        '">\n                                            <span class=" icon icon-plus"></span>\n                                        </div>\n                                    </div>\n                                </div>\n                            </div>\n                        </div>\n                        <hr class="catalogo-content__order-divisor extra-big">\n                    </div>',
                    );
            },
        },
        {
            key: "update_qty",
            value: function update_qty(elem, action) {
                var input = elem.siblings("input");
                var value = parseInt(input.val());
                var new_value;
                console.log(elem);
                if (action == "plus") {
                    new_value = value += 1;
                    value = new_value;
                    input.val(new_value);
                }
                if (action == "minus") {
                    if (value > 1) {
                        console.log(value);
                        new_value = value -= 1;
                        value = new_value;
                        input.val(new_value);
                    }
                }
                if (elem.data("on-cart") == 1) {
                    $.ajax({
                        type: "POST",
                        url: "/api/update-producto",
                        data: { id: elem.data("id"), qty: value },
                        success: function success(response) {
                            input
                                .add(
                                    $(
                                        '.catalogo-content__order-products__item[data-id="' +
                                        elem.data("id") +
                                        '"]',
                                    ).find("input"),
                                )
                                .val(value);
                        },
                    });
                } else {
                    if (value >= 2) {
                        console.log(value);
                        input.val(new_value);
                    }
                }
            },
        },
        {
            key: "add_product",
            value: function add_product(product) {
                var qty =
                    arguments.length > 1 && arguments[1] !== undefined
                        ? arguments[1]
                        : false;
                console.log("product", product);
                var _this = this;
                var data = {
                    id: product.data("id"),
                    name: product.data("name"),
                    image: product.data("image"),
                    descripcion: product.data("desc"),
                    category: product.data("categoria"),
                    type: product.data("type"),
                    unidad: product.data("unidad"),
                    cantidad: qty ? qty : 1,
                };
                var product_card = _this.product_card(data);
                var elems_to_hide = _this.ui.empty_section
                    .add(_this.ui.success_message)
                    .add(_this.ui.step2)
                    .add($(".catalogo-content__order-user__content-item"));
                var elems_to_show = _this.ui.form
                    .add(_this.ui.step1)
                    .add(_this.ui.section)
                    .add($("#catalogo-cart-button-to-step-2"));
                $.ajax({
                    type: "POST",
                    url: "/api/anadir-producto",
                    data: data,
                    success: function success(response) {
                        $('.catalogo-product[data-id="' + data.id + '"]')
                            .find(".button")
                            .addClass("disabled")
                            .text("Agregado");
                        if (util.isEmpty($("#catalogo-cart-select-address"))) {
                            elems_to_hide.add(_this.ui.button_to_confirm);
                            _this.set_step2_action("new_address");
                        } else {
                            _this.set_step2_action("select_address");
                        }
                        hide(elems_to_hide);
                        show(elems_to_show);
                        $(
                            ".catalogo-toolbar__item.user-data, .catalogo-content__order-user__profile-header__info-location",
                        ).removeClass("active");
                        $('[data-user="catalogo-cart"]').addClass("active");
                        _this.ui.prods_container.prepend(product_card);
                        UI.$.sidebar_container.scrollTop(
                            $("#catalogo-cart").position().top,
                        );
                        if ($(window)[0].innerWidth <= 768) {
                            UI.$.menu_dropdown.removeClass("show");
                            UI.show_sidebar();
                        }
                        _this.ui.qty_controls = $(
                            ".catalogo-content__order-products__item-control",
                        );
                        _this.ui.button_remove_prod = $(
                            ".catalogo-content__order-products__item-remove",
                        );
                        UI.$.lb_button = $(".lb-button");
                        $(".catalogo-content__order-products__item-control")
                            .off("click")
                            .click(function () {
                                var $this = $(this);
                                var action = $this.data("action");
                                _this.update_qty($this, action);
                            });
                        _this.ui.button_remove_prod
                            .off("click")
                            .click(function () {
                                _this.delete_product($(this));
                            });
                        UI.$.lb_button.off("click").click(function () {
                            var product_data = $(this).data();
                            UI.open_lightbox(product_data);
                        });
                    },
                })
                    .always(function () {
                        product.find(".button").addClass("disabled");
                    })
                    .fail(function () {
                        product.find(".button").removeClass("disabled");
                    });
            },
        },
        {
            key: "delete_product",
            value: function delete_product(button) {
                var id = button.data("id");
                var _this = this;
                $.ajax({
                    type: "POST",
                    url: "/api/eliminar-producto",
                    data: { id: id },
                    success: function success(response) {
                        button
                            .parentsUntil(
                                ".catalogo-content__order-products__item",
                            )
                            .parent()
                            .remove();
                        $('.catalogo-product[data-id="' + id + '"]')
                            .find(".button")
                            .removeClass("disabled")
                            .text("Agregar a carrito");
                        if (
                            $(".catalogo-content__order-products__item")
                                .length < 1
                        ) {
                            hide(_this.ui.form);
                            show(_this.ui.empty_section);
                        }
                    },
                });
            },
        },
        {
            key: "order_card",
            value: function order_card(order) {
                return '<div class="catalogo-content__order-user__content-info">\n                        <div class="catalogo-content__order-user__content-info__body catalogo-content__order-user__content-info__container">\n                            <p class="catalogo-content__order-user__content-info__title">Pedido #'
                    .concat(
                        order.codigo,
                        '</p>\n                            <p class="catalogo-content__order-user__content-info__subtitle">Enviar a: ',
                    )
                    .concat(
                        order.nombre_direccion,
                        '</p>\n                            <p class="catalogo-content__order-user__content-info__subtitle">Fecha: ',
                    )
                    .concat(
                        order.fecha,
                        '</p>\n                            <div class="catalogo-content__order-user__content-info__content">\n                                <p><span>Direcci\xF3n:</span> ',
                    )
                    .concat(
                        order.pedido_direccion,
                        "</p>\n                                <p><span>Contacto:</span> ",
                    )
                    .concat(
                        order.nombre_contacto,
                        "</p>\n                                <p><span>Tel\xE9fono:</span> ",
                    )
                    .concat(
                        order.tel_contacto,
                        "</p>\n                                <p><span>Status:</span> Pendiente</p>\n                            </div>\n                        </div>\n                    </div>",
                    );
            },
        },
        {
            key: "send_order",
            value: function send_order(elem) {
                var _this = this;
                $.ajax({
                    type: "POST",
                    url: "/api/ordenar-pedido",
                    data: {
                        id_address: $("#catalogo-cart-select-address").val(),
                    },
                    success: function success(response) {
                        var Json = JSON.parse(response);
                        if (response) {
                            UI.close_confirm();
                            hide(
                                _this.ui.step1
                                    .add(_this.ui.step2)
                                    .add(_this.ui.confirm_header),
                            );
                            $("#orders-container").prepend(
                                _this.order_card(Json),
                            );
                            $(
                                ".catalogo-content__order-products__item",
                            ).remove();
                            $(".catalogo-product__text--button-container")
                                .find(".button")
                                .removeClass("disabled")
                                .text("Agregar a carrito");
                            show(_this.ui.success_message);
                        }
                    },
                });
            },
        },
    ]);
    return Cart;
})();
_defineProperty(Cart, "ui", {
    section: $("#catalogo-cart"),
    empty_section: $("#catalogo-cart-empty-section"),
    form: $("#catalogo-cart-form"),
    step1: $("#catalogo-cart-step-1"),
    step2: $("#catalogo-cart-step-2"),
    button_to_step2: $("#catalogo-cart-button-to-step-2"),
    button_to_confirm: $("#catalogo-cart-button-to-confirm"),
    confirm_header: $("#catalogo-cart-confirm-header"),
    button_submit: $("#catalogo-cart-button-send"),
    prods_container: $(".catalogo-content__order-products"),
    qty_controls: $(".catalogo-content__order-products__item-control"),
    button_remove_prod: $(".catalogo-content__order-products__item-remove"),
    select_address: $("#catalogo-cart-select-address"),
    success_message: $("#catalogo-cart-form-success"),
});

("use strict");
function _classCallCheck(instance, Constructor) {
    if (!(instance instanceof Constructor)) {
        throw new TypeError("Cannot call a class as a function");
    }
}
function _defineProperties(target, props) {
    for (var i = 0; i < props.length; i++) {
        var descriptor = props[i];
        descriptor.enumerable = descriptor.enumerable || false;
        descriptor.configurable = true;
        if ("value" in descriptor) descriptor.writable = true;
        Object.defineProperty(target, descriptor.key, descriptor);
    }
}
function _createClass(Constructor, protoProps, staticProps) {
    if (protoProps) _defineProperties(Constructor.prototype, protoProps);
    if (staticProps) _defineProperties(Constructor, staticProps);
    return Constructor;
}
function _defineProperty(obj, key, value) {
    if (key in obj) {
        Object.defineProperty(obj, key, {
            value: value,
            enumerable: true,
            configurable: true,
            writable: true,
        });
    } else {
        obj[key] = value;
    }
    return obj;
}
var UI = (function () {
    function UI() {
        _classCallCheck(this, UI);
    }
    _createClass(UI, null, [
        {
            key: "show_sidebar",
            value: function show_sidebar() {
                if (windowWidth <= 768) {
                    $("body").addClass("no-scroll show-overlay");
                    $("#catalogo-order").addClass("open");
                    $(".catalogo-product").addClass("no-touch");
                }
            },
        },
        {
            key: "hide_sidebar",
            value: function hide_sidebar() {
                $("body").removeClass("no-scroll show-overlay");
                $("#catalogo-order").removeClass("open");
                $(".catalogo-product").removeClass("no-touch");
            },
        },
        {
            key: "lock_added_prods",
            value: function lock_added_prods() {
                $(".catalogo-content__order-products__item").each(
                    function (i, e) {
                        var id = $(e).attr("data-id");
                        $('.catalogo-product[data-id="' + id + '"]')
                            .find(".button")
                            .addClass("disabled")
                            .text("Agregado");
                    },
                );
            },
        },
        {
            key: "filter_products",
            value: function filter_products(button, callback) {
                var _this = this;
                var filter = button.data("filter");
                _this.$.toolbar_btn.removeClass("active");
                button.addClass("active");
                $("html, body").animate(
                    {
                        scrollTop:
                            $(".catalogo-header").offset().top +
                            $(".catalogo-header").height(),
                    },
                    500,
                );
                _this.$.product.fadeOut(400, function () {
                    setTimeout(function () {
                        filter == "all"
                            ? _this.$.product.fadeIn()
                            : _this.$.product.filter("." + filter).fadeIn();
                        callback();
                    }, 500);
                });
            },
        },
        {
            key: "show_login",
            value: function show_login() {
                hide(
                    Account.ui.recover.section.add(Account.ui.register.section),
                );
                show(Account.ui.login.section);
                $("#form-login-email-input").focus();
            },
        },
        {
            key: "show_recover",
            value: function show_recover() {
                hide(Account.ui.login.section);
                show(Account.ui.recover.section);
                Account.ui.recover.input_mail.focus();
            },
        },
        {
            key: "show_recover_step1",
            value: function show_recover_step1() {
                hide(Account.ui.recover.step_2);
                show(Account.ui.recover.step_1);
            },
        },
        {
            key: "show_recover_step2",
            value: function show_recover_step2() {
                if (util.isEmail(Account.ui.recover.input_mail.val())) {
                    hide(Account.ui.recover.step_1);
                    Account.ui.recover.text_mail.text(
                        Account.ui.recover.input_mail.val(),
                    );
                    show(Account.ui.recover.step_2);
                } else {
                    show(Account.ui.recover.label_mail_error);
                    Account.ui.recover.input_mail.focus();
                }
            },
        },
        {
            key: "show_register",
            value: function show_register() {
                hide(Account.ui.login.section);
                show(Account.ui.register.section);
                this.$.sidebar_container.scrollTop(0);
                $("#form-register-name-input").focus();
            },
        },
        {
            key: "show_profile",
            value: function show_profile() {
                hide(Account.ui.user_content_item);
                show($("#profile-edit"));
            },
        },
        {
            key: "user_toolbar_click",
            value: function user_toolbar_click(elem) {
                var data = elem.data("user");
                Account.ui.user_toolbar_item.removeClass("active");
                hide(Account.ui.user_content_item);
                show($("#" + data));
                elem.addClass("active");
            },
        },
        {
            key: "show_orders",
            value: function show_orders() {
                hide(Account.ui.user_content_item);
                Account.ui.user_toolbar_item.removeClass("active");
                $('[data-user="profile-orders"]').addClass("active");
                show($("#profile-orders"));
            },
        },
        {
            key: "show_addresses",
            value: function show_addresses() {
                hide(Account.ui.user_content_item);
                show(Account.ui.address.section);
            },
        },
        {
            key: "show_address_form",
            value: function show_address_form(action, return_to_cart) {
                var id =
                    arguments.length > 2 && arguments[2] !== undefined
                        ? arguments[2]
                        : false;
                hide(Account.ui.user_content_item);
                Account.ui.address.button_submit.attr("data-action", action);
                if (return_to_cart) {
                    $("#form-address-data-button").data("return-to", "cart");
                }
                if (action == "edit") {
                    Account.get_address(id);
                    hide(
                        Account.ui.address.section_header.add(
                            Account.ui.address.section_header_new,
                        ),
                    );
                    Account.ui.address.button_submit.attr("data-id", id);
                    $("#form-address-data-estado").change(function (e) {
                        e.preventDefault();
                        $(this).val() == "otro"
                            ? show($("#otro-edo"))
                            : hide($("#otro-edo"));
                    });
                    setTimeout(function () {
                        $("#form-address-data-estado").attr("data-edo") ==
                            "otro"
                            ? show($("#otro-edo"))
                            : hide($("#otro-edo"));
                    }, 100);
                    show(Account.ui.address.section_header_edit);
                }
                if (action == "add") {
                    hide(
                        Account.ui.address.section_header.add(
                            Account.ui.address.section_header_edit,
                        ),
                    );
                    show(Account.ui.address.section_header_new);
                    UI.clean_address_form();
                    hide($("#otro-edo"));
                    $("#form-address-data-estado").attr("data-edo", "");
                    $("#form-address-data-estado").change(function (e) {
                        e.preventDefault();
                        $(this).val() == "otro"
                            ? show($("#otro-edo"))
                            : hide($("#otro-edo"));
                    });
                    Account.ui.address.button_submit
                        .attr("data-action", action)
                        .removeAttr("data-id")
                        .text("Agregar direcci\xF3n");
                }
                show(Account.ui.address.edit_section);
                Account.ui.address.buttons_new_edit
                    .off("click")
                    .click(function () {
                        var action = $(this).data("action");
                        var id = $(this).data("id");
                        UI.show_address_form(action, false, id);
                    });
            },
        },
        {
            key: "clean_address_form",
            value: function clean_address_form() {
                Account.ui.address.button_submit.removeAttr("data-id");
                Account.ui.address.form
                    .trigger("reset")
                    .find("label.error")
                    .fadeOut();
            },
        },
        {
            key: "address_builder",
            value: function address_builder(address) {
                console.log("address", address);
                var estado = address.estado,
                    cp = address.cp,
                    ciudad = address.ciudad,
                    colonia = address.colonia,
                    direccion = address.direccion,
                    num_ext = address.num_ext,
                    num_int = address.num_int;
                var _int =
                    num_int == "" ? "".concat(num_int) : ", ".concat(num_int);
                var full_address = ""
                    .concat(direccion, ", ")
                    .concat(num_ext, " ")
                    .concat(_int, ", ")
                    .concat(colonia, ", ")
                    .concat(ciudad, ", ")
                    .concat(estado, ", C.P. ")
                    .concat(cp);
                return full_address;
            },
        },
        {
            key: "show_cart",
            value: function show_cart() {
                hide($(".catalogo-content__order-user__content-item"));
                hide(Cart.ui.success_message);
                show(Cart.ui.section);
                if ($(".catalogo-content__order-products__item").length <= 0) {
                    show(Cart.ui.empty_section);
                } else {
                    show(Cart.ui.step1);
                }
                Account.ui.user_toolbar_item.removeClass("active");
                $('[data-user="catalogo-cart"]').addClass("active");
                show(Cart.ui.section);
            },
        },
        {
            key: "show_cart_step_1",
            value: function show_cart_step_1() {
                hide(Cart.ui.empty_section);
                show(Cart.ui.step1);
            },
        },
        {
            key: "show_cart_step_2",
            value: function show_cart_step_2() {
                hide(Cart.ui.step1);
                show(Cart.ui.step2);
            },
        },
        {
            key: "show_cart_confirmation",
            value: function show_cart_confirmation() {
                hide(
                    $("#catalogo-cart-button-to-step-2").add(
                        Cart.ui.button_to_confirm,
                    ),
                );
                show(
                    Cart.ui.step1
                        .add(Cart.ui.step2)
                        .add(Cart.ui.confirm_header)
                        .add($("#catalogo-cart-button-to-confirm")),
                );
            },
        },
        {
            key: "open_lightbox",
            value: function open_lightbox(data) {
                if (lb_last_id == null || lb_last_id !== data.id) {
                    this.lb_set_data(data);
                    lb_last_id = data.id;
                }
                this.lb_set_qty(data);
                this.hide_sidebar();
                $("html, body").addClass("no-scroll");
                this.$.lb.addClass("open");
                lb_swiper.update();
                lb_swiper_thumbs.update();
                this.$.lb_button_add.removeData();
                this.$.qty_controls.removeData();
            },
        },
        {
            key: "close_lightbox",
            value: function close_lightbox() {
                $(".lb").removeClass("open");
                $("html, body").removeClass("no-scroll");
            },
        },
        {
            key: "lb_set_data",
            value: function lb_set_data(data) {
                var _this = this;
                var icon = $(".icon.categoria");
                console.log(data);
                data.categoria == "huevo"
                    ? icon.removeClass("icon-pollo-pieza").addClass("icon-egg")
                    : icon.addClass("icon-pollo-pieza").removeClass("icon-egg");
                this.$.lb_title.text(data.name);
                this.$.lb_desc.text(data.desc);
                this.$.lb_label
                    .text(data.type)
                    .parent()
                    .removeClass("fresco congelado")
                    .addClass(data.type.toLowerCase());
                this.$.lb_peso_pieza.text(data.pesoPieza);
                this.$.lb_peso_caja.text(data.pesoCaja);
                this.$.lb_unidad.text(data.unidad);
                var temps = ""
                    .concat(data.temperatura)
                    .concat(data.temperaturaTransp);
                if (temps == "") {
                    $(".lb__footer").addClass("hide");
                } else {
                    $(".lb__footer").removeClass("hide");
                    if (data.temperatura != "") {
                        show(_this.$.lb_temperatura.parent());
                        _this.$.lb_temperatura.text(data.temperatura);
                    } else {
                        hide(_this.$.lb_temperatura.parent());
                    }
                    if (data.temperaturaTransp != "") {
                        show(_this.$.lb_temperatura_transp.parent());
                        _this.$.lb_temperatura_transp.text(
                            data.temperaturaTransp,
                        );
                    } else {
                        hide(_this.$.lb_temperatura_transp.parent());
                    }
                }
                this.lb_set_swiper_images(data);
                this.lb_set_buttons_attrs(data);
            },
        },
        {
            key: "lb_set_swiper_images",
            value: function lb_set_swiper_images(data) {
                lb_swiper.removeAllSlides();
                lb_swiper_thumbs.removeAllSlides();
                var images = data.image.split(",");
                for (var i = 0; i < images.length; i++) {
                    var slide = this.lb_slide_card(data.id, images[i]);
                    lb_swiper.appendSlide(slide);
                    lb_swiper_thumbs.appendSlide(slide);
                }
            },
        },
        {
            key: "lb_set_qty",
            value: function lb_set_qty(data) {
                var prod_on_cart = $(
                    ".catalogo-content__order-products__item",
                ).filter(function () {
                    return $(this).data("id") == data.id;
                });
                if (prod_on_cart.length > 0) {
                    var current_qty = prod_on_cart.find("input").val();
                    this.$.lb.find("input").val(current_qty);
                    this.$.lb
                        .find(".catalogo-content__order-products__item-control")
                        .attr("data-on-cart", 1);
                    hide(this.$.lb_button_add);
                    show(this.$.lb_button_update);
                } else {
                    this.$.lb.find("input").val("1");
                    this.$.lb
                        .find(".catalogo-content__order-products__item-control")
                        .attr("data-on-cart", 0);
                    show(this.$.lb_button_add);
                    hide(this.$.lb_button_update);
                }
            },
        },
        {
            key: "lb_set_buttons_attrs",
            value: function lb_set_buttons_attrs(data) {
                this.$.lb
                    .find(".lb-button-add")
                    .attr({
                        "data-id": data.id,
                        "data-type": data.type,
                        "data-desc": data.desc,
                        "data-categoria": data.categoria,
                        "data-image": data.image,
                        "data-name": data.name,
                        "data-unidad": data.unidad,
                    });
                this.$.qty_controls.attr("data-id", data.id);
            },
        },
        {
            key: "lb_slide_card",
            value: function lb_slide_card(id_prod, image_src) {
                var src = image_src.startsWith('/storage') ? image_src : '/assets/img/catalogo/' + id_prod + '/' + image_src;
                return '<div class="swiper-slide"><img src="'.concat(src, '" ></div>');
            },
        },
        {
            key: "open_tutorial",
            value: function open_tutorial() {
                $("html, body").addClass("no-scroll");
                UI.$.tutorial_lb.addClass("open");
            },
        },
        {
            key: "close_tutorial",
            value: function close_tutorial() {
                UI.$.tutorial_lb.removeClass("open");
                $("html, body").removeClass("no-scroll");
            },
        },
        {
            key: "open_confirm",
            value: function open_confirm() {
                $("html, body").addClass("no-scroll");
                $(".confirm__products").html("");
                $(".catalogo-content__order-products")
                    .clone()
                    .appendTo(".confirm__products");
                var address_id = $("#catalogo-cart-select-address")
                    .find("option:selected")
                    .val();
                $.ajax({
                    type: "post",
                    url: "/api/obtener-direccion",
                    data: { id: address_id },
                    success: function success(response) {
                        var json = JSON.parse(response);
                        $(".confirm__address").text(UI.address_builder(json));
                    },
                });
                $("#confirm").addClass("open");
            },
        },
        {
            key: "close_confirm",
            value: function close_confirm() {
                $("#confirm").removeClass("open");
                $("html, body").removeClass("no-scroll");
            },
        },
    ]);
    return UI;
})();
_defineProperty(UI, "$", {
    section: $("section.catalogo"),
    toolbar: $("#catalogo-toolbar"),
    toolbar_btn: $(".catalogo-toolbar__item.filter"),
    content: $("#catalogo-content"),
    order: $(".catalogo-content__order"),
    sidebar_container: $(".sidebar__container"),
    menu_dropdown_button: $("#dropdown-button"),
    menu_dropdown: $(".dropdown-menu"),
    menu_pedido_button: $(".pedido-button-js"),
    product: $(".catalogo-product"),
    lb: $(".lb#detalle-prod"),
    lb_content: $(".lb__content"),
    lb_inner: $(".lb__inner"),
    lb_button: $(".lb-button"),
    lb_button_add: $(".lb-button-add"),
    lb_button_update: $(".lb-button-update"),
    lb_title: $("#detalle-prod").find(".lb__title"),
    lb_desc: $("#detalle-prod").find(".lb__description"),
    lb_peso_pieza: $(".lb__peso-pieza"),
    lb_peso_caja: $(".lb__peso-caja"),
    lb_unidad: $(".lb__unidad"),
    lb_temperatura: $(".lb__temperatura"),
    lb_temperatura_transp: $(".lb__temperatura-transp"),
    lb_label: $(".lb__label"),
    lb_swiper: $(".lb__swiper"),
    qty_controls: $(".lb").find(
        ".catalogo-content__order-products__item-control",
    ),
    lb_close_btns: $(".lb__close-btn"),
    tutorial_btn: $(".tutorial__btn"),
    tutorial_lb: $("#tutorial"),
});

("use strict");
var lb_last_id = null;
var lb_swiper_thumbs = new Swiper(".lb__swiper--thumbs .swiper-container", {
    slidesPerView: 5,
    spaceBetween: 10,
    clickable: true,
    allowSlideNext: false,
    allowSlidePrev: false,
    allowTouchMove: false,
});
var lb_swiper = new Swiper(".lb__swiper .swiper-container", {
    slidesPerView: 1,
    thumbs: { swiper: lb_swiper_thumbs },
});
var tutorial_swiper = new Swiper("#tutorial-swiper", {
    slidesPerView: 1,
    pagination: { el: "#tutorial .swiper-pagination", clickable: true },
    navigation: {
        nextEl: "#tutorial .swiper-button-next",
        prevEl: "#tutorial .swiper-button-prev",
    },
    breakpoints: { 480: { autoHeight: true } },
});
var catalogo = (function () {
    var SM = { controller: false, elems: { order: $("#catalogo-order") } };
    return {
        initSM: function initSM() {
            SM.controller = new ScrollMagic.Controller();
            if (windowWidth > 768) {
                new ScrollMagic.Scene({
                    duration: UI.$.content.outerHeight() - windowHeight,
                    triggerElement: "#catalogo-content",
                    triggerHook: "onLeave",
                })
                    .setPin("#catalogo-order", { pushFollowers: false })
                    .addTo(SM.controller);
            }
        },
        cleanSM: function cleanSM() {
            SM.controller = SM.controller.destroy(true);
            for (var elem in SM.elems) {
                if (SM.elems.hasOwnProperty(elem)) {
                    var $element = SM.elems[elem];
                    $element.removeAttr("style");
                }
            }
        },
        intro: function intro() {
            var swiper = new Swiper("#catalogo-swiper", {
                slidesPerView: 1,
                loop: true,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });
        },
        toolbar_filters: function toolbar_filters() {
            var _this = this;
            UI.$.toolbar_btn.click(function () {
                UI.filter_products($(this), function () {
                    _this.cleanSM();
                    _this.initSM();
                });
            });
            UI.$.menu_dropdown_button.click(function () {
                $(this).find(".dropdown-menu").toggleClass("show");
            });
            UI.$.menu_pedido_button.click(function () {
                UI.$.menu_dropdown.removeClass("show");
                $(this).hasClass("open")
                    ? UI.hide_sidebar()
                    : UI.show_sidebar();
            });
        },
        toolbar_user: function toolbar_user() {
            Account.ui.user_toolbar_item.click(function () {
                UI.user_toolbar_click($(this));
            });
        },
        login: function login() {
            Account.ui.login.button_to_recover.click(UI.show_recover);
            Account.ui.login.button_to_register.click(UI.show_register);
            Account.ui.login.form.validate(Account.login_validate);
        },
        recover: function recover() {
            Account.ui.recover.close_button
                .add(Account.ui.recover.button_to_login)
                .click(UI.show_login);
            Account.ui.recover.button_to_step_2.click(UI.show_recover_step2);
            Account.ui.recover.button_to_step_1.click(UI.show_recover_step1);
            Account.ui.recover.form.submit(function (e) {
                e.preventDefault();
                Account.recover_submit();
            });
        },
        register: function register() {
            Account.ui.register.close_button.click(UI.show_login);
            Account.ui.register.form.validate(Account.register_validate);
        },
        cart: function cart() {
            Account.ui.order.buttons_show.click(UI.show_cart);
            Cart.ui.button_to_step2.click(function () {
                var action = $("#catalogo-cart-button-to-step-2").attr(
                    "data-action",
                );
                Cart.go_to_step2_action(action);
            });
            $(".catalogo-content__order-products__item-control").click(
                function () {
                    var $this = $(this);
                    var action = $this.data("action");
                    Cart.update_qty($this, action);
                },
            );
            Cart.ui.button_remove_prod.click(function () {
                Cart.delete_product($(this));
            });
        },
        user_addresses: function user_addresses() {
            Account.ui.address.buttons_new_edit.click(function () {
                var action = $(this).data("action");
                var id = $(this).data("id");
                UI.show_address_form(action, false, id);
            });
            Account.ui.address.button_remove.click(function () {
                Account.delete_address($(this).attr("data-id"));
            });
            Account.ui.address.default_checkbox.on("change", function () {
                Account.set_default_address($(this));
            });
            Account.ui.address.button_close.click(function () {
                UI.show_addresses();
                UI.clean_address_form();
                Account.ui.user_toolbar_item.removeClass("active");
                $('[data-user="profile-addresses"]').addClass("active");
            });
            Account.ui.address.form.validate(Account.address_validate);
            $("#profile-edit-button-close").click(UI.show_cart);
        },
        user_orders: function user_orders() {
            Cart.ui.button_submit.click(function (e) {
                e.preventDefault();
                Cart.send_order();
            });
            $(".btn-profile-orders").click(function () {
                UI.show_orders();
            });
            Account.ui.order.button_hide_success.click(function () {
                hide(Cart.ui.success_message);
                show($("#catalogo-cart-empty-section"));
            });
        },
        lightbox: function lightbox() {
            UI.$.lb_button.click(function () {
                var product_data = $(this).data();
                UI.open_lightbox(product_data);
            });
            UI.$.lb_close_btns.click(function () {
                UI.close_lightbox();
            });
            UI.$.lb_button_add.click(function () {
                var qty = $(".lb").find("input").val();
                Cart.add_product($(this), qty);
                UI.close_lightbox();
            });
            $(".lb-button-update").click(function () {
                if ($(window)[0].innerWidth <= 768) {
                    UI.$.menu_dropdown.removeClass("show");
                    UI.show_sidebar();
                }
            });
        },
        tutorial: function tutorial() {
            UI.$.tutorial_btn.click(function () {
                $("#tutorial-swiper-next").hide();
                UI.hide_sidebar();
                tutorial_swiper.slideTo(0, 0);
                UI.open_tutorial();
            });
            var slides_length = tutorial_swiper.slides.length;
            tutorial_swiper.on("slideChange", function () {
                $("#tutorial-swiper-next").off("click");
                var active_index = this.activeIndex + 1;
                active_index == slides_length
                    ? $("#tutorial-swiper-next").show().click(UI.close_tutorial)
                    : $("#tutorial-swiper-next").hide();
            });
            $("#tutorial-swiper-next").click(function () {
                tutorial_swiper.slideNext();
            });
        },
        confirm: function confirm() {
            $("#catalogo-cart-button-to-confirm").click(UI.open_confirm);
            $("#confirm-button-close").click(UI.close_confirm);
        },
        resize: function resize() {
            this.cleanSM();
            if (windowWidth > 768) {
                UI.hide_sidebar();
            }
            this.initSM();
        },
        on_doc_ready: function on_doc_ready() {
            bodyOverlay.click(UI.hide_sidebar);
            UI.lock_added_prods();
            this.intro();
        },
        on_window_loaded: function on_window_loaded() {
            this.initSM();
            this.toolbar_filters();
            this.toolbar_user();
            this.login();
            this.recover();
            this.register();
            this.cart();
            this.user_addresses();
            this.user_orders();
            this.lightbox();
            this.tutorial();
            this.confirm();
            if ($(".form__error, .first-time-logged").length) {
                UI.show_sidebar();
            }
            var myElement = document.getElementById("catalogo-order");
            var mc = new Hammer(myElement);
            mc.on("panright", function (ev) {
                UI.hide_sidebar();
            });
        },
    };
})();
$(document).ready(function () {
    catalogo.on_doc_ready();
});
$(window).on("load", function () {
    catalogo.on_window_loaded();
});
$(window).resize(function () {
    catalogo.resize();
});
