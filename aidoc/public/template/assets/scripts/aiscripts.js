var AIdocApp = (function (e, t) {
    "use strict";
    var s = { AppInfo: { name: "AIdocApp", version: "1.0", author: "MyBizCMS" }, Package: { name: "AIdoc", version: "1.1.0" } };
    return (
        (s.docReady = function (e) {
            document.addEventListener("DOMContentLoaded", e, !1);
        }),
        (s.winLoad = function (e) {
            window.addEventListener("load", e, !1);
        }),
        (s.onResize = function (e, t) {
            (t = void 0 === t ? window : t).addEventListener("resize", e);
        }),
        s
    );
})(window, document);
AIdocApp = (function (e) {
    "use strict";
    return (
        (e.BS = {}),
        (e.Addons = {}),
        (e.Custom = {}),
        (e.Toggle = {}),
        (e.body = document.querySelector("body")),
        (e.Win = { height: window.innerHeight, width: window.innerWidth }),
        (e.Break = { mb: 420, sm: 576, md: 768, lg: 992, xl: 1200, xxl: 1400, any: 1 / 0 }),
        (e.State = {
            isRTL: !(!e.body.classList.contains("has-rtl") && "rtl" !== e.body.getAttribute("dir")),
            isTouch: "ontouchstart" in document.documentElement,
            isMobile: !!navigator.userAgent.match(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Windows Phone|/i),
            asMobile: e.Win.width < e.Break.md,
        }),
        (e.StateUpdate = function () {
            (e.Win = { height: window.innerHeight, width: window.innerWidth }), (e.State.asMobile = e.Win.width < e.Break.md);
        }),
        (e.SlideUp = function (e, t = 500) {
            (e.style.transitionProperty = "height, margin, padding"),
                (e.style.transitionDuration = t + "ms"),
                (e.style.boxSizing = "border-box"),
                (e.style.height = e.offsetHeight + "px"),
                e.offsetHeight,
                (e.style.overflow = "hidden"),
                (e.style.height = 0),
                (e.style.paddingTop = 0),
                (e.style.paddingBottom = 0),
                (e.style.marginTop = 0),
                (e.style.marginBottom = 0),
                window.setTimeout(() => {
                    (e.style.display = "none"),
                        e.style.removeProperty("height"),
                        e.style.removeProperty("padding-top"),
                        e.style.removeProperty("padding-bottom"),
                        e.style.removeProperty("margin-top"),
                        e.style.removeProperty("margin-bottom"),
                        e.style.removeProperty("overflow"),
                        e.style.removeProperty("transition-duration"),
                        e.style.removeProperty("transition-property");
                }, t);
        }),
        (e.SlideDown = function (e, t = 500) {
            e.style.removeProperty("display");
            let s = window.getComputedStyle(e).display;
            "none" === s && (s = "block"), (e.style.display = s);
            let i = e.offsetHeight;
            (e.style.overflow = "hidden"),
                (e.style.height = 0),
                (e.style.paddingTop = 0),
                (e.style.paddingBottom = 0),
                (e.style.marginTop = 0),
                (e.style.marginBottom = 0),
                e.offsetHeight,
                (e.style.boxSizing = "border-box"),
                (e.style.transitionProperty = "height, margin, padding"),
                (e.style.transitionDuration = t + "ms"),
                (e.style.height = i + "px"),
                e.style.removeProperty("padding-top"),
                e.style.removeProperty("padding-bottom"),
                e.style.removeProperty("margin-top"),
                e.style.removeProperty("margin-bottom"),
                window.setTimeout(() => {
                    e.style.removeProperty("height"), e.style.removeProperty("overflow"), e.style.removeProperty("transition-duration"), e.style.removeProperty("transition-property");
                }, t);
        }),
        (e.SlideToggle = function (t, s = 500) {
            return "none" === window.getComputedStyle(t).display ? e.SlideDown(t, s) : e.SlideUp(t, s);
        }),
        (e.getParents = function (e, t, s) {
            let i = void 0 === t ? document : document.querySelector(t);
            for (var n = [], r = e.parentNode; r !== i; ) {
                var a = r;
                (void 0 === s || a.classList.contains(s)) && n.push(a), (r = a.parentNode);
            }
            return n;
        }),
        (e.extendObject = function (e, t) {
            return (
                Object.keys(t).forEach(function (s) {
                    e[s] = t[s];
                }),
                e
            );
        }),
        e.onResize(e.StateUpdate),
        e
    );
})(AIdocApp);

!function (e) {
    "use strict";
    let t = {
        classes: {
            main: "ai-menu",
            item: "ai-menu-item",
            link: "ai-menu-link",
            toggle: "ai-menu-toggle",
            dropdown: "ai-menu-dropdown",
            dropdownparent: "has-dropdown",
            active: "active",
            current: "current-page"
        }
    };
    e.Dropdown = {
        load: function (e, t) {
            let s = e.parentElement;
            s.classList.contains(t) || s.classList.add(t)
        }, toggle: function (t, s) {
            let a = t.parentElement, n = t.nextElementSibling,
                o = n.children.length > 5 ? 400 + 10 * n.children.length : 400;
            a.classList.contains(s) ? (a.classList.remove(s), e.SlideUp(n, o)) : (a.classList.add(s), e.SlideDown(n, o))
        }, closeSiblings: function (t, s, a, n) {
            let o = t.parentElement, r = o.parentElement.children;
            Array.from(r).forEach(t => {
                if (t !== o && (t.classList.remove(s), t.classList.contains(a))) {
                    t.querySelectorAll("." + n).forEach(t => {
                        t.parentElement.classList.remove(s), e.SlideUp(t, 400)
                    })
                }
            })
        }
    }, e.Dropdown.header = function (s) {
        const a = document.querySelectorAll(s);
        let n = t.classes.active, o = t.classes.dropdownparent, r = t.classes.dropdown,
            l = e.body.dataset.menuCollapse ? e.Break[e.body.dataset.menuCollapse] : e.Break.lg;
        a.forEach(t => {
            e.Dropdown.load(t, o), t.addEventListener("click", (function (s) {
                s.preventDefault(), e.Win.width < l && (e.Dropdown.toggle(t, n), e.Dropdown.closeSiblings(t, n, o, r))
            }))
        })
    };
    let s = {
        root: "ai-header-main",
        base: "ai-header-menu",
        toggle: "header-menu-toggle",
        toggleActive: "active",
        active: "header-menu-active",
        overlay: "header-menu-overlay",
        body: "header-menu-shown"
    }, a = {main: e.body.dataset.menuCollapse ? e.Break[e.body.dataset.menuCollapse] : e.Break.lg};
    e.Navbar = {
        show: function (t, a) {
            t.forEach(e => {
                e.classList.add(s.toggleActive)
            }), a.classList.add(s.active), e.body.classList.add(s.body);
            let n = `<div class='${s.overlay}'></div>`;
            a.insertAdjacentHTML("beforebegin", n)
        }, hide: function (t, a) {
            t.forEach(e => {
                e.classList.remove(s.toggleActive)
            }), a.classList.remove(s.active), e.body.classList.remove(s.body);
            let n = document.querySelector("." + s.overlay);
            setTimeout(() => {
                n && n.remove()
            }, 400)
        }, mobile: function (t) {
            a.main < e.Win.width ? t.classList.remove("menu-mobile") : setTimeout(() => {
                t.classList.add("menu-mobile")
            }, 500)
        }, sticky: function (e) {
            let t = document.querySelectorAll(e);
            t.length > 0 && t.forEach(e => {
                let t = e.offsetTop;
                window.addEventListener("scroll", (function () {
                    window.scrollY > t ? e.classList.add("has-fixed") : e.classList.remove("has-fixed")
                }))
            })
        }, height: function (e) {
            let t = document.querySelectorAll(e);
            t.length > 0 && t.forEach(e => {
                document.querySelector("html").style.setProperty("--header-main-height", e.offsetHeight + "px")
            })
        }
    }, e.Navbar.init = function () {
        let t = document.querySelector("." + s.base), n = document.querySelectorAll("." + s.toggle);
        n.forEach(o => {
            e.Navbar.mobile(t), o.addEventListener("click", (function (o) {
                o.preventDefault(), a.main > e.Win.width && (t.classList.contains(s.active) ? e.Navbar.hide(n, t) : e.Navbar.show(n, t))
            })), window.addEventListener("resize", (function (s) {
                a.main < e.Win.width && e.Navbar.hide(n, t), e.Navbar.mobile(t)
            })), document.addEventListener("mouseup", (function (a) {
                null === a.target.closest("." + s.base) && e.Navbar.hide(n, t)
            }))
        }), e.Navbar.sticky(".ai-header ." + s.root), window.addEventListener("scroll", (function () {
            e.Navbar.height(".ai-header ." + s.root)
        })), window.addEventListener("resize", (function () {
            e.Navbar.height(".ai-header ." + s.root)
        }))
    }, e.CurrentLink = function (t, s, a, n, o, r) {
        let l = document.querySelectorAll(t), i = document.location.href,
            c = i.substring(0, -1 == i.indexOf("#") ? i.length : i.indexOf("#")),
            d = c.substring(0, -1 == c.indexOf("?") ? c.length : c.indexOf("?"));
        l.forEach((function (t) {
            var l = t.getAttribute("href");
            if (d.match(l)) {
                e.getParents(t, "." + n, s).forEach(e => {
                    e.classList.add(...o);
                    let t = e.querySelector("." + a);
                    null !== t && (t.style.display = "block")
                }), r && t.scrollIntoView({block: "end"})
            } else t.parentElement.classList.remove(...o)
        }))
    }, e.Addons.swiperCarousel = function (e) {
        let t = document.querySelectorAll(e);
        t.length > 0 && t.forEach(e => {
            let t = e.dataset.breakpoints ? JSON.parse(e.dataset.breakpoints) : null,
                s = !!e.dataset.autoplay && JSON.parse(e.dataset.autoplay),
                a = !!e.dataset.loop && JSON.parse(e.dataset.loop),
                n = !!e.dataset.centeredslides && JSON.parse(e.dataset.centeredslides),
                o = e.dataset.slidesperview ? e.dataset.slidesperview : 1,
                r = e.dataset.speed ? parseInt(e.dataset.speed) : 900,
                l = e.dataset.spaceBetween ? parseInt(e.dataset.spaceBetween) : 0,
                i = e.dataset.effect ? e.dataset.effect : "slide";
            console.log(t, s, a, n, o, r, l, i);
            new Swiper(e, {
                centeredSlides: n,
                slidesPerView: o,
                loop: a,
                speed: r,
                autoplay: s,
                spaceBetween: l,
                effect: i,
                pagination: {el: ".swiper-pagination", type: "bullets", clickable: !0},
                navigation: {prevEl: ".swiper-button-prev", nextEl: ".swiper-button-next", clickable: !0},
                breakpoints: t
            })
        })
    }, e.Addons.typed = function (e) {
        let t = document.querySelectorAll(e);
        t.length > 0 && t.forEach(e => {
            console.log();
            let t = JSON.parse("[" + e.dataset.strings + "]");
            new Typed(e, {strings: t, typeSpeed: 100, backSpeed: 0, backDelay: 1e3, startDelay: 0, loop: !0})
        })
    }, e.Addons.pristine = function (e, t) {
        let s = "form-control-wrap";
        return new Pristine(e, {
            classTo: s,
            errorClass: "form-error",
            successClass: "form-sucess",
            errorTextParent: s,
            errorTextTag: "span",
            errorTextClass: "form-error-message"
        }, t)
    }, e.Custom.submitForm = function (t) {
        let s = document.querySelectorAll(t);
        s && s.forEach(t => {
            const s = t.dataset.action;
            let a = e.Addons.pristine(t, !0);
            t.addEventListener("submit", (function (e) {
                e.preventDefault();
                let n = a.validate(), o = t.querySelector(".form-result");
                if (n) {
                    let e = new FormData(t);
                    const a = new XMLHttpRequest;
                    a.onreadystatechange = function () {
                        if (4 == this.readyState && 200 == this.status) {
                            let e = null;
                            try {
                                e = JSON.parse(a.responseText)
                            } catch (e) {
                            }
                            o.classList.add("form-result-show"), o.style.display = "block", e ? (o.innerHTML = e.message, "success" == e.result ? (o.classList.add("form-result-success"), o.classList.remove("form-result-error"), setTimeout((function () {
                                o.style.display = "none"
                            }), 8e3)) : (o.classList.add("form-result-error"), o.classList.remove("form-result-success"))) : (o.classList.remove("form-result-success"), o.classList.add("form-result-error"), o.innerHTML = "error")
                        }
                    }, a.open("POST", s, !0), a.send(e), t.reset()
                }
            }))
        })
    }, e.Custom.priceToggle = function (e) {
        let t = document.querySelectorAll(e);
        t && t.forEach(e => {
            e.addEventListener("click", (function () {
                let t = e.closest("." + e.dataset.parent), s = document.querySelectorAll("." + e.dataset.target);
                console.log(s), t.classList.contains("pricing-yearly") ? t.classList.remove("pricing-yearly") : t.classList.add("pricing-yearly"), s.forEach(e => {
                    e.classList.contains("show-yearly") ? e.classList.remove("show-yearly") : e.classList.add("show-yearly")
                })
            }))
        })
    }, e.Custom.showHidePassword = function (e) {
        let t = document.querySelectorAll(e);
        t && t.forEach(e => {
            e.addEventListener("click", (function (t) {
                t.preventDefault();
                let s = document.getElementById(e.getAttribute("href"));
                "password" == s.type ? (s.type = "text", e.classList.add("is-shown")) : (s.type = "password", e.classList.remove("is-shown"))
            }))
        })
    }, e.Custom.init = function () {
        e.Navbar.init(), e.Addons.swiperCarousel(".swiper-init"), e.Addons.typed(".type-init"), e.Custom.submitForm(".form-submit-init"), e.Custom.priceToggle(".pricing-toggle"), e.Custom.showHidePassword(".password-toggle"), e.Dropdown.header("." + t.classes.toggle), e.CurrentLink("." + t.classes.link, t.classes.item, t.classes.sub, t.classes.main, [t.classes.active, t.classes.current], !0)
    }, e.init = function () {
        e.winLoad(e.Custom.init)
    }, e.init()
}(AIdocApp);
try {
    function validateForm() {
        var name = document.forms["myForm"]["name"].value;
        var email = document.forms["myForm"]["email"].value;
        var subject = document.forms["myForm"]["subject"].value;
        var comments = document.forms["myForm"]["comments"].value;
        document.getElementById("error-msg").style.opacity = 0;
        document.getElementById('error-msg').innerHTML = "";
        if (name == "" || name == null) {
            document.getElementById('error-msg').innerHTML = "<div class='alert alert-warning error_message'>*Please enter a Name*</div>";
            fadeIn();
            return false;
        }
        if (email == "" || email == null) {
            document.getElementById('error-msg').innerHTML = "<div class='alert alert-warning error_message'>*Please enter a Email*</div>";
            fadeIn();
            return false;
        }
        if (subject == "" || subject == null) {
            document.getElementById('error-msg').innerHTML = "<div class='alert alert-warning error_message'>*Please enter a Subject*</div>";
            fadeIn();
            return false;
        }
        if (comments == "" || comments == null) {
            document.getElementById('error-msg').innerHTML = "<div class='alert alert-warning error_message'>*Please enter a Commentss*</div>";
            fadeIn();
            return false;
        }
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("simple-msg").innerHTML = this.responseText;
                document.forms["myForm"]["name"].value = "";
                document.forms["myForm"]["email"].value = "";
                document.forms["myForm"]["subject"].value = "";
                document.forms["myForm"]["comments"].value = "";
            }
        };
        xhttp.open("POST", "users/contact_us", true);
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhttp.send("name=" + name + "&email=" + email + "&subject=" + subject + "&comments=" + comments);
        return false;
    }

    function fadeIn() {
        var fade = document.getElementById("error-msg");
        var opacity = 0;
        var intervalID = setInterval(function () {
            if (opacity < 1) {
                opacity = opacity + 0.5
                fade.style.opacity = opacity;
            } else {
                clearInterval(intervalID);
            }
        }, 200);
    }
} catch (err) {

}
