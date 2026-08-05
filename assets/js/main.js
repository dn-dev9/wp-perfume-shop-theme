/* ============================================================
   PERFUME SHOP — MAIN JS
   ============================================================ */

document.addEventListener("DOMContentLoaded", function () {
    // ─── MOBILE NAV TOGGLE ────────────────────────────────────
    const navToggle = document.getElementById("nav-toggle");
    const mobileNav = document.getElementById("mobile-nav");

    if (navToggle && mobileNav) {
        navToggle.addEventListener("click", function () {
            const isOpen = mobileNav.classList.toggle("open");
            navToggle.setAttribute("aria-expanded", isOpen);
            mobileNav.setAttribute("aria-hidden", !isOpen);
        });
    }

    // ─── CART DRAWER ────────────────────────────────────────────
    const cartToggle = document.getElementById("cart-toggle");
    const cartDrawer = document.getElementById("cart-drawer");
    const cartDrawerClose = document.getElementById("cart-drawer-close");
    const cartDrawerOverlay = document.getElementById("cart-drawer-overlay");

    function openCartDrawer() {
        if (!cartDrawer) return;
        cartDrawer.classList.add("open");
        cartDrawer.setAttribute("aria-hidden", "false");
        document.body.classList.add("cart-drawer-open");
        if (cartToggle) cartToggle.setAttribute("aria-expanded", "true");
    }

    function closeCartDrawer() {
        if (!cartDrawer) return;
        cartDrawer.classList.remove("open");
        cartDrawer.setAttribute("aria-hidden", "true");
        document.body.classList.remove("cart-drawer-open");
        if (cartToggle) cartToggle.setAttribute("aria-expanded", "false");
    }

    if (cartToggle && cartDrawer) {
        cartToggle.addEventListener("click", function (e) {
            e.preventDefault();
            openCartDrawer();
        });
    }
    if (cartDrawerClose) cartDrawerClose.addEventListener("click", closeCartDrawer);
    if (cartDrawerOverlay) cartDrawerOverlay.addEventListener("click", closeCartDrawer);
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") closeCartDrawer();
    });

    // ─── AJAX ADD TO CART (product cards + single product) ─────
    document.addEventListener("submit", function (e) {
        const form = e.target;
        if (!form.matches("form.cart")) return;

        const button = form.querySelector('button[name="add-to-cart"]');
        if (!button) return;

        if (typeof wc_cart_fragments_params === "undefined" || typeof jQuery === "undefined") {
            return; // let the form submit normally
        }

        e.preventDefault();

        const qtyInput = form.querySelector('input[name="quantity"]');
        const formData = new FormData();
        formData.append("product_id", button.value);
        formData.append("quantity", qtyInput ? qtyInput.value : 1);

        const ajaxUrl = wc_cart_fragments_params.wc_ajax_url.toString().replace("%%endpoint%%", "add_to_cart");

        button.classList.add("loading");

        fetch(ajaxUrl, {
            method: "POST",
            body: formData,
            credentials: "same-origin",
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                button.classList.remove("loading");
                if (data.error) {
                    window.location.href = data.product_url || form.action;
                    return;
                }
                jQuery(document.body).trigger("added_to_cart", [data.fragments, data.cart_hash, jQuery(button)]);
                openCartDrawer();
            })
            .catch(function () {
                button.classList.remove("loading");
                form.submit();
            });
    });

    // ─── QUANTITY INPUT STEP BUTTONS (cards + single product) ──
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".qty-step");
        if (!btn) return;

        const wrap = btn.closest(".quantity");
        const input = wrap ? wrap.querySelector("input.qty") : null;
        if (!input) return;

        const step = parseFloat(input.step) || 1;
        const min = input.min !== "" ? parseFloat(input.min) : 1;
        const max = input.max !== "" ? parseFloat(input.max) : Infinity;
        let value = parseFloat(input.value) || min;

        value = btn.classList.contains("qty-step-plus") ? value + step : value - step;
        value = Math.min(max, Math.max(min, value));

        input.value = value;
        input.dispatchEvent(new Event("change", { bubbles: true }));
    });

    // ─── CART DRAWER — QUANTITY STEPPER ─────────────────────────
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".mini-cart-qty-btn");
        if (!btn) return;

        const wrap = btn.closest(".mini-cart-qty");
        const valueEl = wrap.querySelector(".mini-cart-qty-value");
        const currentQty = parseInt(valueEl.textContent, 10);
        const newQty = Math.max(1, currentQty + parseInt(btn.dataset.step, 10));

        if (newQty === currentQty) return;
        if (typeof perfumeTheme === "undefined" || typeof jQuery === "undefined") return;

        wrap.closest(".woocommerce-mini-cart-item").classList.add("loading");

        const formData = new FormData();
        formData.append("action", "perfume_update_cart_qty");
        formData.append("nonce", perfumeTheme.nonce);
        formData.append("cart_item_key", wrap.dataset.cartItemKey);
        formData.append("quantity", newQty);

        fetch(perfumeTheme.ajaxUrl, {
            method: "POST",
            body: formData,
            credentials: "same-origin",
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                if (!data.success) return;
                jQuery(document.body).trigger("added_to_cart", [data.data.fragments, data.data.cart_hash]);
            });
    });

    // ─── PRODUCT GALLERY — DESKTOP MOUSE-DRAG + CLICK-TO-ZOOM ───
    // WooCommerce's bundled flexslider only binds swipe via touchstart/
    // touchmove/touchend (gated on "ontouchstart" in window), so dragging
    // never works with a mouse. This adds the equivalent for mouse users,
    // and reuses WooCommerce's own photoswipe trigger button so clicking
    // the main image opens the full gallery lightbox — but only on a real
    // click, not at the end of a drag.
    //
    // Both are scoped to galleries with more than one image (i.e. that have
    // .flex-control-thumbs). For a single-image product there's nothing to
    // drag between, and WooCommerce's photoswipe close animation reliably
    // gets stuck open for single-image galleries (no getThumbBoundsFn, and
    // nothing ever gets flexslider's "flex-active-slide" class since its
    // init is skipped for one slide) — so we don't open it there at all
    // rather than exposing a lightbox that can't be closed.
    //
    // .flex-viewport is created dynamically by WooCommerce's gallery script,
    // so it may not exist yet at DOMContentLoaded — wiring this up on
    // WooCommerce's own "wc-product-gallery-after-init" event (fired once
    // the gallery is actually ready) avoids that race instead of guessing.
    if (typeof jQuery !== "undefined") {
        jQuery(document).on("wc-product-gallery-after-init", function (event, galleryEl) {
            if (!galleryEl) return;

            const wrapper = galleryEl.querySelector(".woocommerce-product-gallery__wrapper");
            const viewport = galleryEl.querySelector(".flex-viewport");
            if (!wrapper || !viewport || typeof jQuery.fn.flexslider !== "function") return;

            let draggedPastThreshold = false;

            // Click the main image (not a drag) → open WooCommerce's own
            // photoswipe lightbox via its existing trigger button.
            wrapper.addEventListener("click", function (e) {
                if (draggedPastThreshold) {
                    draggedPastThreshold = false;
                    return;
                }
                const image = e.target.closest(".woocommerce-product-gallery__image");
                if (!image) return;

                const trigger = galleryEl.querySelector(".woocommerce-product-gallery__trigger");
                if (trigger) trigger.click();
            });

            const DRAG_THRESHOLD = 50;
            let isDragging = false;
            let startX = 0;

            viewport.addEventListener("mousedown", function (e) {
                isDragging = true;
                draggedPastThreshold = false;
                startX = e.clientX;
                viewport.classList.add("dragging");
            });

            window.addEventListener("mousemove", function (e) {
                if (!isDragging) return;
                if (Math.abs(e.clientX - startX) > 10) {
                    draggedPastThreshold = true;
                }
            });

            window.addEventListener("mouseup", function (e) {
                if (!isDragging) return;
                isDragging = false;
                viewport.classList.remove("dragging");

                const delta = e.clientX - startX;
                if (Math.abs(delta) > DRAG_THRESHOLD) {
                    jQuery(galleryEl).flexslider(delta < 0 ? "next" : "prev");
                }
            });

            // Stop the browser's native image-drag ghost from interfering.
            viewport.addEventListener("dragstart", function (e) {
                e.preventDefault();
            });
        });
    }

    // ─── SINGLE PRODUCT ACCORDION ───────────────────────────────
    document.querySelectorAll(".accordion-trigger").forEach(function (trigger) {
        trigger.addEventListener("click", function () {
            const item = trigger.parentElement;
            const isOpen = item.classList.contains("open");
            document.querySelectorAll(".accordion-item").forEach(function (i) {
                i.classList.remove("open");
            });
            if (!isOpen) item.classList.add("open");
        });
    });

    // ─── PRODUCT FILTER TABS (homepage + shop grids) ───────────
    document.querySelectorAll(".filter-tabs[data-target]").forEach(function (tabGroup) {
        const grid = document.querySelector(tabGroup.dataset.target);
        if (!grid) return;

        const tabs = tabGroup.querySelectorAll(".filter-tab");
        const productCards = grid.querySelectorAll(".product-card");

        tabs.forEach(function (tab) {
            tab.addEventListener("click", function () {
                // Update active tab
                tabs.forEach(function (t) {
                    t.classList.remove("active");
                    t.setAttribute("aria-selected", "false");
                });
                tab.classList.add("active");
                tab.setAttribute("aria-selected", "true");

                const filter = tab.dataset.filter;

                // Show/hide cards
                productCards.forEach(function (card) {
                    if (filter === "all") {
                        card.style.display = "";
                    } else {
                        const genders = card.dataset.gender ? card.dataset.gender.split(" ") : [];
                        card.style.display = genders.includes(filter) ? "" : "none";
                    }
                });
            });
        });
    });

    // ─── SHOP GRID VIEW TOGGLE (3 / 4 columns) ─────────────────
    const shopGrid = document.getElementById("shop-products-grid");
    const viewBtns = document.querySelectorAll(".view-btn");

    if (shopGrid && viewBtns.length) {
        viewBtns.forEach(function (btn, i) {
            btn.addEventListener("click", function () {
                viewBtns.forEach(function (b) {
                    b.classList.remove("active");
                });
                btn.classList.add("active");
                shopGrid.classList.toggle("three-col", i === 1);
            });
        });
    }

    // ─── THREE.JS 3D BOTTLE (desktop only) ────────────────────
    const canvas = document.getElementById("hero-canvas");

    if (canvas && typeof THREE !== "undefined" && window.innerWidth > 900) {
        const parent = canvas.parentElement;
        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(parent.clientWidth, parent.clientHeight);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, parent.clientWidth / parent.clientHeight, 0.1, 100);
        camera.position.set(0, 0, 4.5);

        /* Environment map (IBL) — glass/clearcoat materials need this to reflect/refract light,
           otherwise they render mostly black with only direct lights */
        const pmremGenerator = new THREE.PMREMGenerator(renderer);
        scene.environment = pmremGenerator.fromScene(new THREE.RoomEnvironment(), 0.04).texture;
        pmremGenerator.dispose();

        /* Lights */
        scene.add(new THREE.AmbientLight(0xf7f0e8, 0.5));
        const key = new THREE.DirectionalLight(0xfff5e8, 2.2);
        key.position.set(2, 4, 3);
        scene.add(key);
        const rim = new THREE.DirectionalLight(0xc9b99a, 1.1);
        rim.position.set(-3, 1, -2);
        scene.add(rim);
        const fill = new THREE.PointLight(0xf0e8d8, 0.6, 8);
        fill.position.set(0, -2, 2);
        scene.add(fill);

        /* Materials */
        const glassMat = new THREE.MeshPhysicalMaterial({
            color: 0xe8e0d4,
            metalness: 0.05,
            roughness: 0.05,
            transmission: 0.85,
            thickness: 0.6,
            ior: 1.52,
            transparent: true,
            opacity: 0.92,
        });
        const goldMat = new THREE.MeshPhysicalMaterial({
            color: 0xc9a96e,
            metalness: 0.95,
            roughness: 0.12,
        });
        const labelMat = new THREE.MeshStandardMaterial({
            color: 0xf0ebe2,
            roughness: 0.8,
        });
        const capMat = new THREE.MeshPhysicalMaterial({
            color: 0xb8955a,
            metalness: 0.9,
            roughness: 0.08,
        });
        const liquidMat = new THREE.MeshPhysicalMaterial({
            color: 0xd4a853,
            transmission: 0.7,
            transparent: true,
            opacity: 0.65,
            ior: 1.35,
        });

        const bottleGroup = new THREE.Group();
        bottleGroup.rotation.z = Math.PI / 24; // tilt top of the bottle slightly toward the viewer
        scene.add(bottleGroup);

        const loader = new THREE.GLTFLoader();
        loader.load(
            perfumeTheme.assetsUrl + "3d/bottle.glb",
            function (gltf) {
                gltf.scene.scale.set(2, 2, 2);
                bottleGroup.add(gltf.scene);
            },
            undefined,
            function (err) {
                console.error("GLB load error:", err);
            },
        );

        /* Particles */
        const partGeo = new THREE.BufferGeometry();
        const pos = new Float32Array(60 * 3);
        for (let i = 0; i < 60; i++) {
            pos[i * 3] = (Math.random() - 0.5) * 5;
            pos[i * 3 + 1] = (Math.random() - 0.5) * 6;
            pos[i * 3 + 2] = (Math.random() - 0.5) * 3;
        }
        partGeo.setAttribute("position", new THREE.BufferAttribute(pos, 3));
        const particles = new THREE.Points(
            partGeo,
            new THREE.PointsMaterial({
                color: 0xc9b99a,
                size: 0.018,
                transparent: true,
                opacity: 0.3,
            }),
        );
        scene.add(particles);

        /* Drag to rotate */
        let isDragging = false,
            prevX = 0,
            prevY = 0;
        const maxRotationX = Math.PI / 4;
        canvas.addEventListener("mousedown", function (e) {
            isDragging = true;
            prevX = e.clientX;
            prevY = e.clientY;
        });
        window.addEventListener("mouseup", function () {
            isDragging = false;
        });
        window.addEventListener("mousemove", function (e) {
            if (!isDragging) return;
            bottleGroup.rotation.y += (e.clientX - prevX) * 0.012;
            bottleGroup.rotation.x += (e.clientY - prevY) * 0.012;
            bottleGroup.rotation.x = Math.max(-maxRotationX, Math.min(maxRotationX, bottleGroup.rotation.x));
            prevX = e.clientX;
            prevY = e.clientY;
        });

        /* Animate */
        const bottleBaseY = -0.3; // recenter vertically
        const clock = new THREE.Clock();
        (function animate() {
            requestAnimationFrame(animate);
            const t = clock.getElapsedTime();
            if (!isDragging) bottleGroup.rotation.y += 0.004;
            bottleGroup.position.y = bottleBaseY + Math.sin(t * 0.6) * 0.04;
            particles.rotation.y = t * 0.015;
            renderer.render(scene, camera);
        })();

        /* Resize */
        window.addEventListener("resize", function () {
            renderer.setSize(parent.clientWidth, parent.clientHeight);
            camera.aspect = parent.clientWidth / parent.clientHeight;
            camera.updateProjectionMatrix();
        });
    }
});
